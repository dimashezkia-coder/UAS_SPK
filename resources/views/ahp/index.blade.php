@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">AHP Calculation Engine</span>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">Bobot AHP Pairwise Comparisons</h1>
    </div>

    <!-- Calculations Info Summary Card -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-2">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Principal Eigenvalue (λ max)</span>
            <p class="text-2xl font-mono font-bold text-slate-900">{{ number_format($ahpResult['lambda_max'] ?? 0, 3) }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-2">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Consistency Index (CI)</span>
            <p class="text-2xl font-mono font-bold text-slate-900">{{ number_format($ahpResult['ci'] ?? 0, 3) }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-2">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Consistency Ratio (CR)</span>
            <div class="flex items-center space-x-2">
                <p class="text-2xl font-mono font-bold text-slate-900">{{ number_format($ahpResult['cr'] ?? 0, 3) }}</p>
                <span class="px-2 py-0.5 text-xs font-bold rounded-full {{ ($ahpResult['is_consistent'] ?? false) ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-rose-50 text-rose-600 border border-rose-100' }}">
                    {{ ($ahpResult['is_consistent'] ?? false) ? 'Consistent' : 'Inconsistent (CR >= 0.1)' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Pairwise Matrix Card Form -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden p-6 space-y-6">
        <div>
            <h3 class="text-base font-bold text-slate-900">Pairwise Comparison Input Matrix</h3>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                Compare the importance of Criterion A (Row) with Criterion B (Column). The system will automatically compute the reciprocals for the opposite values.
            </p>
        </div>

        <form method="POST" action="{{ route('ahp.update') }}">
            @csrf
            
            <div class="overflow-x-auto border border-slate-150 rounded-xl">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-250 text-slate-400 text-[10px] font-bold tracking-wider uppercase">
                            <th class="py-3 px-4 bg-slate-100/50">Criteria</th>
                            @foreach($criteria as $c)
                                <th class="py-3 px-4 text-center font-bold text-slate-700 min-w-[120px]">{{ $c->code }} - {{ $c->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($criteria as $iIndex => $rowCriteria)
                            <tr class="hover:bg-slate-50/20">
                                <!-- Row title -->
                                <td class="py-4 px-4 font-bold text-slate-800 bg-slate-50/50">
                                    {{ $rowCriteria->code }} - {{ $rowCriteria->name }}
                                </td>
                                
                                @foreach($criteria as $jIndex => $colCriteria)
                                    <td class="py-4 px-4 text-center">
                                        @if($iIndex === $jIndex)
                                            <!-- Diagonal (same element = 1) -->
                                            <span class="font-bold text-slate-400 font-mono">1.0</span>
                                        @elseif($iIndex < $jIndex)
                                            <!-- Upper Triangle: USER INPUT -->
                                            <select name="comparisons[{{ $rowCriteria->id }}][{{ $colCriteria->id }}]" 
                                                    class="w-full bg-slate-50 border border-slate-200 rounded-lg px-2 py-1.5 font-mono text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                                                @php
                                                    $currVal = $comparisons[$rowCriteria->id][$colCriteria->id] ?? 1.0;
                                                    // Standard Saaty AHP Options
                                                    $options = [
                                                        '9.0' => '9 - Extremely More Important',
                                                        '8.0' => '8 - Intermediate',
                                                        '7.0' => '7 - Very Strongly More Important',
                                                        '6.0' => '6 - Intermediate',
                                                        '5.0' => '5 - Strongly More Important',
                                                        '4.0' => '4 - Intermediate',
                                                        '3.0' => '3 - Moderately More Important',
                                                        '2.0' => '2 - Intermediate',
                                                        '1.0' => '1 - Equally Important',
                                                        '0.5' => '1/2 - Intermediate Inverse',
                                                        '0.333333' => '1/3 - Moderately Less Important',
                                                        '0.25' => '1/4 - Intermediate Inverse',
                                                        '0.2' => '1/5 - Strongly Less Important',
                                                        '0.166667' => '1/6 - Intermediate Inverse',
                                                        '0.142857' => '1/7 - Very Strongly Less Important',
                                                        '0.125' => '1/8 - Intermediate Inverse',
                                                        '0.111111' => '1/9 - Extremely Less Important'
                                                    ];
                                                @endphp
                                                @foreach($options as $val => $label)
                                                    <option value="{{ $val }}" {{ abs($currVal - (float)$val) < 0.01 ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @else
                                            <!-- Lower Triangle: AUTO CALCULATED RECIPROCAL (Read-only representation) -->
                                            @php
                                                $recipVal = $comparisons[$rowCriteria->id][$colCriteria->id] ?? 1.0;
                                            @endphp
                                            <span class="text-slate-400 font-mono text-xs">
                                                {{ number_format($recipVal, 3) }}
                                            </span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-between items-center">
                <span class="text-xs text-slate-400 font-medium flex items-center">
                    <i class="fa-solid fa-triangle-exclamation text-amber-500 mr-1.5 text-sm animate-bounce"></i>
                    Consistency Ratio (CR) must be less than 0.1 to be considered consistent.
                </span>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-md shadow-blue-200 hover:shadow-blue-300 transition">
                    Save comparisons & Compute Bobot
                </button>
            </div>
        </form>
    </div>

    <!-- Active computed weights vector -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden p-6 space-y-4">
        <h3 class="text-base font-bold text-slate-900">Current Eigenvector (Computed weights)</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach($criteria as $index => $c)
                @php
                    $weight = $ahpResult['weights'][$index] ?? 0.0;
                @endphp
                <div class="bg-slate-50 border border-slate-150 rounded-xl p-4 text-center space-y-1">
                    <span class="text-xs font-bold text-blue-600">{{ $c->code }}</span>
                    <h4 class="text-xs font-semibold text-slate-800 truncate">{{ $c->name }}</h4>
                    <p class="text-xl font-mono font-bold text-slate-900">{{ number_format($weight, 4) }}</p>
                    <span class="text-[10px] text-slate-400 uppercase tracking-wide font-medium">{{ $c->type }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
