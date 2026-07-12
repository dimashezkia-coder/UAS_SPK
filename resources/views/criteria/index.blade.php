@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Database Management</span>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">Criteria List</h1>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('ahp.index') }}" class="bg-white border border-slate-200 px-4 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 transition flex items-center shadow-sm">
                <i class="fa-solid fa-scale-balanced mr-2 text-slate-400"></i>
                <span>Adjust AHP Bobot</span>
            </a>
            <a href="{{ route('criteria.create') }}" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-bold text-white shadow-md shadow-blue-200 hover:shadow-blue-300 transition flex items-center">
                <i class="fa-solid fa-plus mr-2"></i>
                <span>Add Criterion</span>
            </a>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 text-[10px] font-bold tracking-wider uppercase">
                        <th class="py-3.5 px-6">Code</th>
                        <th class="py-3.5 px-6">Criterion Name</th>
                        <th class="py-3.5 px-6">Type</th>
                        <th class="py-3.5 px-6">Weight (Calculated via AHP)</th>
                        <th class="py-3.5 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($criteria as $criterion)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-mono font-bold text-blue-600">{{ $criterion->code }}</td>
                            <td class="py-4 px-6 font-semibold text-slate-900">{{ $criterion->name }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-full {{ $criterion->type === 'benefit' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-rose-50 text-rose-600 border border-rose-100' }}">
                                    {{ $criterion->type }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-mono text-slate-600">{{ number_format($criterion->weight, 3) }}</td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('criteria.edit', $criterion) }}" class="p-1.5 bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-600 rounded-lg transition" title="Edit">
                                        <i class="fa-solid fa-pen-to-square text-sm"></i>
                                    </a>
                                    <form action="{{ route('criteria.destroy', $criterion) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this criterion? This will remove all evaluations and AHP comparisons for this criterion.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 rounded-lg transition" title="Delete">
                                            <i class="fa-solid fa-trash text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-6 text-center text-slate-400">No criteria found. Click "Add Criterion" to create one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
