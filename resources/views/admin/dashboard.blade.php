@extends('layouts.app')

@section('title', 'Admin Dashboard - Solex PrintGuard')

@section('content')
<div class="space-y-6">

    <!-- 4 High-Level Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Today's Pages -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pages Today</span>
                    <h3 class="text-2xl font-black text-slate-900 mt-1">{{ number_format($pagesToday) }}</h3>
                    <span class="text-[11px] text-slate-400">Total sheet volume today</span>
                </div>
                <div class="w-12 h-12 rounded-lg bg-orange-50 border border-orange-200 flex items-center justify-center text-brand">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center text-xs text-slate-500 justify-between">
                <span>Cost Today:</span>
                <span class="font-bold text-slate-900">{{ $currency }}{{ number_format($costToday, 2) }}</span>
            </div>
        </div>

        <!-- Card 2: Cost This Month -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Cost (MTD)</span>
                    <h3 class="text-2xl font-black text-emerald-600 mt-1">{{ $currency }}{{ number_format($costMonth, 2) }}</h3>
                    <span class="text-[11px] text-slate-400">B&W & Color print billing</span>
                </div>
                <div class="w-12 h-12 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center text-xs text-slate-500 justify-between">
                <span>Pages (MTD):</span>
                <span class="font-bold text-slate-900">{{ number_format($pagesMonth) }}</span>
            </div>
        </div>

        <!-- Card 3: Monitored Workstations -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Client Workstations</span>
                    <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $totalComputersCount }} <span class="text-sm font-normal text-slate-400">/ 350+</span></h3>
                    <span class="text-[11px] text-slate-400">Active agent-connected PCs</span>
                </div>
                <div class="w-12 h-12 rounded-lg bg-blue-50 border border-blue-200 flex items-center justify-center text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center text-xs text-slate-500 justify-between">
                <span>Agent Status:</span>
                <span class="font-bold text-emerald-600 flex items-center space-x-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>Monitoring</span>
                </span>
            </div>
        </div>

        <!-- Card 4: Network Printers Fleet -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Active Printers</span>
                    <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $activePrintersCount }} <span class="text-sm font-normal text-slate-400">/ {{ $printers->count() }}</span></h3>
                    <span class="text-[11px] text-slate-400">Network print devices</span>
                </div>
                <div class="w-12 h-12 rounded-lg bg-indigo-50 border border-indigo-200 flex items-center justify-center text-indigo-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center text-xs text-slate-500 justify-between">
                <span>Total Jobs Logged:</span>
                <span class="font-bold text-slate-900">{{ number_format($totalJobs) }}</span>
            </div>
        </div>
    </div>

    <!-- 4 Network Printers Status Cards (Matching User's 3-4 Printers Requirement) -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-600">Monitored Network Printers</h2>
            <a href="{{ route('admin.printers') }}" class="text-xs font-bold text-brand hover:underline">Manage Rates & IPs &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($printers as $p)
            <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm hover:border-brand/40 transition">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center space-x-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-xs font-bold text-slate-800">{{ $p->name }}</span>
                        </div>
                        <span class="inline-block px-2 py-0.5 mt-1 rounded bg-slate-100 text-[11px] font-mono font-semibold text-slate-700 border border-slate-200">
                            {{ $p->ip_address }}
                        </span>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $p->status === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700' }}">
                        {{ $p->status }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-400 mt-2 truncate">{{ $p->location ?? 'General Facility' }}</p>

                <div class="mt-3 pt-3 border-t border-slate-100 grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase block">B&W Rate</span>
                        <span class="font-bold text-slate-800">{{ $currency }}{{ number_format($p->cost_per_bw_page, 2) }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase block">Color Rate</span>
                        <span class="font-bold text-slate-800">{{ $currency }}{{ number_format($p->cost_per_color_page, 2) }}</span>
                    </div>
                </div>

                <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                    <span>Total Pages: <strong class="text-slate-800">{{ number_format($p->total_pages_printed ?? 0) }}</strong></span>
                    <span>Cost: <strong class="text-slate-800">{{ $currency }}{{ number_format($p->total_revenue ?? 0, 2) }}</strong></span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Charts & Analytics Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Daily Trend Bar Chart (2 cols) -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-sm text-slate-800">Daily Printing Cost & Volume (Past 7 Days)</h3>
                    <p class="text-[11px] text-slate-400">Total cost ({{ $currency }}) and page count breakdown</p>
                </div>
                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600">Last 7 Days</span>
            </div>
            <div class="h-72">
                <canvas id="costTrendChart"></canvas>
            </div>
        </div>

        <!-- Top Users & File Types Leaderboard (1 col) -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="font-bold text-sm text-slate-800 mb-1">Top Printing Users (Page Volume)</h3>
                <p class="text-[11px] text-slate-400 mb-3">Highest print consumers this month</p>
                <div class="space-y-2.5">
                    @foreach($topUsers as $user)
                    <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-100">
                        <div class="flex items-center space-x-2">
                            <div class="w-7 h-7 rounded bg-brand/10 text-brand flex items-center justify-center text-xs font-bold">
                                {{ strtoupper(substr($user->computer_user, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-800">{{ $user->computer_user }}</h4>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $user->computer_name }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-bold text-slate-900 block">{{ number_format($user->sum_pages) }} pgs</span>
                            <span class="text-[10px] text-emerald-600 font-semibold">{{ $currency }}{{ number_format($user->sum_cost, 2) }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100">
                <span class="text-xs font-bold text-slate-700 block mb-2">Most Printed Document Formats</span>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($fileTypes as $f)
                    <span class="px-2.5 py-1 rounded text-xs font-bold uppercase border 
                        {{ $f->file_extension === 'pdf' ? 'badge-pdf' : ($f->file_extension === 'xlsx' ? 'badge-xlsx' : ($f->file_extension === 'docx' ? 'badge-docx' : 'badge-other')) }}">
                        .{{ $f->file_extension }} ({{ $f->count }})
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Main Live Print Log Stream Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Filter Header -->
        <div class="p-5 border-b border-slate-200 bg-slate-50/50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="font-bold text-base text-slate-900">Live Print Audit Trail</h3>
                    <p class="text-xs text-slate-500">Every print job captured with file name, page count, user, workstation IP, and printer IP.</p>
                </div>

                <!-- Export Actions -->
                <div class="flex items-center space-x-2">
                    <!-- Export Selected Button (Appears when 1+ checkboxes are checked) -->
                    <button type="button" id="btnExportSelected" onclick="exportSelected()" 
                            class="hidden px-3.5 py-2 text-xs font-bold text-white shadow-sm items-center gap-1.5 transition"
                            style="background-color: #F6821F; border-radius: 4px;">
                        <i class="fa-solid fa-file-csv"></i>
                        <span>Download Selected (<span id="selectedCountBadge">0</span>)</span>
                    </button>

                    <!-- Export All Filtered Button -->
                    <a href="{{ route('admin.export.csv', request()->query()) }}" 
                       class="px-3.5 py-2 rounded text-xs font-bold bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 shadow-sm flex items-center gap-1.5 transition"
                       style="border-radius: 4px;"
                       title="Download full CSV report of filtered records">
                        <i class="fa-solid fa-download text-slate-500"></i>
                        <span>Export CSV (All)</span>
                    </a>
                </div>
            </div>

            <!-- Search and Filter Form -->
            <form action="{{ route('admin.dashboard') }}" method="GET" class="mt-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Search Anything</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Document, user, IP..." class="w-full text-xs px-3 py-2 rounded border border-slate-300 focus:outline-none focus:ring-1 focus:ring-brand">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Filter by Printer</label>
                    <select name="printer_id" class="w-full text-xs px-3 py-2 rounded border border-slate-300 focus:outline-none focus:ring-1 focus:ring-brand">
                        <option value="">All Printers</option>
                        @foreach($allPrinters as $pr)
                        <option value="{{ $pr->id }}" {{ request('printer_id') == $pr->id ? 'selected' : '' }}>
                            {{ $pr->name }} ({{ $pr->ip_address }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">File Type</label>
                    <select name="extension" class="w-full text-xs px-3 py-2 rounded border border-slate-300 focus:outline-none focus:ring-1 focus:ring-brand">
                        <option value="">All Formats</option>
                        <option value="pdf" {{ request('extension') == 'pdf' ? 'selected' : '' }}>PDF Document (.pdf)</option>
                        <option value="xlsx" {{ request('extension') == 'xlsx' ? 'selected' : '' }}>Excel Sheet (.xlsx)</option>
                        <option value="docx" {{ request('extension') == 'docx' ? 'selected' : '' }}>Word Document (.docx)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Date Range</label>
                    <select name="date_range" class="w-full text-xs px-3 py-2 rounded border border-slate-300 focus:outline-none focus:ring-1 focus:ring-brand">
                        <option value="">All Time</option>
                        <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>Today</option>
                        <option value="yesterday" {{ request('date_range') == 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                        <option value="week" {{ request('date_range') == 'week' ? 'selected' : '' }}>Past 7 Days</option>
                        <option value="month" {{ request('date_range') == 'month' ? 'selected' : '' }}>This Month</option>
                    </select>
                </div>

                <div class="flex items-end space-x-2">
                    <button type="submit" class="flex-1 py-2 px-3 text-xs font-bold rounded btn-brand shadow">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'printer_id', 'extension', 'date_range']))
                    <a href="{{ route('admin.dashboard') }}" class="py-2 px-3 text-xs font-semibold rounded border border-slate-300 text-slate-600 hover:bg-slate-100">
                        Reset
                    </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-100 text-slate-600 uppercase tracking-wider font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-3 text-center w-10">
                            <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)" 
                                   class="w-4 h-4 rounded border-slate-300 text-[#F6821F] focus:ring-[#F6821F] cursor-pointer" 
                                   title="Select All">
                        </th>
                        <th class="py-3 px-4">Document / File</th>
                        <th class="py-3 px-3 text-center">Pages</th>
                        <th class="py-3 px-4">Computer User</th>
                        <th class="py-3 px-3">Client PC & IP</th>
                        <th class="py-3 px-4">Target Printer & IP</th>
                        <th class="py-3 px-3 text-center">Color</th>
                        <th class="py-3 px-3 text-right">Cost</th>
                        <th class="py-3 px-4 text-right">Printed At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($printLogs as $log)
                    <tr class="hover:bg-slate-50/80 transition" id="row-{{ $log->id }}">
                        <!-- Checkbox -->
                        <td class="py-3.5 px-3 text-center">
                            <input type="checkbox" class="log-checkbox w-4 h-4 rounded border-slate-300 text-[#F6821F] focus:ring-[#F6821F] cursor-pointer" 
                                   value="{{ $log->id }}" onchange="updateSelectedCount()">
                        </td>
                        <!-- Document Name & Ext Badge -->
                        <td class="py-3.5 px-4 font-medium">
                            <div class="flex items-center space-x-2.5">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border 
                                    {{ $log->file_extension === 'pdf' ? 'badge-pdf' : ($log->file_extension === 'xlsx' ? 'badge-xlsx' : ($log->file_extension === 'docx' ? 'badge-docx' : 'badge-other')) }}">
                                    {{ $log->file_extension ?? 'FILE' }}
                                </span>
                                <div>
                                    <span class="font-bold text-slate-900 block truncate max-w-xs" title="{{ $log->document_name }}">
                                        {{ $log->document_name }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-mono">Job ID: {{ $log->job_identifier ?? ('#' . $log->id) }}</span>
                                </div>
                            </div>
                        </td>

                        <!-- Pages & Copies -->
                        <td class="py-3.5 px-3 text-center">
                            <span class="inline-block px-2.5 py-1 rounded-full bg-slate-100 text-slate-800 font-extrabold text-xs">
                                {{ $log->total_pages }} pgs
                            </span>
                            @if($log->copies > 1)
                            <span class="block text-[10px] text-slate-400">({{ $log->pages }} &times; {{ $log->copies }} copies)</span>
                            @endif
                        </td>

                        <!-- User -->
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-slate-900 block">{{ $log->computer_user }}</span>
                            <span class="text-[10px] text-slate-400">{{ $log->clientMachine->department->name ?? 'General Staff' }}</span>
                        </td>

                        <!-- Client Machine & IP -->
                        <td class="py-3.5 px-3">
                            <span class="font-semibold text-slate-800 block">{{ $log->computer_name }}</span>
                            <span class="text-[11px] font-mono text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200">
                                {{ $log->client_ip }}
                            </span>
                        </td>

                        <!-- Printer Name & IP -->
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-slate-900 block truncate max-w-[200px]" title="{{ $log->printer_name }}">
                                {{ $log->printer_name }}
                            </span>
                            <span class="text-[11px] font-mono text-brand font-bold bg-brand/10 px-1.5 py-0.5 rounded border border-brand/20">
                                {{ $log->printer_ip }}
                            </span>
                        </td>

                        <!-- Color Mode -->
                        <td class="py-3.5 px-3 text-center">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $log->color_mode === 'COLOR' ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-slate-100 text-slate-600' }}">
                                {{ $log->color_mode }}
                            </span>
                        </td>

                        <!-- Cost -->
                        <td class="py-3.5 px-3 text-right">
                            <span class="font-extrabold text-slate-900 text-sm block">{{ $currency }}{{ number_format($log->total_cost, 2) }}</span>
                            <span class="text-[10px] text-slate-400">@ {{ $currency }}{{ number_format($log->cost_per_page, 2) }}/p</span>
                        </td>

                        <!-- Date -->
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <span class="font-medium text-slate-800 block">{{ $log->printed_at->format('d M Y, h:i A') }}</span>
                            <span class="text-[10px] text-slate-400">{{ $log->printed_at->diffForHumans() }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-10 text-slate-400">
                            No print records match your filters.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4 border-t border-slate-200 bg-slate-50/50">
            {{ $printLogs->links() }}
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function toggleSelectAll(master) {
        const checkboxes = document.querySelectorAll('.log-checkbox');
        checkboxes.forEach(cb => {
            cb.checked = master.checked;
            highlightRow(cb);
        });
        updateSelectedCount();
    }

    function updateSelectedCount() {
        const selected = document.querySelectorAll('.log-checkbox:checked');
        const count = selected.length;
        const btn = document.getElementById('btnExportSelected');
        const badge = document.getElementById('selectedCountBadge');
        const master = document.getElementById('selectAllCheckbox');
        const allCheckboxes = document.querySelectorAll('.log-checkbox');

        if (badge) badge.textContent = count;
        if (btn) {
            if (count > 0) {
                btn.classList.remove('hidden');
                btn.classList.add('inline-flex');
            } else {
                btn.classList.add('hidden');
                btn.classList.remove('inline-flex');
            }
        }

        if (master && allCheckboxes.length > 0) {
            master.checked = (selected.length === allCheckboxes.length);
        }

        allCheckboxes.forEach(cb => highlightRow(cb));
    }

    function highlightRow(checkbox) {
        const tr = checkbox.closest('tr');
        if (tr) {
            if (checkbox.checked) {
                tr.classList.add('bg-orange-50/70');
            } else {
                tr.classList.remove('bg-orange-50/70');
            }
        }
    }

    function exportSelected() {
        const selected = Array.from(document.querySelectorAll('.log-checkbox:checked')).map(cb => cb.value);
        if (selected.length === 0) {
            alert('Please select at least one record to download.');
            return;
        }

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ route('admin.export.csv') }}";

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = "{{ csrf_token() }}";
        form.appendChild(csrf);

        selected.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selected_ids[]';
            input.value = id;
            form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
        form.remove();
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('costTrendChart').getContext('2d');
        
        const trendData = @json($dailyTrends);
        const labels = trendData.map(d => d.label || d.log_date);
        const costs = trendData.map(d => parseFloat(d.cost_sum) || 0);
        const pages = trendData.map(d => parseInt(d.pages_sum) || 0);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Total Pages Printed',
                        data: pages,
                        type: 'line',
                        order: 1,
                        borderColor: '#0B192C',
                        backgroundColor: '#0B192C',
                        borderWidth: 2.5,
                        tension: 0.35,
                        pointRadius: 4.5,
                        pointHoverRadius: 6.5,
                        pointBackgroundColor: '#0B192C',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        fill: false,
                        yAxisID: 'y1',
                    },
                    {
                        label: 'Printing Cost ({{ $currency }})',
                        data: costs,
                        order: 2,
                        backgroundColor: 'rgba(246, 130, 31, 0.85)',
                        hoverBackgroundColor: '#F6821F',
                        borderRadius: 6,
                        maxBarThickness: 38,
                        yAxisID: 'y',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 16,
                            font: { size: 11, family: 'Plus Jakarta Sans', weight: 'bold' }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0B192C',
                        titleFont: { size: 12, family: 'Plus Jakarta Sans', weight: 'bold' },
                        bodyFont: { size: 11, family: 'Plus Jakarta Sans' },
                        padding: 10,
                        cornerRadius: 6,
                        callbacks: {
                            label: function(context) {
                                if (context.dataset.yAxisID === 'y') {
                                    return ` Printing Cost: {{ $currency }}${Number(context.parsed.y).toFixed(2)}`;
                                }
                                return ` Pages Printed: ${Number(context.parsed.y).toLocaleString()} pgs`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 11, family: 'Plus Jakarta Sans', weight: '600' },
                            color: '#64748B'
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        beginAtZero: true,
                        grace: '15%',
                        grid: { color: '#F1F5F9' },
                        ticks: {
                            font: { size: 11, family: 'Plus Jakarta Sans' },
                            color: '#64748B',
                            callback: function(value) {
                                return '{{ $currency }}' + value;
                            }
                        },
                        title: {
                            display: true,
                            text: 'Cost ({{ $currency }})',
                            color: '#F6821F',
                            font: { size: 11, family: 'Plus Jakarta Sans', weight: 'bold' }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        grace: '15%',
                        grid: { drawOnChartArea: false },
                        ticks: {
                            precision: 0,
                            font: { size: 11, family: 'Plus Jakarta Sans' },
                            color: '#64748B'
                        },
                        title: {
                            display: true,
                            text: 'Pages',
                            color: '#0B192C',
                            font: { size: 11, family: 'Plus Jakarta Sans', weight: 'bold' }
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
