@extends('layouts.app')

@section('content')
<div class="space-y-12">
    <div>
        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">TOPSIS Pipeline</span>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">TOPSIS Matrix & Calculations</h1>
    </div>

    <!-- 1. Final Rankings Section -->
    <div id="ranking" class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden scroll-mt-20">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900 flex items-center">
                <i class="fa-solid fa-trophy mr-2 text-amber-500"></i>
                Final Supplier Rankings (TOPSIS Preference Scores)
            </h3>
            <a href="{{ route('reports.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 flex items-center">
                <i class="fa-solid fa-print mr-1.5 text-slate-400"></i> Print-Ready Report
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 text-[10px] font-bold tracking-wider uppercase">
                        <th class="py-3 px-6 text-center w-20">Rank</th>
                        <th class="py-3 px-6">Supplier Name</th>
                        <th class="py-3 px-6 text-center font-mono">Distance Positive (D+)</th>
                        <th class="py-3 px-6 text-center font-mono">Distance Negative (D-)</th>
                        <th class="py-3 px-6 text-center font-mono">Preference Score (Vi)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($rankings as $rank)
                        <tr class="hover:bg-slate-50/50 transition {{ $rank['rank'] === 1 ? 'bg-amber-50/10' : '' }}">
                            <td class="py-4 px-6 text-center font-bold">
                                @if($rank['rank'] === 1)
                                    <span class="inline-flex items-center justify-center w-7 h-7 bg-amber-100 text-amber-800 rounded-full border border-amber-200">
                                        <i class="fa-solid fa-medal"></i>
                                    </span>
                                @elseif($rank['rank'] === 2)
                                    <span class="inline-flex items-center justify-center w-7 h-7 bg-slate-100 text-slate-800 rounded-full border border-slate-200">
                                        2
                                    </span>
                                @elseif($rank['rank'] === 3)
                                    <span class="inline-flex items-center justify-center w-7 h-7 bg-orange-100 text-orange-850 rounded-full border border-orange-200">
                                        3
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center w-7 h-7 bg-slate-50 text-slate-500 rounded-full border border-slate-100">
                                        {{ $rank['rank'] }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 font-semibold text-slate-900">
                                {{ $rank['supplier_name'] }}
                            </td>
                            <td class="py-4 px-6 text-center font-mono text-slate-600">
                                {{ number_format($rank['d_plus'], 4) }}
                            </td>
                            <td class="py-4 px-6 text-center font-mono text-slate-600">
                                {{ number_format($rank['d_minus'], 4) }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="font-mono font-bold text-base {{ $rank['rank'] === 1 ? 'text-blue-600' : 'text-slate-800' }}">
                                    {{ number_format($rank['score'], 4) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-6 text-center text-slate-400">No calculation data. Input supplier scores first.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. Detailed Steps Accordion/Toggle -->
    <div class="space-y-6">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Calculation Steps Detail</h2>
            <p class="text-xs text-slate-400 mt-1">Trace the exact mathematical steps performed by the TOPSIS engine.</p>
        </div>

        @if(!empty($steps))
            <!-- Step 1: Decision Matrix X -->
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden p-6 space-y-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center">
                    <span class="w-6 h-6 rounded bg-slate-100 text-slate-600 text-xs font-bold flex items-center justify-center mr-2">1</span>
                    Decision Matrix (X)
                </h3>
                <div class="overflow-x-auto border border-slate-150 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase">
                                <th class="py-2.5 px-4">Supplier Name</th>
                                @foreach($criteria as $c)
                                    <th class="py-2.5 px-4 text-center font-bold text-slate-700 font-mono">{{ $c->code }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-mono text-slate-600">
                            @foreach($suppliers as $s)
                                <tr>
                                    <td class="py-2.5 px-4 font-sans font-bold text-slate-800">{{ $s->name }}</td>
                                    @foreach($criteria as $c)
                                        <td class="py-2.5 px-4 text-center">
                                            {{ number_format($steps['matrix_x'][$s->id][$c->id] ?? 0, 2) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                            <tr class="bg-slate-50/50 font-bold border-t border-slate-200">
                                <td class="py-2.5 px-4 font-sans text-slate-700">Column Sum of Squares (\(\sqrt{\sum x^2}\))</td>
                                @foreach($criteria as $c)
                                    <td class="py-2.5 px-4 text-center text-blue-600">
                                        {{ number_format($steps['divider'][$c->id] ?? 0, 4) }}
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Step 2: Normalized Matrix R -->
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden p-6 space-y-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center">
                    <span class="w-6 h-6 rounded bg-slate-100 text-slate-600 text-xs font-bold flex items-center justify-center mr-2">2</span>
                    Normalized Decision Matrix (R)
                </h3>
                <div class="overflow-x-auto border border-slate-150 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase">
                                <th class="py-2.5 px-4">Supplier Name</th>
                                @foreach($criteria as $c)
                                    <th class="py-2.5 px-4 text-center font-bold text-slate-700 font-mono">{{ $c->code }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-mono text-slate-600">
                            @foreach($suppliers as $s)
                                <tr>
                                    <td class="py-2.5 px-4 font-sans font-bold text-slate-800">{{ $s->name }}</td>
                                    @foreach($criteria as $c)
                                        <td class="py-2.5 px-4 text-center">
                                            {{ number_format($steps['matrix_r'][$s->id][$c->id] ?? 0, 4) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Step 3: Weighted Normalized Matrix Y -->
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden p-6 space-y-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center">
                    <span class="w-6 h-6 rounded bg-slate-100 text-slate-600 text-xs font-bold flex items-center justify-center mr-2">3</span>
                    Weighted Normalized Matrix (Y)
                </h3>
                <div class="overflow-x-auto border border-slate-150 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase">
                                <th class="py-2.5 px-4">Supplier Name</th>
                                @foreach($criteria as $c)
                                    <th class="py-2.5 px-4 text-center font-bold text-slate-700 font-mono">
                                        {{ $c->code }}
                                        <div class="text-[9px] font-normal font-sans text-slate-400 capitalize">w = {{ number_format($c->weight, 3) }}</div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-mono text-slate-600">
                            @foreach($suppliers as $s)
                                <tr>
                                    <td class="py-2.5 px-4 font-sans font-bold text-slate-800">{{ $s->name }}</td>
                                    @foreach($criteria as $c)
                                        <td class="py-2.5 px-4 text-center">
                                            {{ number_format($steps['matrix_y'][$s->id][$c->id] ?? 0, 4) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Step 4: Ideal Solutions -->
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden p-6 space-y-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center">
                    <span class="w-6 h-6 rounded bg-slate-100 text-slate-600 text-xs font-bold flex items-center justify-center mr-2">4</span>
                    Positive Ideal (\(A^+\)) and Negative Ideal (\(A^-\)) Solutions
                </h3>
                <div class="overflow-x-auto border border-slate-150 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase">
                                <th class="py-2.5 px-4">Solution Vector</th>
                                @foreach($criteria as $c)
                                    <th class="py-2.5 px-4 text-center font-bold text-slate-700 font-mono">
                                        {{ $c->code }}
                                        <div class="text-[9px] font-normal font-sans text-slate-400 uppercase">({{ $c->type }})</div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-mono text-slate-600">
                            <tr class="bg-emerald-50/30">
                                <td class="py-3 px-4 font-sans font-bold text-emerald-850">Positive Ideal (A+)</td>
                                @foreach($criteria as $c)
                                    <td class="py-3 px-4 text-center font-bold text-emerald-700">
                                        {{ number_format($steps['ideal_positive'][$c->id] ?? 0, 4) }}
                                    </td>
                                @endforeach
                            </tr>
                            <tr class="bg-rose-50/30">
                                <td class="py-3 px-4 font-sans font-bold text-rose-850">Negative Ideal (A-)</td>
                                @foreach($criteria as $c)
                                    <td class="py-3 px-4 text-center font-bold text-rose-700">
                                        {{ number_format($steps['ideal_negative'][$c->id] ?? 0, 4) }}
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Step 5 & 6: Distances and Preferences -->
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden p-6 space-y-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center">
                    <span class="w-6 h-6 rounded bg-slate-100 text-slate-600 text-xs font-bold flex items-center justify-center mr-2">5 & 6</span>
                    Separation Measures & Preference Values
                </h3>
                <div class="overflow-x-auto border border-slate-150 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase">
                                <th class="py-3 px-6">Supplier Name</th>
                                <th class="py-3 px-6 text-center font-mono">Distance to Positive Ideal (D+)</th>
                                <th class="py-3 px-6 text-center font-mono">Distance to Negative Ideal (D-)</th>
                                <th class="py-3 px-6 text-center font-mono font-bold text-slate-700">Closeness Coefficient (V_i)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-mono text-slate-600">
                            @foreach($suppliers as $s)
                                @php
                                    $dPlus = $steps['distance_positive'][$s->id] ?? 0.0;
                                    $dMinus = $steps['distance_negative'][$s->id] ?? 0.0;
                                    $denom = $dPlus + $dMinus;
                                    $v = ($denom > 0) ? ($dMinus / $denom) : 0.0;
                                @endphp
                                <tr class="hover:bg-slate-50/20">
                                    <td class="py-3 px-6 font-sans font-bold text-slate-800">{{ $s->name }}</td>
                                    <td class="py-3 px-6 text-center">{{ number_format($dPlus, 5) }}</td>
                                    <td class="py-3 px-6 text-center">{{ number_format($dMinus, 5) }}</td>
                                    <td class="py-3 px-6 text-center font-bold text-blue-600 text-sm">{{ number_format($v, 5) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <p class="text-sm text-slate-500 bg-white border border-slate-200 p-6 rounded-xl text-center">No evaluations or rankings calculated yet.</p>
        @endif
    </div>
</div>

<!-- MathJax script to render mathematical notations in LaTeX -->
<script type="text/javascript" async
  src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.7/MathJax.js?config=TeX-MML-AM_CHTML">
</script>
@endsection
