@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Evaluation Engine</span>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">Supplier Performance Ratings</h1>
    </div>

    <!-- Rating Form card -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden p-6 space-y-6">
        <div>
            <h3 class="text-base font-bold text-slate-900">Input Evaluation Scores</h3>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                Provide ratings for each supplier across all active criteria. 
                <br>• For **Benefit** criteria (e.g. Kualitas), a higher score indicates better performance. 
                <br>• For **Cost** criteria (e.g. Harga), enter the actual numeric values or scores where lower represents less cost. Recommended scale: **1 to 100**.
            </p>
        </div>

        <form method="POST" action="{{ route('evaluations.store') }}">
            @csrf

            <div class="overflow-x-auto border border-slate-150 rounded-xl">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-250 text-slate-400 text-[10px] font-bold tracking-wider uppercase">
                            <th class="py-3 px-6 bg-slate-100/50">Supplier Name</th>
                            @foreach($criteria as $c)
                                <th class="py-3 px-6 text-center font-bold text-slate-700 min-w-[120px]">
                                    <div>{{ $c->code }}</div>
                                    <div class="text-[9px] font-normal text-slate-400 truncate max-w-[120px]">{{ $c->name }}</div>
                                    <div class="text-[9px] font-semibold text-slate-400 uppercase font-mono bg-slate-100 rounded px-1.5 py-0.5 inline-block mt-1">
                                        {{ $c->type }} (w={{ number_format($c->weight, 2) }})
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($suppliers as $supplier)
                            <tr class="hover:bg-slate-50/30">
                                <td class="py-4 px-6 font-bold text-slate-800 bg-slate-50/50">
                                    {{ $supplier->name }}
                                </td>
                                @foreach($criteria as $c)
                                    <td class="py-4 px-6 text-center">
                                        @php
                                            $score = $evaluations[$supplier->id][$c->id] ?? '';
                                        @endphp
                                        <input type="number" 
                                               name="scores[{{ $supplier->id }}][{{ $c->id }}]" 
                                               value="{{ $score }}" 
                                               step="0.01" 
                                               min="0"
                                               max="10000"
                                               placeholder="0"
                                               required
                                               class="w-24 text-center bg-slate-50 border border-slate-200 rounded-lg px-2 py-1.5 font-mono text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($criteria) + 1 }}" class="py-6 px-6 text-center text-slate-400">
                                    No suppliers found. Please add suppliers first before entering ratings.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end space-x-3">
                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-md shadow-blue-200 hover:shadow-blue-300 transition">
                    Save Evaluation Matrix
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
