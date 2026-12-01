@php
    $accentStyles = [
        'navy' => 'bg-slate-900/10 text-slate-800 dark:bg-slate-700/60 dark:text-slate-100',
        'blue' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-sky-300',
        'emerald' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300',
        'amber' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300',
        'rose' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300',
        'indigo' => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300',
        'sky' => 'bg-sky-50 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300',
        'orange' => 'bg-orange-50 text-orange-700 dark:bg-orange-950/60 dark:text-orange-300',
        'purple' => 'bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300',
        'gold' => 'bg-amber-100/80 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
    ];
@endphp

<section aria-label="10 Chỉ số KPI cốt lõi">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        @foreach($kpis as $kpi)
            @php
                $badgeCls = $accentStyles[$kpi['accent']] ?? $accentStyles['blue'];
                $isRevenue = $kpi['key'] === 'total_revenue';
            @endphp
            <div class="pms-card p-4 sm:p-5 flex flex-col justify-between relative group" title="{{ $kpi['tooltip'] }}">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">
                            <span class="truncate">{{ $kpi['label'] }}</span>
                            <span class="cursor-help text-slate-400 hover:text-blue-600" title="{{ $kpi['tooltip'] }}">
                                <i data-lucide="info" class="w-3 h-3"></i>
                            </span>
                        </div>
                        <div class="{{ $isRevenue ? 'text-xl sm:text-2xl' : 'text-2xl sm:text-3xl' }} font-extrabold text-slate-900 dark:text-white mt-2 tracking-tight">
                            {{ $kpi['value'] }}
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $badgeCls }}">
                        <i data-lucide="{{ $kpi['icon'] }}" class="w-5 h-5"></i>
                    </div>
                </div>

                <div class="mt-3 pt-2.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2 text-[11px]">
                    <span class="text-slate-500 dark:text-slate-400 truncate">{{ $kpi['sub'] }}</span>
                    @if($kpi['delta'] !== null)
                        @php $isUp = $kpi['delta'] >= 0; @endphp
                        <span class="inline-flex items-center gap-0.5 font-bold px-1.5 py-0.5 rounded-full shrink-0 {{ $isUp ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300' }}">
                            <i data-lucide="{{ $isUp ? 'trending-up' : 'trending-down' }}" class="w-3 h-3"></i>
                            <span>{{ $isUp ? '+' : '' }}{{ $kpi['delta'] }}%</span>
                        </span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>
