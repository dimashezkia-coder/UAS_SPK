@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('criteria.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 flex items-center mb-2 transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Back to List
        </a>
        <h1 class="text-2xl font-bold text-slate-900">Edit Criterion</h1>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
        <form method="POST" action="{{ route('criteria.update', $criterion) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-1">
                    <label for="code" class="block text-sm font-semibold text-slate-700 mb-1.5">Code</label>
                    <input id="code" type="text" name="code" value="{{ $criterion->code }}" disabled 
                           class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-2.5 text-sm cursor-not-allowed text-slate-500">
                    <span class="text-[10px] text-slate-400 mt-1 block">Code cannot be modified.</span>
                </div>
                <div class="sm:col-span-2">
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Criterion Name *</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $criterion->name) }}" required placeholder="Fasilitas Layanan" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                    @error('name')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label for="type" class="block text-sm font-semibold text-slate-700 mb-1.5">Criterion Type *</label>
                <select id="type" name="type" required 
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                    <option value="benefit" {{ $criterion->type === 'benefit' ? 'selected' : '' }}>Benefit (Higher score is better)</option>
                    <option value="cost" {{ $criterion->type === 'cost' ? 'selected' : '' }}>Cost (Lower score is better)</option>
                </select>
                @error('type')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end space-x-3">
                <a href="{{ route('criteria.index') }}" class="px-5 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-md shadow-blue-200 hover:shadow-blue-300 transition">
                    Update Criterion
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
