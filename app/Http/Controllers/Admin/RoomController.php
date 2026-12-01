<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RoomController extends Controller
{
    /**
     * Display a listing of rooms.
     */
    public function index(Request $request): View
    {
        $query = Room::with('roomType');

        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->room_type_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rooms = $query->orderBy('room_number')->paginate(15);
        $roomTypes = RoomType::all();

        return view('admin.rooms.index', compact('rooms', 'roomTypes'));
    }

    /**
     * Show the form for creating a new room.
     */
    public function create(): View
    {
        $roomTypes = RoomType::all();
        return view('admin.rooms.create', compact('roomTypes'));
    }

    /**
     * Store a newly created room (supports single room or multiple comma-separated rooms).
     */
    public function store(Request $request): RedirectResponse
    {
        $rawRoomNumber = trim((string) $request->input('room_number', ''));

        // Kiểm tra xem có nhập nhiều phòng dạng danh sách (phân tách bởi dấu phẩy hoặc chấm phẩy)
        if (str_contains($rawRoomNumber, ',') || str_contains($rawRoomNumber, ';')) {
            $request->validate([
                'room_type_id' => 'required|exists:room_types,id',
                'floor' => 'nullable|string|max:50',
                'status' => 'required|in:Clean,Dirty,Occupied,OOO',
            ]);

            $splitNumbers = preg_split('/[,;\s]+/', $rawRoomNumber, -1, PREG_SPLIT_NO_EMPTY);
            $createdCount = 0;

            foreach ($splitNumbers as $num) {
                $trimmedNum = trim($num);
                if (!empty($trimmedNum)) {
                    Room::firstOrCreate(
                        ['room_number' => $trimmedNum],
                        [
                            'room_type_id' => $request->room_type_id,
                            'floor' => $request->floor ?: 'Tầng 1',
                            'status' => $request->status,
                        ]
                    );
                    $createdCount++;
                }
            }

            return redirect()->route('admin.rooms.index')->with('success', "Đã thêm nhanh {$createdCount} phòng vật lý vào cơ sở dữ liệu thành công!");
        }

        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|string|max:50|unique:rooms,room_number',
            'floor' => 'nullable|string|max:50',
            'status' => 'required|in:Clean,Dirty,Occupied,OOO',
        ]);

        Room::create($validated);

        return redirect()->route('admin.rooms.index')->with('success', 'Thêm phòng mới #' . $validated['room_number'] . ' thành công!');
    }

    /**
     * Show the form for editing the specified room.
     */
    public function edit(int $id): View
    {
        $room = Room::findOrFail($id);
        $roomTypes = RoomType::all();
        return view('admin.rooms.edit', compact('room', 'roomTypes'));
    }

    /**
     * Update the specified room.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $room = Room::findOrFail($id);

        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|string|max:50|unique:rooms,room_number,' . $room->id,
            'floor' => 'nullable|string|max:50',
            'status' => 'required|in:Clean,Dirty,Occupied,OOO',
        ]);

        $room->update($validated);

        return redirect()->route('admin.rooms.index')->with('success', 'Cập nhật thông tin phòng thành công!');
    }

    /**
     * Remove the specified room.
     */
    public function destroy(int $id): RedirectResponse
    {
        $room = Room::findOrFail($id);

        if ($room->reservationRooms()->count() > 0) {
            return back()->with('error', 'Không thể xóa phòng này vì đã có lịch sử đặt phòng liên kết!');
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')->with('success', 'Đã xóa phòng thành công!');
    }
}
