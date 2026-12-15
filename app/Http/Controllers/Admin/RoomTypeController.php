<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class RoomTypeController extends Controller
{
    /**
     * Trang Quản Lý Phòng Hợp Nhất (Gộp Hạng phòng & Sơ đồ Phòng vật lý).
     */
    public function index(Request $request): View
    {
        $roomTypes = RoomType::with(['rooms', 'mediaFiles'])
            ->withCount('rooms')
            ->latest('id')
            ->paginate(15);

        $totalRoomsCount = Room::count();
        $cleanRoomsCount = Room::where('status', 'Clean')->count();
        $dirtyRoomsCount = Room::where('status', 'Dirty')->count();
        $occupiedRoomsCount = Room::where('status', 'Occupied')->count();
        $oooRoomsCount = Room::where('status', 'OOO')->count();

        // Lấy toàn bộ phòng vật lý kèm hạng phòng để hiển thị sơ đồ buồng phòng trực quan
        $allRooms = Room::with('roomType')->orderBy('room_number')->get();

        return view('admin.room_types.index', compact(
            'roomTypes',
            'totalRoomsCount',
            'cleanRoomsCount',
            'dirtyRoomsCount',
            'occupiedRoomsCount',
            'oooRoomsCount',
            'allRooms'
        ));
    }

    /**
     * Show the form for creating a new room type.
     */
    public function create(): View
    {
        return view('admin.room_types.create');
    }

    /**
     * Store a newly created room type and initial physical rooms.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'price_per_week' => 'nullable|numeric|min:0',
            'price_per_month' => 'nullable|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'bed_type' => 'nullable|string|max:100',
            'size_sqm' => 'nullable|integer|min:5|max:1000',
            'view_type' => 'nullable|string|max:100',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string|max:100',
            'image' => 'nullable|string|max:500',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:10240',
            'gallery_files' => 'nullable|array',
            'gallery_files.*' => 'image|mimes:jpeg,png,jpg,webp,svg|max:10240',
            'custom_room_numbers' => 'nullable|string|max:500',
            'initial_rooms_count' => 'nullable|integer|min:0|max:30',
        ]);

        // 1. Xử lý tải ảnh đại diện từ máy tính lên
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = 'room_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $targetDir = public_path('uploads/rooms');
            if (! file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $file->move($targetDir, $fileName);
            $validated['image'] = '/uploads/rooms/'.$fileName;
        }

        // 2. Chuyển mảng tiện ích thành chuỗi JSON để lưu vào CSDL
        if (isset($validated['amenities']) && is_array($validated['amenities'])) {
            $validated['amenities'] = json_encode(array_values($validated['amenities']), JSON_UNESCAPED_UNICODE);
        }

        // 3. Chỉ lấy các cột thực tế có trong bảng room_types để tránh lỗi SQL
        $dbData = [];
        $allowedFields = ['name', 'category', 'description', 'location', 'price_per_day', 'price_per_week', 'price_per_month', 'capacity', 'image', 'bed_type', 'size_sqm', 'view_type', 'amenities'];
        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $validated) && Schema::hasColumn('room_types', $field)) {
                $dbData[$field] = $validated[$field];
            }
        }

        $roomType = RoomType::create($dbData);

        // 4. Lưu ảnh đại diện vào Thư viện Media tập trung nếu có bảng media_files
        if (! empty($validated['image']) && Schema::hasTable('media_files')) {
            try {
                $imgName = basename($validated['image']);
                $publicPath = public_path('uploads/rooms/'.$imgName);
                $fileSize = file_exists($publicPath) ? filesize($publicPath) : 0;

                MediaFile::create([
                    'folder' => 'hotels/rooms',
                    'title' => $roomType->name.' - Ảnh đại diện',
                    'filename' => $imgName,
                    'original_name' => $imgName,
                    'path' => $validated['image'],
                    'thumbnail_path' => $validated['image'],
                    'mime_type' => 'image/jpeg',
                    'file_size' => $fileSize,
                    'alt_text' => $roomType->name,
                    'room_type_id' => $roomType->id,
                    'is_featured' => true,
                    'sort_order' => 0,
                ]);
            } catch (\Throwable $e) {
                Log::warning('MediaFile store primary error: '.$e->getMessage());
            }
        }

        // 5. Xử lý tải lên nhiều ảnh phụ (gallery) cùng lúc
        if ($request->hasFile('gallery_files') && Schema::hasTable('media_files')) {
            $sort = 1;
            foreach ($request->file('gallery_files') as $gFile) {
                if (! $gFile->isValid()) {
                    continue;
                }

                $gName = 'room_gal_'.time().'_'.uniqid().'.'.$gFile->getClientOriginalExtension();
                $targetDir = public_path('uploads/rooms');
                if (! file_exists($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                $gFile->move($targetDir, $gName);
                $gUrl = '/uploads/rooms/'.$gName;
                $savedPath = $targetDir.DIRECTORY_SEPARATOR.$gName;
                $fileSize = file_exists($savedPath) ? filesize($savedPath) : $gFile->getSize();

                try {
                    MediaFile::create([
                        'folder' => 'hotels/rooms',
                        'title' => $roomType->name.' - Ảnh chi tiết '.$sort,
                        'filename' => $gName,
                        'original_name' => $gFile->getClientOriginalName(),
                        'path' => $gUrl,
                        'thumbnail_path' => $gUrl,
                        'mime_type' => $gFile->getClientMimeType() ?: 'image/jpeg',
                        'file_size' => $fileSize,
                        'alt_text' => $roomType->name.' - Ảnh chi tiết',
                        'room_type_id' => $roomType->id,
                        'is_featured' => false,
                        'sort_order' => $sort,
                    ]);
                    $sort++;
                } catch (\Throwable $e) {
                    Log::warning('MediaFile store gallery error: '.$e->getMessage());
                }
            }
        }

        // 6. Tự động tạo các số phòng vật lý theo danh sách nhập tay hoặc số lượng chọn
        $customNumbers = trim((string) $request->input('custom_room_numbers', ''));
        $duplicateNumbers = [];
        if (! empty($customNumbers)) {
            $splitNumbers = preg_split('/[,;\s]+/', $customNumbers, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($splitNumbers as $num) {
                $trimmed = trim($num);
                if (! empty($trimmed)) {
                    $existingRoom = Room::where('room_number', $trimmed)->first();
                    if ($existingRoom) {
                        if ((int) $existingRoom->room_type_id !== (int) $roomType->id) {
                            $duplicateNumbers[] = $trimmed;
                        }

                        continue;
                    }

                    $inferredFloor = preg_match('/^([1-9])\d{2,}$/', $trimmed, $fm)
                        ? 'Tầng '.$fm[1]
                        : 'Tầng '.max(1, min(9, $roomType->id));

                    Room::create([
                        'room_number' => $trimmed,
                        'room_type_id' => $roomType->id,
                        'floor' => $inferredFloor,
                        'status' => 'Clean',
                    ]);
                }
            }
        } else {
            $initialRooms = (int) ($request->input('initial_rooms_count', 3));
            if ($initialRooms > 0) {
                for ($i = 1; $i <= $initialRooms; $i++) {
                    Room::firstOrCreate(
                        ['room_number' => (string) (($roomType->id * 100) + $i)],
                        [
                            'room_type_id' => $roomType->id,
                            'floor' => 'Tầng '.max(1, min(9, $roomType->id)),
                            'status' => 'Clean',
                        ]
                    );
                }
            }
        }

        $redirect = redirect()->route('admin.room-types.index')->with('success', 'Đã thêm hạng phòng "'.$roomType->name.'" kèm danh sách số phòng vào CSDL thành công!');
        if (! empty($duplicateNumbers)) {
            $redirect->with('info', 'Lưu ý: Số phòng '.implode(', ', $duplicateNumbers).' đã tồn tại ở hạng phòng khác nên được giữ nguyên.');
        }

        return $redirect;
    }

    /**
     * Show the form for editing the specified room type.
     */
    public function edit(int $id): View
    {
        $roomType = RoomType::with(['rooms', 'mediaFiles'])->findOrFail($id);

        return view('admin.room_types.edit', compact('roomType'));
    }

    /**
     * Update the specified room type.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $roomType = RoomType::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'price_per_week' => 'nullable|numeric|min:0',
            'price_per_month' => 'nullable|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'bed_type' => 'nullable|string|max:100',
            'size_sqm' => 'nullable|integer|min:5|max:1000',
            'view_type' => 'nullable|string|max:100',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string|max:100',
            'image' => 'nullable|string|max:500',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:10240',
            'gallery_files' => 'nullable|array',
            'gallery_files.*' => 'image|mimes:jpeg,png,jpg,webp,svg|max:10240',
        ]);

        // 1. Xử lý tải ảnh đại diện mới từ máy tính nếu có
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = 'room_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $targetDir = public_path('uploads/rooms');
            if (! file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $file->move($targetDir, $fileName);
            $validated['image'] = '/uploads/rooms/'.$fileName;
        }

        // 2. Chuyển mảng tiện ích thành chuỗi JSON
        if (isset($validated['amenities']) && is_array($validated['amenities'])) {
            $validated['amenities'] = json_encode(array_values($validated['amenities']), JSON_UNESCAPED_UNICODE);
        }

        // 3. Lọc dữ liệu an toàn theo cột hiện có trong CSDL
        $dbData = [];
        $allowedFields = ['name', 'category', 'description', 'location', 'price_per_day', 'price_per_week', 'price_per_month', 'capacity', 'image', 'bed_type', 'size_sqm', 'view_type', 'amenities'];
        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $validated) && Schema::hasColumn('room_types', $field)) {
                $dbData[$field] = $validated[$field];
            }
        }

        $roomType->update($dbData);

        // 4. Đồng bộ ảnh đại diện vào Thư viện Media nếu có
        if (! empty($validated['image']) && Schema::hasTable('media_files')) {
            try {
                $imgName = basename($validated['image']);
                $publicPath = public_path('uploads/rooms/'.$imgName);
                $fileSize = file_exists($publicPath) ? filesize($publicPath) : 0;

                MediaFile::updateOrCreate(
                    ['room_type_id' => $roomType->id, 'is_featured' => true],
                    [
                        'folder' => 'hotels/rooms',
                        'title' => $roomType->name.' - Ảnh đại diện',
                        'filename' => $imgName,
                        'original_name' => $imgName,
                        'path' => $validated['image'],
                        'thumbnail_path' => $validated['image'],
                        'mime_type' => 'image/jpeg',
                        'file_size' => $fileSize,
                        'alt_text' => $roomType->name,
                    ]
                );
            } catch (\Throwable $e) {
                Log::warning('MediaFile update primary error: '.$e->getMessage());
            }
        }

        // 5. Xử lý tải thêm ảnh phụ (gallery)
        if ($request->hasFile('gallery_files') && Schema::hasTable('media_files')) {
            $sort = $roomType->mediaFiles()->count() + 1;
            foreach ($request->file('gallery_files') as $gFile) {
                if (! $gFile->isValid()) {
                    continue;
                }

                $gName = 'room_gal_'.time().'_'.uniqid().'.'.$gFile->getClientOriginalExtension();
                $targetDir = public_path('uploads/rooms');
                if (! file_exists($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                $gFile->move($targetDir, $gName);
                $gUrl = '/uploads/rooms/'.$gName;
                $savedPath = $targetDir.DIRECTORY_SEPARATOR.$gName;
                $fileSize = file_exists($savedPath) ? filesize($savedPath) : $gFile->getSize();

                try {
                    MediaFile::create([
                        'folder' => 'hotels/rooms',
                        'title' => $roomType->name.' - Ảnh chi tiết '.$sort,
                        'filename' => $gName,
                        'original_name' => $gFile->getClientOriginalName(),
                        'path' => $gUrl,
                        'thumbnail_path' => $gUrl,
                        'mime_type' => $gFile->getClientMimeType() ?: 'image/jpeg',
                        'file_size' => $fileSize,
                        'alt_text' => $roomType->name.' - Ảnh chi tiết',
                        'room_type_id' => $roomType->id,
                        'is_featured' => false,
                        'sort_order' => $sort,
                    ]);
                    $sort++;
                } catch (\Throwable $e) {
                    Log::warning('MediaFile update gallery error: '.$e->getMessage());
                }
            }
        }

        return redirect()->route('admin.room-types.index')->with('success', 'Đã cập nhật thông tin và hình ảnh hạng phòng "'.$roomType->name.'" thành công!');
    }

    /**
     * Thêm nhanh một hoặc nhiều phòng vật lý vào hạng phòng này
     */
    public function addRooms(Request $request, int $id): RedirectResponse
    {
        $roomType = RoomType::findOrFail($id);
        $rawNumber = trim((string) $request->input('room_number', ''));

        if (empty($rawNumber)) {
            return back()->with('error', 'Vui lòng nhập số phòng!');
        }

        $floor = $request->input('floor') ?: ('Tầng '.max(1, min(9, $roomType->id)));
        $status = $request->input('status', 'Clean');

        $splitNumbers = preg_split('/[,;\s]+/', $rawNumber, -1, PREG_SPLIT_NO_EMPTY);
        $count = 0;

        foreach ($splitNumbers as $num) {
            $trimmed = trim($num);
            if (! empty($trimmed)) {
                Room::firstOrCreate(
                    ['room_number' => $trimmed],
                    [
                        'room_type_id' => $roomType->id,
                        'floor' => $floor,
                        'status' => $status,
                    ]
                );
                $count++;
            }
        }

        return back()->with('success', "Đã thêm thành công {$count} số phòng vào hạng \"{$roomType->name}\"!");
    }

    /**
     * Cập nhật nhanh trạng thái buồng phòng (Clean, Dirty, Occupied, OOO)
     */
    public function updateRoomStatus(Request $request, int $roomId): RedirectResponse
    {
        $room = Room::findOrFail($roomId);
        $status = $request->input('status');

        if (in_array($status, ['Clean', 'Dirty', 'Occupied', 'OOO'])) {
            $room->update(['status' => $status]);

            return back()->with('success', "Đã cập nhật trạng thái phòng {$room->room_number} thành {$status}!");
        }

        return back();
    }

    /**
     * Xóa một phòng vật lý khỏi hạng phòng
     */
    public function deleteRoom(int $roomId): RedirectResponse
    {
        $room = Room::findOrFail($roomId);

        if ($room->reservationRooms()->count() > 0) {
            return back()->with('error', "Không thể xóa phòng {$room->room_number} vì đã có lịch sử đặt phòng liên kết!");
        }

        $roomNumber = $room->room_number;
        $room->delete();

        return back()->with('success', "Đã xóa phòng #{$roomNumber} khỏi cơ sở dữ liệu!");
    }

    /**
     * Remove an attached gallery media file.
     */
    public function deleteMedia(int $mediaId): RedirectResponse
    {
        if (Schema::hasTable('media_files')) {
            $media = MediaFile::find($mediaId);
            if ($media) {
                $fullPath = public_path(ltrim($media->path, '/'));
                if (file_exists($fullPath)) {
                    @unlink($fullPath);
                }
                $media->forceDelete();

                return back()->with('success', 'Đã gỡ bỏ hình ảnh phòng khỏi hệ thống thành công!');
            }
        }

        return back();
    }

    /**
     * Remove the specified room type.
     */
    public function destroy(int $id): RedirectResponse
    {
        $roomType = RoomType::findOrFail($id);

        if ($roomType->rooms()->count() > 0) {
            // Tùy chọn: tự động xóa hoặc di chuyển các phòng vật lý
            $roomType->rooms()->delete();
        }

        $roomType->delete();

        return redirect()->route('admin.room-types.index')->with('success', 'Đã xóa hạng phòng và các phòng vật lý liên kết thành công!');
    }
}
