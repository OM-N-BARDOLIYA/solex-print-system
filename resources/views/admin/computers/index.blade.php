@extends('layouts.app')

@section('title', 'Workstation Fleet - Solex PrintGuard')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Client Workstation Fleet (300+ PCs)</h1>
            <p class="text-xs text-slate-500 mt-1">Live tracking of client PCs running the background Solex PrintGuard agent across company subnets.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs bg-emerald-50 text-emerald-700 font-bold px-3 py-1.5 rounded border border-emerald-200 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>{{ $computers->total() }} Workstations Registered</span>
            </span>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
            <span class="text-xs font-bold text-slate-700 uppercase">Workstation Inventory & Consumption</span>
            <span class="text-xs text-slate-400">Agent auto-registers any PC that prints</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-100 text-slate-600 uppercase tracking-wider font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Computer Hostname</th>
                        <th class="py-3 px-4">Active User</th>
                        <th class="py-3 px-3">Current LAN IP</th>
                        <th class="py-3 px-4">Department</th>
                        <th class="py-3 px-3 text-center">Total Jobs</th>
                        <th class="py-3 px-3 text-center">Pages Printed</th>
                        <th class="py-3 px-3 text-right">Total Cost</th>
                        <th class="py-3 px-4 text-right">Last Print / Heartbeat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($computers as $pc)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 font-bold text-slate-900">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-desktop text-slate-400"></i>
                                <span>{{ $pc->computer_name }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 font-medium text-slate-800">
                            {{ $pc->assigned_user }}
                        </td>
                        <td class="py-3.5 px-3">
                            <span class="font-mono text-[11px] bg-slate-100 px-2 py-0.5 rounded border text-slate-700 font-semibold">
                                {{ $pc->last_ip_address }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                {{ $pc->department->name ?? 'Unassigned' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-center font-bold">
                            {{ number_format($pc->total_jobs ?? 0) }}
                        </td>
                        <td class="py-3.5 px-3 text-center font-extrabold text-slate-900">
                            {{ number_format($pc->total_pages_printed ?? 0) }} pgs
                        </td>
                        <td class="py-3.5 px-3 text-right font-black text-brand text-sm">
                            {{ $currency }}{{ number_format($pc->total_cost_generated ?? 0, 2) }}
                        </td>
                        <td class="py-3.5 px-4 text-right text-slate-500 whitespace-nowrap">
                            {{ $pc->last_seen_at ? $pc->last_seen_at->diffForHumans() : 'Never' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-8 text-slate-400">
                            No workstations recorded yet. Once users print, workstations will auto-populate.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200 bg-slate-50/50">
            {{ $computers->links() }}
        </div>
    </div>

</div>
@endsection
