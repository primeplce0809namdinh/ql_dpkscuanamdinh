<x-customer-portal-layout title="Hoàn Tiền & Hủy Phòng - Khách sạn 3 miền">
    <div class="flex flex-col md:flex-row md:items-center justify-between pb-6 mb-6 border-b border-slate-200 gap-4">
        <div>
            <div class="inline-flex items-center gap-2 mb-1.5">
                <span class="bg-amber-100 text-amber-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full uppercase">Tính năng mới</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 serif-font">Hoàn Tiền &amp; Hủy Phòng</h1>
            <p class="text-slate-500 mt-1 text-sm">Gửi yêu cầu hủy phòng / hoàn tiền về tài khoản ngân hàng hoặc thẻ đã liên kết và theo dõi tiến độ xử lý.</p>
        </div>
        <a href="{{ route('my.bookings') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200 text-slate-700 font-semibold text-xs sm:text-sm rounded-lg hover:bg-slate-50 transition">
            <i class="fa-regular fa-calendar-check text-blue-700"></i>
            <span>Xem đặt chỗ của tôi</span>
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Tóm tắt hoàn tiền -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Yêu cầu đang chờ duyệt</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-2">{{ $summary['pending_count'] }}</div>
            <div class="text-xs text-slate-400 mt-1">Đang chờ lễ tân / Admin xác nhận</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Tổng tiền đã duyệt / hoàn</div>
            <div class="text-2xl font-extrabold text-emerald-700 mt-2">{{ number_format($summary['refunded_total'], 0, ',', '.') }}đ</div>
            <div class="text-xs text-slate-400 mt-1">{{ $summary['completed_count'] }} yêu cầu đã xử lý</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Đơn đủ điều kiện yêu cầu</div>
            <div class="text-2xl font-extrabold text-blue-900 mt-2">{{ $summary['eligible_count'] }}</div>
            <div class="text-xs text-slate-400 mt-1">Bao gồm đơn Pending, Confirmed hoặc đã hủy</div>
        </div>
    </div>

    <!-- Form gửi yêu cầu hoàn tiền mới -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-5 flex-wrap gap-2">
            <div>
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-money-bill-transfer text-blue-700"></i>
                    <span>Gửi Yêu Cầu Hoàn Tiền / Hủy Phòng</span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Thông tin ngân hàng/thẻ mặc định được lấy từ Hồ sơ của bạn (có thể chỉnh sửa trước khi gửi).</p>
            </div>
            <a href="{{ route('profile.edit') }}#payment-card-section" class="text-xs font-semibold text-blue-700 hover:underline">
                Cập nhật thẻ mặc định trong Hồ sơ &rarr;
            </a>
        </div>

        @if($eligibleReservations->isEmpty())
            <div class="p-5 bg-slate-50 border border-slate-200/80 rounded-xl text-center">
                <p class="text-sm font-semibold text-slate-700">Hiện bạn không có đơn đặt phòng nào cần gửi yêu cầu hoàn tiền.</p>
                <p class="text-xs text-slate-500 mt-1">Khi có đơn đặt phòng đang chờ xác nhận, đã xác nhận hoặc đã hủy có khoản đặt cọc, bạn có thể gửi yêu cầu tại đây.</p>
            </div>
        @else
            <form method="POST" action="{{ route('my.refunds.store') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="reservation_id" class="block text-xs font-bold text-slate-700 mb-1.5">Chọn đơn đặt phòng *</label>
                        <select id="reservation_id" name="reservation_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                            <option value="">-- Chọn đơn đặt phòng --</option>
                            @foreach($eligibleReservations as $res)
                                @php
                                    $rr = $res->reservationRooms->first();
                                    $roomTypeName = $rr?->room?->roomType?->name ?? 'Phòng khách sạn';
                                    $inv = $res->invoices->first();
                                    $paid = $inv ? (float) $inv->payments->sum('amount') : 0;
                                    $amt = $paid > 0 ? $paid : (float) ($res->deposit ?? 0);
                                @endphp
                                <option value="{{ $res->id }}" {{ old('reservation_id', request('reservation_id')) == $res->id ? 'selected' : '' }}>
                                    Đơn #{{ $res->id }} - {{ $roomTypeName }} ({{ $res->status }} | Đã thu/cọc: {{ number_format($amt, 0, ',', '.') }}đ)
                                </option>
                            @endforeach
                        </select>
                        @error('reservation_id')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="refund_method" class="block text-xs font-bold text-slate-700 mb-1.5">Phương thức nhận tiền hoàn *</label>
                        @php
                            $defaultMethod = old('refund_method', $user->payment_method_type === 'card' ? 'card' : 'bank');
                        @endphp
                        <select id="refund_method" name="refund_method" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                            <option value="bank" {{ $defaultMethod === 'bank' ? 'selected' : '' }}>Chuyển khoản ngân hàng</option>
                            <option value="card" {{ $defaultMethod === 'card' ? 'selected' : '' }}>Hoàn về thẻ tín dụng / ghi nợ</option>
                        </select>
                        @error('refund_method')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="bank_name" class="block text-xs font-bold text-slate-700 mb-1.5">Tên ngân hàng / Loại thẻ *</label>
                        <input id="bank_name" name="bank_name" type="text" required value="{{ old('bank_name', $user->bank_name) }}" placeholder="VD: TPBank, Vietcombank, Visa..." class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                        @error('bank_name')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="bank_account_number" class="block text-xs font-bold text-slate-700 mb-1.5">Số tài khoản / Số thẻ *</label>
                        <input id="bank_account_number" name="bank_account_number" type="text" required value="{{ old('bank_account_number', $user->bank_account_number) }}" placeholder="Nhập số tài khoản nhận tiền" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                        @error('bank_account_number')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="bank_account_holder" class="block text-xs font-bold text-slate-700 mb-1.5">Tên chủ tài khoản *</label>
                        <input id="bank_account_holder" name="bank_account_holder" type="text" required value="{{ old('bank_account_holder', $user->bank_account_holder ?: strtoupper($user->name)) }}" placeholder="VD: NGUYEN VAN A" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm uppercase focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                        @error('bank_account_holder')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="reason" class="block text-xs font-bold text-slate-700 mb-1.5">Lý do hủy phòng / yêu cầu hoàn tiền *</label>
                    <textarea id="reason" name="reason" rows="3" required placeholder="Mô tả ngắn gọn lý do thay đổi kế hoạch hoặc yêu cầu hoàn tiền..." class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600">{{ old('reason') }}</textarea>
                    @error('reason')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-900 hover:bg-blue-800 text-white text-sm font-bold transition shadow-sm">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Gửi yêu cầu hoàn tiền</span>
                    </button>
                </div>
            </form>
        @endif
    </div>

    <!-- Danh sách yêu cầu hoàn tiền đã gửi -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Lịch Sử Yêu Cầu Hoàn Tiền</h2>
                <p class="text-xs text-slate-500">Theo dõi trạng thái xử lý và phản hồi từ bộ phận quản trị</p>
            </div>
            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">{{ $refundRequests->total() }} yêu cầu</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3 font-bold">Mã YC / Đơn</th>
                        <th class="px-5 py-3 font-bold">Tài khoản nhận</th>
                        <th class="px-5 py-3 font-bold text-right">Số tiền hoàn</th>
                        <th class="px-5 py-3 font-bold">Lý do &amp; Phản hồi</th>
                        <th class="px-5 py-3 font-bold">Trạng thái</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @forelse($refundRequests as $refund)
                        @php
                            $badge = $refund->status_badge;
                            $displayAmount = $refund->approved_amount !== null ? $refund->approved_amount : $refund->requested_amount;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition align-top">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="font-bold text-slate-900">#YC-{{ $refund->id }}</div>
                                <div class="text-xs text-blue-700 font-semibold">Đơn #{{ $refund->reservation_id }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $refund->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                <div class="font-bold text-slate-800">{{ $refund->bank_name }}</div>
                                <div class="font-mono text-slate-600">{{ $refund->bank_account_number }}</div>
                                <div class="text-slate-500">{{ $refund->bank_account_holder }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="font-extrabold text-emerald-700">{{ number_format((float) $displayAmount, 0, ',', '.') }}đ</div>
                                @if($refund->approved_amount !== null && $refund->approved_amount != $refund->requested_amount)
                                    <div class="text-[11px] text-slate-400">Yêu cầu: {{ number_format((float) $refund->requested_amount, 0, ',', '.') }}đ</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs max-w-xs">
                                <div class="text-slate-700 font-medium">{{ $refund->reason }}</div>
                                @if($refund->admin_note)
                                    <div class="mt-1.5 p-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-600">
                                        <strong>Admin:</strong> {{ $refund->admin_note }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $badge['badge_class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                Bạn chưa có yêu cầu hoàn tiền nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($refundRequests->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $refundRequests->links() }}
            </div>
        @endif
    </div>
</x-customer-portal-layout>
