@extends('layouts.app')

@section('content')
<div class="space-y-8">

    <!-- Top Management Overview Bar -->
    <div class="flex items-center justify-between">
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Management Overview</span>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">Dashboard Overview</h1>
        </div>
        <div class="flex items-center space-x-3">
            <button class="bg-white border border-slate-200 px-4 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 transition flex items-center">
                <i class="fa-regular fa-calendar mr-2 text-slate-400"></i>
                <span>Nov 2023 - Jan 2024</span>
            </button>
            <a href="{{ route('reports.index') }}" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-bold text-white shadow-md shadow-blue-200 hover:shadow-blue-300 transition flex items-center">
                <i class="fa-solid fa-download mr-2"></i>
                <span>Export Report</span>
            </a>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Total Supplier -->
        <div class="bg-white p-6 border border-slate-200 rounded-xl flex items-center justify-between shadow-sm">
            <div class="space-y-2">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Supplier</span>
                <p class="text-3xl font-bold text-slate-950">{{ $totalSuppliers }}</p>
            </div>
            <div class="flex flex-col items-end space-y-2">
                <span class="px-2 py-0.5 text-[10px] font-bold text-blue-600 bg-blue-50 border border-blue-100 rounded-full flex items-center">
                    <i class="fa-solid fa-arrow-trend-up mr-1"></i> +2 New
                </span>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 text-lg">
                    <i class="fa-solid fa-folder"></i>
                </div>
            </div>
        </div>

        <!-- Card 2: Total Kriteria -->
        <div class="bg-white p-6 border border-slate-200 rounded-xl flex items-center justify-between shadow-sm">
            <div class="space-y-2">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Kriteria</span>
                <p class="text-3xl font-bold text-slate-950">{{ $totalCriteria }}</p>
            </div>
            <div class="flex flex-col items-end space-y-2">
                <span class="px-2 py-0.5 text-[10px] font-bold text-emerald-600 bg-emerald-50 border border-emerald-100 rounded-full flex items-center">
                    <i class="fa-solid fa-check mr-1"></i> Validated
                </span>
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 text-lg">
                    <i class="fa-solid fa-list-check"></i>
                </div>
            </div>
        </div>

        <!-- Card 3: Total Penilaian -->
        <div class="bg-white p-6 border border-slate-200 rounded-xl flex items-center justify-between shadow-sm">
            <div class="space-y-2">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Penilaian</span>
                <p class="text-3xl font-bold text-slate-950">{{ $totalPenilaian }}</p>
            </div>
            <div class="flex flex-col items-end space-y-2">
                <span class="px-2 py-0.5 text-[10px] font-bold text-purple-600 bg-purple-50 border border-purple-100 rounded-full flex items-center">
                    <i class="fa-solid fa-circle-check mr-1"></i> Complete
                </span>
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600 text-lg">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
            </div>
        </div>

        <!-- Card 4: Best Ranking -->
        <div class="bg-white p-6 border border-slate-200 rounded-xl flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Best Ranking</span>
                <p class="text-lg font-bold text-slate-950 truncate max-w-[150px]">{{ $bestRanking }}</p>
            </div>
            <div class="flex flex-col items-end space-y-2">
                <span class="px-2 py-0.5 text-[10px] font-bold text-amber-600 bg-amber-50 border border-amber-100 rounded-full flex items-center">
                    TOPSIS Winner
                </span>
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600 text-lg">
                    <i class="fa-solid fa-trophy"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Section (TOPSIS Chart & Recent Activities) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Performance Matrix (TOPSIS score) -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm lg:col-span-2 space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900">Performance Matrix (TOPSIS Score)</h3>
                <a href="{{ route('topsis.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 transition">View All Data</a>
            </div>

            <!-- Custom Horizontal Progress Bars -->
            <div class="space-y-5">
                @forelse(array_slice($rankings, 0, 4) as $rank)
                    <div class="space-y-2">
                        <div class="flex justify-between items-center text-sm">
                            <span class="font-bold text-slate-700">{{ $rank['supplier_name'] }}</span>
                            <span class="font-bold text-blue-600">{{ number_format($rank['score'], 3) }}</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                            <div class="bg-blue-600 h-full rounded-full transition-all duration-500" style="width: {{ $rank['score'] * 100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No evaluations or rankings calculated yet. Please enter evaluations and criteria comparisons.</p>
                @endforelse
            </div>

            <!-- Information Callout Box -->
            <div class="bg-blue-50/50 border border-blue-100 rounded-lg p-4 flex items-start space-x-3">
                <i class="fa-solid fa-circle-info text-blue-500 text-lg mt-0.5"></i>
                <p class="text-xs text-slate-500 leading-relaxed">
                    The scores above are calculated based on the Analytic Hierarchy Process (AHP) weights for {{ $totalCriteria }} criteria and processed via the TOPSIS method.
                </p>
            </div>
        </div>

        <!-- Right: Recent Activities -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-6 flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900 mb-6">Recent Activities</h3>
                <div class="relative pl-6 border-l border-slate-150 space-y-6">
                    @foreach($activities as $act)
                        <div class="relative">
                            <!-- Bullet indicator -->
                            <div class="absolute -left-[30px] top-1 w-2.5 h-2.5 bg-blue-600 border border-white rounded-full"></div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800 leading-snug">{{ $act['title'] }}</h4>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $act['description'] }}</p>
                                <span class="text-[10px] text-slate-400 font-medium mt-1 block uppercase">{{ $act['time'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100">
                <button class="w-full text-center py-2 border border-slate-200 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
                    View History Log
                </button>
            </div>
        </div>
    </div>

    <!-- Active Criteria Matrix (AHP) Section -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900 flex items-center">
                <i class="fa-solid fa-table-list mr-2 text-slate-400"></i>
                Active Criteria Matrix (AHP)
            </h3>
            <span class="px-2.5 py-0.5 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-full">
                Validated (CR = {{ number_format($cr, 3) }})
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-250 text-slate-400 text-[10px] font-bold tracking-wider uppercase">
                        <th class="py-3 px-6">Criteria Name</th>
                        <th class="py-3 px-6">Weight (Wj)</th>
                        <th class="py-3 px-6">Type</th>
                        <th class="py-3 px-6">Consistency Ratio</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($criteria as $criterion)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-semibold text-slate-800">{{ $criterion->name }}</td>
                            <td class="py-4 px-6 text-slate-600 font-mono">{{ number_format($criterion->weight, 3) }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-full {{ $criterion->type === 'benefit' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-rose-50 text-rose-600 border border-rose-100' }}">
                                    {{ $criterion->type }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-mono text-blue-600">{{ number_format($cr, 3) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 px-6 text-center text-slate-400">No criteria found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
