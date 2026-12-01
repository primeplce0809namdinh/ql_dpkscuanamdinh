<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use App\Models\RoomType;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MediaController extends Controller
{
    /**
     * Display the centralized media library gallery.
     */
    public function index(Request $request): View
    {
        $isCrawledFolder = ($request->folder === 'crawled/api-700');
        $crawledDbCount = 0;
        try {
            $crawledDbCount = MediaFile::where('folder', 'crawled/api-700')->count();
        } catch (\Throwable $e) {
            $crawledDbCount = 0;
        }

        $useJsonForCrawled = ($isCrawledFolder && $crawledDbCount === 0);

        if ($useJsonForCrawled) {
            $crawledItems = $this->getCrawledItems($request->search, $request->input('sort', 'latest'));
            $total = count($crawledItems);
            $perPage = 24;
            $currentPage = (int) $request->input('page', 1);
            $offset = ($currentPage - 1) * $perPage;
            $sliced = array_slice($crawledItems, $offset, $perPage);

            $mediaFiles = new LengthAwarePaginator(
                $sliced,
                $total,
                $perPage,
                $currentPage,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            $query = MediaFile::with(['roomType', 'service']);

            // 1. Filter by folder
            if ($request->filled('folder') && $request->folder !== 'all') {
                $query->where('folder', $request->folder);
            }

            // 2. Filter by search keyword
            if ($request->filled('search')) {
                $search = trim($request->search);
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('filename', 'like', "%{$search}%")
                        ->orWhere('alt_text', 'like', "%{$search}%");
                });
            }

            // 3. Filter by Room
            if ($request->filled('room_type_id')) {
                $query->where('room_type_id', (int) $request->room_type_id);
            }

            // 4. Filter by Service
            if ($request->filled('service_id')) {
                $query->where('service_id', (int) $request->service_id);
            }

            // 5. Sorting
            $sort = $request->input('sort', 'latest');
            if ($sort === 'oldest') {
                $query->oldest('id');
            } elseif ($sort === 'size_desc') {
                $query->orderByDesc('file_size');
            } elseif ($sort === 'title_asc') {
                $query->orderBy('title');
            } else {
                $query->latest('id');
            }

            $mediaFiles = $query->paginate(16)->withQueryString();
        }

        $folders = MediaFile::getFolders();

        // Folder counts & Stats with safe DB fallback
        $folderCounts = [];
        $dbMediaCount = 0;
        $dbTotalSize = 0;
        $dbFeatured = 0;
        $dbRoomsCount = 0;
        $dbServicesCount = 0;
        $roomTypes = collect();
        $services = collect();

        try {
            $folderCounts = MediaFile::selectRaw('folder, count(*) as count')
                ->groupBy('folder')
                ->pluck('count', 'folder')
                ->toArray();
            $dbMediaCount = MediaFile::count();
            $dbTotalSize = (int) MediaFile::sum('file_size');
            $dbFeatured = MediaFile::where('is_featured', true)->count();
            $dbRoomsCount = MediaFile::whereNotNull('room_type_id')->count();
            $dbServicesCount = MediaFile::whereNotNull('service_id')->count();
            $roomTypes = RoomType::select('id', 'name')->orderBy('name')->get();
            $services = Service::select('id', 'name')->orderBy('name')->get();
        } catch (\Throwable $e) {
            // DB is optional when loading virtual crawled records
        }

        $crawledJsonTotal = count($this->getCrawledItems());
        if (($folderCounts['crawled/api-700'] ?? 0) === 0) {
            $folderCounts['crawled/api-700'] = $crawledJsonTotal;
        }

        $stats = [
            'total' => $dbMediaCount + (($crawledDbCount === 0) ? $crawledJsonTotal : 0),
            'total_size' => $dbTotalSize + (($crawledDbCount === 0) ? ($crawledJsonTotal * 250000) : 0),
            'featured' => $dbFeatured,
            'rooms_count' => $dbRoomsCount,
            'services_count' => $dbServicesCount,
            'crawled_count' => $folderCounts['crawled/api-700'] ?? 0,
        ];

        return view('admin.media.index', compact(
            'mediaFiles',
            'folders',
            'folderCounts',
            'stats',
            'roomTypes',
            'services'
        ));
    }

    /**
     * Upload one or multiple images into the media library safely.
     */
    public function upload(Request $request): RedirectResponse|JsonResponse
    {
        $allowedFolders = array_keys(MediaFile::getFolders());

        $request->validate([
            'folder' => 'required|string|in:' . implode(',', $allowedFolders),
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:10240',
            'room_type_id' => 'nullable|exists:room_types,id',
            'service_id' => 'nullable|exists:services,id',
            'title' => 'nullable|string|max:255',
            'alt_text' => 'nullable|string|max:255',
        ]);

        $folder = $request->folder;
        $targetDiskDir = public_path('uploads/' . $folder);
        if (!file_exists($targetDiskDir)) {
            mkdir($targetDiskDir, 0777, true);
        }

        $uploadedCount = 0;
        $createdRecords = [];

        foreach ($request->file('images') as $index => $file) {
            $originalName = $file->getClientOriginalName();
            $ext = $file->getClientOriginalExtension();
            $cleanName = pathinfo($originalName, PATHINFO_FILENAME);
            $cleanSlug = Str::slug($cleanName);
            $newFileName = 'media_' . time() . '_' . Str::random(8) . '.' . $ext;

            $file->move($targetDiskDir, $newFileName);

            $relativeWebPath = 'uploads/' . $folder . '/' . $newFileName;
            $fullFilePath = public_path($relativeWebPath);

            $imgSize = @getimagesize($fullFilePath);
            $width = $imgSize ? $imgSize[0] : null;
            $height = $imgSize ? $imgSize[1] : null;
            $fileSize = file_exists($fullFilePath) ? filesize($fullFilePath) : 0;
            $mimeType = $file->getClientMimeType() ?? 'image/jpeg';

            $title = $request->title ? ($request->title . ($index > 0 ? ' (' . ($index + 1) . ')' : '')) : ucwords(str_replace(['-', '_'], ' ', $cleanName));

            $record = MediaFile::create([
                'folder' => $folder,
                'title' => $title,
                'filename' => $newFileName,
                'original_name' => $originalName,
                'path' => $relativeWebPath,
                'thumbnail_path' => $relativeWebPath,
                'mime_type' => $mimeType,
                'file_size' => $fileSize,
                'width' => $width,
                'height' => $height,
                'alt_text' => $request->alt_text ?: $title,
                'room_type_id' => $request->room_type_id ?: null,
                'service_id' => $request->service_id ?: null,
                'is_featured' => false,
                'sort_order' => $index,
            ]);

            $createdRecords[] = $record;
            $uploadedCount++;
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Đã tải lên thành công {$uploadedCount} hình ảnh vào thư viện [{$folder}]!",
                'data' => $createdRecords,
            ]);
        }

        return redirect()->route('admin.media.index', ['folder' => $folder])
            ->with('success', "🎉 Đã tải lên thành công {$uploadedCount} hình ảnh vào thư viện [{$folder}]!");
    }

    /**
     * Update image details (title, alt text, room / service link, folder).
     */
    public function update(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $media = MediaFile::findOrFail($id);

        $allowedFolders = array_keys(MediaFile::getFolders());

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'folder' => 'required|string|in:' . implode(',', $allowedFolders),
            'room_type_id' => 'nullable|exists:room_types,id',
            'service_id' => 'nullable|exists:services,id',
            'sort_order' => 'nullable|integer',
            'is_featured' => 'nullable|boolean',
        ]);

        $media->update([
            'title' => trim($validated['title']),
            'alt_text' => $validated['alt_text'] ? trim($validated['alt_text']) : null,
            'folder' => $validated['folder'],
            'room_type_id' => $validated['room_type_id'] ?: null,
            'service_id' => $validated['service_id'] ?: null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật thông tin ảnh thành công!',
                'media' => $media,
            ]);
        }

        return back()->with('success', "Đã cập nhật thông tin ảnh [{$media->title}] thành công!");
    }

    /**
     * Toggle featured status for this media image.
     */
    public function toggleFeatured(int $id): RedirectResponse|JsonResponse
    {
        $media = MediaFile::findOrFail($id);
        $media->is_featured = ! $media->is_featured;
        $media->save();

        $statusText = $media->is_featured ? 'Đặt làm ảnh đại diện' : 'Hủy ảnh đại diện';

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_featured' => $media->is_featured,
                'message' => "Đã {$statusText} cho ảnh!",
            ]);
        }

        return back()->with('success', "Đã {$statusText} cho ảnh [{$media->title}]!");
    }

    /**
     * Safely delete an image from the library (soft delete).
     */
    public function destroy(int $id): RedirectResponse|JsonResponse
    {
        $media = MediaFile::findOrFail($id);
        $title = $media->title;

        $media->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Đã xóa ảnh [{$title}] khỏi thư viện thành công!",
            ]);
        }

        return back()->with('success', "Đã xóa ảnh [{$title}] khỏi thư viện an toàn!");
    }

    /**
     * Bulk delete selected images.
     */
    public function bulkDelete(Request $request): RedirectResponse|JsonResponse
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || ! is_array($ids)) {
            return back()->with('error', 'Vui lòng chọn ít nhất một hình ảnh để xóa.');
        }

        $count = MediaFile::whereIn('id', $ids)->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Đã xóa thành công {$count} hình ảnh được chọn!",
            ]);
        }

        return back()->with('success', "Đã xóa thành công {$count} hình ảnh được chọn khỏi thư viện!");
    }

    /**
     * Quick JSON API for modal picker across room / service forms.
     */
    public function picker(Request $request): JsonResponse
    {
        if ($request->folder === 'crawled/api-700') {
            $crawledDbCount = 0;
            try {
                $crawledDbCount = MediaFile::where('folder', 'crawled/api-700')->count();
            } catch (\Throwable $e) {
                $crawledDbCount = 0;
            }

            if ($crawledDbCount === 0) {
                $crawledItems = $this->getCrawledItems($request->search);
                $total = count($crawledItems);
                $perPage = 18;
                $currentPage = (int) $request->input('page', 1);
                $offset = ($currentPage - 1) * $perPage;
                $sliced = array_slice($crawledItems, $offset, $perPage);

                $data = array_map(function ($item) {
                    return [
                        'id' => $item->id,
                        'title' => $item->title,
                        'url' => $item->url,
                        'thumb_url' => $item->thumb_url,
                        'folder' => $item->folder,
                        'filename' => $item->filename,
                    ];
                }, $sliced);

                return response()->json([
                    'success' => true,
                    'data' => $data,
                    'pagination' => [
                        'current_page' => $currentPage,
                        'last_page' => (int) max(1, ceil($total / $perPage)),
                        'total' => $total,
                    ],
                ]);
            }
        }

        $query = MediaFile::query();

        if ($request->filled('folder') && $request->folder !== 'all') {
            $query->where('folder', $request->folder);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('filename', 'like', "%{$search}%");
            });
        }

        $images = $query->latest('id')->paginate(18);

        return response()->json([
            'success' => true,
            'data' => $images->items(),
            'pagination' => [
                'current_page' => $images->currentPage(),
                'last_page' => $images->lastPage(),
                'total' => $images->total(),
            ],
        ]);
    }

    /**
     * Import 700 crawled photos from crawled_hotels.json into database table media_files.
     */
    public function importCrawledApi(): RedirectResponse
    {
        $jsonPath = base_path('crawled_hotels.json');
        if (!file_exists($jsonPath)) {
            return back()->with('error', 'Không tìm thấy file crawled_hotels.json!');
        }

        $records = json_decode(file_get_contents($jsonPath), true);
        if (!is_array($records)) {
            return back()->with('error', 'Dữ liệu crawled_hotels.json không hợp lệ!');
        }

        $imported = 0;
        foreach ($records as $index => $rec) {
            $localRel = $rec['local_image'] ?? null;
            $image = $localRel ? asset($localRel) : ($rec['image'] ?? null);
            if (!$image) {
                continue;
            }

            $name = $rec['name'] ?? 'Khách sạn #' . ($index + 1);
            $location = $rec['location'] ?? '';
            $filename = basename($localRel ?: $image);

            $exists = MediaFile::where('filename', $filename)->exists();
            if ($exists) {
                continue;
            }

            MediaFile::create([
                'folder' => 'crawled/api-700',
                'title' => $name,
                'filename' => $filename,
                'original_name' => $name,
                'path' => $localRel ?: $image,
                'thumbnail_path' => $localRel ?: $image,
                'mime_type' => 'image/jpeg',
                'file_size' => 250000,
                'width' => 1200,
                'height' => 800,
                'alt_text' => $name . ($location ? " - {$location}" : ''),
                'is_featured' => false,
                'sort_order' => $index + 1,
            ]);
            $imported++;
        }

        return redirect()->route('admin.media.index', ['folder' => 'crawled/api-700'])
            ->with('success', "🎉 Đã đồng bộ thành công {$imported} ảnh từ file crawled_hotels.json vào CSDL thư viện ảnh!");
    }

    /**
     * Helper to load and filter items from crawled_hotels.json and local folder crawled_images
     *
     * @return array<MediaFile>
     */
    protected function getCrawledItems(?string $search = null, string $sort = 'latest'): array
    {
        $jsonPath = base_path('crawled_hotels.json');
        if (!file_exists($jsonPath)) {
            return [];
        }

        $records = json_decode(file_get_contents($jsonPath), true);
        if (!is_array($records)) {
            return [];
        }

        $items = [];
        $searchLower = $search ? mb_strtolower(trim($search)) : null;

        foreach ($records as $index => $rec) {
            $name = $rec['name'] ?? 'Khách sạn #' . ($index + 1);
            $location = $rec['location'] ?? '';
            $category = $rec['category'] ?? '';
            $image = $rec['image'] ?? '';
            $localRel = $rec['local_image'] ?? null;
            $rating = $rec['rating'] ?? 5.0;

            // Kiểm tra xem file local có trên ổ đĩa không
            $hasLocalFile = $localRel && file_exists(base_path($localRel));
            $displayUrl = $hasLocalFile ? asset($localRel) : $image;

            if (empty($displayUrl)) {
                continue;
            }

            if ($searchLower) {
                $searchContent = mb_strtolower($name . ' ' . $location . ' ' . $category);
                if (!str_contains($searchContent, $searchLower)) {
                    continue;
                }
            }

            $filename = basename($localRel ?: $image);
            $fileSize = $hasLocalFile ? filesize(base_path($localRel)) : 250000;

            $item = new MediaFile([
                'folder' => 'crawled/api-700',
                'title' => $name,
                'filename' => $filename,
                'original_name' => $name,
                'path' => $displayUrl,
                'thumbnail_path' => $displayUrl,
                'mime_type' => 'image/jpeg',
                'file_size' => $fileSize,
                'width' => 1200,
                'height' => 800,
                'alt_text' => $name . ($location ? " - {$location}" : ''),
                'is_featured' => false,
                'sort_order' => $index + 1,
            ]);
            $item->id = 700000 + $index + 1;
            $item->exists = false;

            // Virtual relationship representation for location & rating
            $virtualRoomType = new \stdClass();
            $virtualRoomType->name = ($category ? "{$category} · " : '') . $location . " (⭐ {$rating})";
            $item->setRelation('roomType', $virtualRoomType);

            $items[] = $item;
        }

        if ($sort === 'title_asc') {
            usort($items, fn($a, $b) => strcmp($a->title, $b->title));
        }

        return $items;
    }
}
