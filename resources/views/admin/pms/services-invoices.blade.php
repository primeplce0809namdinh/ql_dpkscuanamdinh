<x-admin-pms-layout title="Dịch Vụ & Hóa Đơn - Khách Sạn 3 Miền PMS" breadcrumb="Dịch Vụ & Hóa Đơn">
    <div class="pms-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white flex items-center gap-2">
                <i data-lucide="concierge-bell" class="w-5 h-5 text-pink-500 dark:text-amber-300"></i>
                <span>Quản Lý Dịch Vụ &amp; Hóa Đơn Thanh Toán</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Danh mục dịch vụ đi kèm, bảng giá và theo dõi hóa đơn / lịch sử thanh toán trong Database</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('admin.reservations.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-900 hover:bg-blue-800 text-white text-xs font-bold transition">
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                <span>Xem đơn đặt phòng</span>
            </a>
        </div>
    </div>

    <!-- Thống kê nhanh Tài chính & Dịch vụ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Tổng giá trị hóa đơn</div>
            <div class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ number_format($summary['total_gross'], 0, ',', '.') }}đ</div>
        </div>
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Tổng giao dịch đã thu</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ number_format($summary['total_payments'], 0, ',', '.') }}đ</div>
        </div>
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Tổng ưu đãi / giảm giá</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ number_format($summary['total_discount'], 0, ',', '.') }}đ</div>
        </div>
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Hóa đơn chưa thu đủ &bull; Dịch vụ</div>
            <div class="text-2xl font-extrabold text-rose-600 mt-1">{{ $summary['unpaid_count'] }} <span class="text-xs font-normal text-slate-400">hóa đơn</span> &bull; {{ $summary['services_count'] }} <span class="text-xs font-normal text-slate-400">DV</span></div>
        </div>
    </div>

    <!-- Danh mục Dịch vụ + Form Thêm Dịch Vụ -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="pms-card p-5 lg:col-span-5 space-y-4">
            <h2 class="text-sm font-extrabold text-slate-900 dark:text-white flex items-center gap-2 border-b border-slate-100 dark:border-slate-800 pb-3">
                <i data-lucide="plus-circle" class="w-4 h-4 text-blue-600"></i>
                <span>Thêm Dịch Vụ Khách Sạn Mới</span>
            </h2>

            <form method="POST" action="{{ route('admin.services-invoices.services.store') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Tên dịch vụ *</label>
                    <input type="text" name="name" required placeholder="VD: Đưa đón sân bay VIP, Buffet sáng..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Đơn giá (VNĐ) *</label>
                    <input type="number" name="price" required min="0" step="1000" placeholder="VD: 250000" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
                @if($categories->isNotEmpty())
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Nhóm dịch vụ</label>
                        <select name="service_category_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <button type="submit" class="w-full py-2.5 rounded-xl bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs uppercase tracking-wider transition">
                    + Lưu Dịch Vụ Vào DB
                </button>
            </form>
        </div>

        <div class="pms-card p-5 lg:col-span-7 overflow-hidden">
            <h2 class="text-sm font-extrabold text-slate-900 dark:text-white flex items-center gap-2 border-b border-slate-100 dark:border-slate-800 pb-3 mb-3">
                <i data-lucide="list-checks" class="w-4 h-4 text-emerald-600"></i>
                <span>Danh Sách Dịch Vụ Đang Cung Cấp ({{ $services->count() }})</span>
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 dark:bg-slate-800 text-[11px] uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-2.5">ID</th>
                            <th class="px-4 py-2.5">Tên dịch vụ</th>
                            <th class="px-4 py-2.5">Nhóm</th>
                            <th class="px-4 py-2.5 text-right">Đơn giá</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($services as $svc)
                            <tr>
                                <td class="px-4 py-2.5 font-mono text-slate-400">#{{ $svc->id }}</td>
                                <td class="px-4 py-2.5 font-bold text-slate-900 dark:text-white">{{ $svc->name }}</td>
                                <td class="px-4 py-2.5 text-slate-500">{{ $svc->serviceCategory?->name ?? 'Khách sạn' }}</td>
                                <td class="px-4 py-2.5 text-right font-bold text-blue-800 dark:text-amber-300">{{ number_format((float) $svc->price, 0, ',', '.') }}đ</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-400">Chưa có dịch vụ nào trong bảng services.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bảng Hóa đơn thanh toán -->
    <div class="pms-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">Danh Sách Hóa Đơn (Invoices)</h2>
                <p class="text-[11px] text-slate-500">Dữ liệu thực tế từ bảng invoices &amp; payments</p>
            </div>
            <form method="GET" action="{{ route('admin.services-invoices.index') }}" class="flex items-center gap-2">
                <select name="invoice_status" class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs">
                    <option value="">Tất cả trạng thái</option>
                    <option value="Paid" {{ request('invoice_status') === 'Paid' ? 'selected' : '' }}>Đã thanh toán (Paid)</option>
                    <option value="Partial" {{ request('invoice_status') === 'Partial' ? 'selected' : '' }}>Cọc một phần (Partial)</option>
                    <option value="Unpaid" {{ request('invoice_status') === 'Unpaid' ? 'selected' : '' }}>Chưa thanh toán (Unpaid)</option>
                </select>
                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-navy-900 text-white text-xs font-bold">Lọc</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 dark:bg-slate-800 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Hóa đơn</th>
                        <th class="px-4 py-3">Khách &amp; Phòng</th>
                        <th class="px-4 py-3 text-right">Tiền phòng</th>
                        <th class="px-4 py-3 text-right">Dịch vụ</th>
                        <th class="px-4 py-3 text-right">Giảm giá</th>
                        <th class="px-4 py-3 text-right">Tổng cộng</th>
                        <th class="px-4 py-3">Trạng thái</th>
                        <th class="px-4 py-3 text-right">Chi tiết</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($invoices as $inv)
                        @php
                            $res = $inv->reservation;
                            $rm = $res?->reservationRooms->first()?->room;
                            $invBadge = $inv->status === 'Paid'
                                ? 'bg-emerald-100 text-emerald-800'
                                : ($inv->status === 'Partial' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800');
                        @endphp
                        <tr>
                            <td class="px-4 py-3 font-bold text-slate-900 dark:text-white">INV-#{{ $inv->id }} <span class="text-slate-400 font-normal">(Đơn #{{ $inv->reservation_id }})</span></td>
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $res?->guest?->name ?? 'N/A' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $rm ? 'Phòng ' . $rm->room_number : '' }}</div>
                            </td>
                            <td class="px-4 py-3 text-right">{{ number_format((float) $inv->room_charge, 0, ',', '.') }}đ</td>
                            <td class="px-4 py-3 text-right">{{ number_format((float) $inv->service_charge, 0, ',', '.') }}đ</td>
                            <td class="px-4 py-3 text-right text-emerald-600 font-semibold">-{{ number_format((float) $inv->discount, 0, ',', '.') }}đ</td>
                            <td class="px-4 py-3 text-right font-extrabold text-blue-900 dark:text-amber-300">{{ number_format((float) $inv->gross_total, 0, ',', '.') }}đ</td>
                            <td class="px-4 py-3"><span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold {{ $invBadge }}">{{ $inv->status }}</span></td>
                            <td class="px-4 py-3 text-right">
                                @if($res)
                                    <a href="{{ route('admin.reservations.show', $res->id) }}" class="text-blue-700 dark:text-sky-400 font-bold hover:underline">Xem đơn &rarr;</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-slate-400">Chưa có hóa đơn nào trong cơ sở dữ liệu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($invoices->hasPages())
            <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-800">{{ $invoices->links() }}</div>
        @endif
    </div>
</x-admin-pms-layout>
