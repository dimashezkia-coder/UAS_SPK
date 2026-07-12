@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Database Management</span>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">Suppliers List</h1>
        </div>
        <a href="{{ route('suppliers.create') }}" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-bold text-white shadow-md shadow-blue-200 hover:shadow-blue-300 transition flex items-center">
            <i class="fa-solid fa-plus mr-2"></i>
            <span>Add Supplier</span>
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 text-[10px] font-bold tracking-wider uppercase">
                        <th class="py-3.5 px-6">ID</th>
                        <th class="py-3.5 px-6">Supplier Name</th>
                        <th class="py-3.5 px-6">Contact Person</th>
                        <th class="py-3.5 px-6">Phone</th>
                        <th class="py-3.5 px-6">Address</th>
                        <th class="py-3.5 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($suppliers as $supplier)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-mono text-slate-400">#{{ $supplier->id }}</td>
                            <td class="py-4 px-6 font-semibold text-slate-900">{{ $supplier->name }}</td>
                            <td class="py-4 px-6 text-slate-600">{{ $supplier->contact_person ?? '-' }}</td>
                            <td class="py-4 px-6 text-slate-600 font-mono">{{ $supplier->phone ?? '-' }}</td>
                            <td class="py-4 px-6 text-slate-500 max-w-xs truncate">{{ $supplier->address ?? '-' }}</td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('suppliers.edit', $supplier) }}" class="p-1.5 bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-600 rounded-lg transition" title="Edit">
                                        <i class="fa-solid fa-pen-to-square text-sm"></i>
                                    </a>
                                    <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this supplier? This will also remove their evaluations.');">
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
                            <td colspan="6" class="py-8 px-6 text-center text-slate-400">No suppliers found. Click "Add Supplier" to create one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
