<x-admin-pms-layout title="Quản Lý Đặt Phòng - Khách Sạn 3 Miền PMS" breadcrumb="Quản Lý Đặt Phòng">
    <div class="pms-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white leading-tight">
                {{ __('Quản Lý Đặt Phòng') }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Xem danh sách, xác nhận và quản lý trạng thái đặt phòng của khách</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-xs transition gap-1.5">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Về Dashboard</span>
            </a>
            @if($reservations->total() > 0)
                <form method="POST" action="{{ route('admin.reservations.delete-all') }}" onsubmit="return confirm('⚠️ CẢNH BÁO NGUY HIỂM:\n\nBạn có chắc chắn muốn XÓA TOÀN BỘ tất cả các đơn đặt phòng trong toàn bộ hệ thống không?\n\nToàn bộ lịch sử đặt phòng, hóa đơn và dữ liệu thanh toán sẽ bị xóa sạch vĩnh viễn và không thể khôi phục!');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs sm:text-sm font-bold transition shadow-sm" title="Xóa toàn bộ tất cả đơn đặt phòng">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                        <span>Xóa Toàn Bộ Đơn</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div>
        <div class="space-y-6">
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium flex items-center gap-2">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium flex items-center gap-2">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <!-- Bộ lọc trạng thái & Tìm kiếm -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex flex-wrap gap-4 items-center justify-between">
                <form method="GET" action="{{ route('admin.reservations.index') }}" class="flex flex-wrap gap-3 items-center w-full sm:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm theo mã đơn, tên khách, SĐT..." class="rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500 w-64">

                    <select name="status" class="rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tất cả trạng thái</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Chờ xác nhận (Pending)</option>
                        <option value="Confirmed" {{ request('status') == 'Confirmed' ? 'selected' : '' }}>Đã xác nhận (Confirmed)</option>
                        <option value="Checked-in" {{ request('status') == 'Checked-in' ? 'selected' : '' }}>Đang ở (Checked-in)</option>
                        <option value="Checked-out" {{ request('status') == 'Checked-out' ? 'selected' : '' }}>Đã trả phòng (Checked-out)</option>
                        <option value="Canceled" {{ request('status') == 'Canceled' ? 'selected' : '' }}>Đã hủy (Canceled)</option>
                    </select>

                    <button type="submit" class="px-4 py-2 bg-blue-900 hover:bg-blue-800 text-white rounded-lg text-sm font-medium transition">
                        Tìm kiếm & Lọc
                    </button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.reservations.index') }}" class="text-sm text-gray-500 hover:text-gray-700 underline">Xóa lọc</a>
                    @endif
                </form>
            </div>

            <!-- Bảng danh sách đặt phòng -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs uppercase bg-gray-50 text-gray-500 border-b border-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-4">Mã Đơn & Giờ Đặt</th>
                                <th scope="col" class="px-6 py-4">Khách Hàng</th>
                                <th scope="col" class="px-6 py-4">Phòng Được Gán</th>
                                <th scope="col" class="px-6 py-4">Chi Tiết Giờ Nhận / Trả</th>
                                <th scope="col" class="px-6 py-4">Đặt Cọc</th>
                                <th scope="col" class="px-6 py-4">Trạng Thái</th>
                                <th scope="col" class="px-6 py-4 text-right">Xử Lý / Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($reservations as $res)
                                @php
                                    $firstRoomRel = $res->reservationRooms->first();
                                    $room = $firstRoomRel?->room;
                                    $roomType = $room?->roomType;
                                @endphp
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900">#{{ $res->id }}</div>
                                        <div class="text-[11px] text-gray-500 font-medium mt-0.5">
                                            🕒 {{ $res->created_at->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }} ({{ $res->created_at->timezone('Asia/Ho_Chi_Minh')->locale('vi')->diffForHumans() }})
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-gray-900">{{ $res->guest->name ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-500">📞 {{ $res->guest->phone ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($room)
                                            <div class="font-bold text-blue-900">Phòng {{ $room->room_number }}</div>
                                            <div class="text-xs text-gray-500">{{ $roomType->name ?? '' }}</div>
                                        @else
                                            <span class="text-xs text-amber-600 font-semibold">Chưa gán phòng</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-xs space-y-1">
                                        <div>
                                            <span class="text-gray-500">📥 Nhận:</span>
                                            <strong>{{ $res->check_in_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}</strong>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">📤 Trả:</span>
                                            <strong>{{ $res->check_out_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}</strong>
                                        </div>
                                        @if($res->status === 'Checked-in')
                                            <div class="text-[11px] text-emerald-700 font-semibold pt-0.5">
                                                🟢 Đã nhận lúc: {{ $res->updated_at->format('H:i - d/m/Y') }}
                                            </div>
                                        @elseif($res->status === 'Checked-out')
                                            <div class="text-[11px] text-gray-700 font-semibold pt-0.5">
                                                🟣 Đã trả lúc: {{ $res->updated_at->format('H:i - d/m/Y') }}
                                            </div>
                                        @elseif($res->status === 'Canceled')
                                            <div class="text-[11px] text-rose-700 font-semibold pt-0.5">
                                                🔴 Hủy lúc: {{ $res->updated_at->format('H:i - d/m/Y') }}
                                            </div>
                                            @if($res->cancellation_reason)
                                                <div class="text-[10px] text-rose-500 italic">
                                                    ({{ $res->cancellation_reason }})
                                                </div>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($res->deposit > 0)
                                            <span class="text-emerald-700 font-semibold text-xs bg-emerald-50 px-2 py-1 rounded">
                                                {{ number_format($res->deposit, 0, ',', '.') }}đ
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs">Chưa cọc</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($res->status === 'Pending')
                                            <span class="px-2.5 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-semibold">
                                                Chờ xác nhận
                                            </span>
                                        @elseif($res->status === 'Confirmed')
                                            <span class="px-2.5 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                                Đã xác nhận
                                            </span>
                                        @elseif($res->status === 'Checked-in')
                                            <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-semibold">
                                                Đang ở (Checked-in)
                                            </span>
                                        @elseif($res->status === 'Checked-out')
                                            <span class="px-2.5 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-semibold">
                                                Đã trả phòng
                                            </span>
                                        @elseif($res->status === 'Canceled')
                                            <span class="px-2.5 py-1 bg-rose-100 text-rose-800 rounded-full text-xs font-semibold">
                                                Đã hủy
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-1 whitespace-nowrap">
                                        <a href="{{ route('admin.reservations.show', $res->id) }}" class="inline-flex items-center px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded text-xs font-medium transition">
                                            Xem
                                        </a>

                                        @if($res->status === 'Pending')
                                            <form method="POST" action="{{ route('admin.reservations.confirm', $res->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-2.5 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs font-semibold transition" title="Xác nhận đơn">
                                                    Xác nhận
                                                </button>
                                            </form>
                                        @endif

                                        @php
                                            $resInvoice = $res->invoices->first();
                                            $resGross = (float) ($resInvoice?->gross_total ?? 0);
                                            $resPaid = (float) ($resInvoice?->payments?->sum('amount') ?? 0);
                                            $resRemaining = max(0, $resGross - $resPaid);
                                        @endphp
                                        @if(!in_array($res->status, ['Canceled', 'No-show'], true) && $resInvoice?->status !== 'Paid' && $resRemaining > 0)
                                            <form method="POST" action="{{ route('admin.reservations.confirm-payment', $res->id) }}" class="inline" onsubmit="return confirm('Xác nhận đã nhận đủ {{ number_format($resRemaining, 0, ',', '.') }}đ cho đơn #{{ $res->id }}?');">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-2.5 py-1 bg-amber-500 hover:bg-amber-600 text-white rounded text-xs font-semibold transition" title="Xác nhận đã nhận tiền chuyển khoản">
                                                    💳 Đã nhận tiền
                                                </button>
                                            </form>
                                        @endif

                                        @if($res->status === 'Confirmed')
                                            <form method="POST" action="{{ route('admin.reservations.check-in', $res->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-semibold transition" title="Khách nhận phòng">
                                                    Nhận phòng
                                                </button>
                                            </form>
                                        @endif

                                        @if($res->status === 'Checked-in')
                                            <form method="POST" action="{{ route('admin.reservations.check-out', $res->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-2.5 py-1 bg-purple-600 hover:bg-purple-700 text-white rounded text-xs font-semibold transition" title="Khách trả phòng">
                                                    Trả phòng
                                                </button>
                                            </form>
                                        @endif

                                        @if(in_array($res->status, ['Pending', 'Confirmed']))
                                            <form method="POST" action="{{ route('admin.reservations.cancel', $res->id) }}" class="inline" onsubmit="return confirm('Bạn có chắc muốn hủy đơn đặt phòng này?');">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded text-xs font-medium transition" title="Hủy đơn">
                                                    Hủy
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Nút Xóa hoàn toàn đơn này -->
                                        <form method="POST" action="{{ route('admin.reservations.destroy', $res->id) }}" class="inline" onsubmit="return confirm('⚠️ CẢNH BÁO:\n\nBạn có chắc chắn muốn XÓA HOÀN TOÀN đơn đặt phòng #{{ $res->id }} khỏi cơ sở dữ liệu? Dữ liệu đơn này sẽ bị xóa vĩnh viễn.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded text-xs font-bold transition" title="Xóa hoàn toàn đơn này">
                                                🗑️ Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                                        Không tìm thấy đơn đặt phòng nào.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($reservations->hasPages())
                    <div class="p-4 border-t border-gray-100">
                        {{ $reservations->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-pms-layout>
