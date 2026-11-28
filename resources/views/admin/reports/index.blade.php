@extends('layouts.app')

@section('title', 'Cost Reports & Department Budgets - Solex PrintGuard')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Department Print Budgets & Cost Reports</h1>
            <p class="text-xs text-slate-500 mt-1">Audit printing expenditures against department monthly caps and identify high-cost cost centers.</p>
        </div>
        <a href="{{ route('admin.export.csv') }}" class="btn-brand px-4 py-2 text-xs font-bold shadow flex items-center gap-1.5">
            <i class="fa-solid fa-file-csv"></i>
            <span>Export Full CSV Audit Log</span>
        </a>
    </div>

    <!-- Department Budget Progress Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($departmentCosts as $dept)
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-[10px] font-bold font-mono text-slate-400 uppercase tracking-wider">{{ $dept->code }} DEPT</span>
                        <h3 class="font-bold text-sm text-slate-900 mt-0.5">{{ $dept->name }}</h3>
                    </div>
                    <span class="text-xs font-extrabold px-2 py-0.5 rounded {{ $dept->budget_usage_percent > 85 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                        {{ $dept->budget_usage_percent }}% Used
                    </span>
                </div>

                <!-- Progress Bar -->
                <div class="mt-4">
                    <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                        <span>Spent: <strong class="text-slate-800">{{ $currency }}{{ number_format($dept->total_cost, 2) }}</strong></span>
                        <span>Budget: {{ $currency }}{{ number_format($dept->monthly_budget, 2) }}</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                        <div class="h-2 rounded-full transition-all duration-500 {{ $dept->budget_usage_percent > 85 ? 'bg-rose-500' : 'bg-brand' }}"
                             style="width: {{ $dept->budget_usage_percent }}%;"></div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase block font-semibold">Total Pages</span>
                        <span class="font-extrabold text-slate-900">{{ number_format($dept->total_pages) }} pgs</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase block font-semibold">Workstations</span>
                        <span class="font-extrabold text-slate-900">{{ $dept->client_machines_count }} PCs</span>
                    </div>
                </div>
            </div>

            <div class="mt-3 pt-3 border-t border-slate-100 text-[11px] text-slate-400 flex items-center justify-between">
                <span>Head: {{ $dept->contact_person ?? 'Department Head' }}</span>
                <span class="font-mono text-slate-500">{{ $dept->email ?? '-' }}</span>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Summary Box -->
    <div class="bg-gradient-to-r from-slate-900 to-[#0B192C] text-white p-6 rounded-xl border border-slate-800 flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h3 class="font-bold text-base text-white">Need Detailed Custom Export for Finance?</h3>
            <p class="text-xs text-slate-300 mt-1">Export includes document names with extensions, page counts, username, computer name, client IP, and target printer IP for complete auditing.</p>
        </div>
        <a href="{{ route('admin.export.csv') }}" class="btn-brand px-5 py-2.5 text-xs font-bold rounded shadow-lg whitespace-nowrap">
            <i class="fa-solid fa-download mr-1.5"></i> Download CSV Spreadsheet
        </a>
    </div>

</div>
@endsection
