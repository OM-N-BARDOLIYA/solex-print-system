@extends('layouts.app')

@section('title', 'Network Printers Management - Solex PrintGuard')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Network Printers Management</h1>
            <p class="text-xs text-slate-500 mt-1">Configure target printers, IP addresses, locations, and per-page billing rates (B&W / Color).</p>
        </div>
        <button onclick="document.getElementById('addPrinterModal').classList.remove('hidden')" 
                class="btn-brand px-4 py-2 text-xs font-bold shadow flex items-center gap-1.5">
            <i class="fa-solid fa-plus"></i>
            <span>Add New Printer</span>
        </button>
    </div>

    <!-- Printers Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($printers as $printer)
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm flex flex-col justify-between hover:border-brand transition">
            <div>
                <div class="flex items-start justify-between">
                    <div>
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200 uppercase">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            {{ $printer->status }}
                        </span>
                        <h3 class="font-bold text-sm text-slate-900 mt-2">{{ $printer->name }}</h3>
                        <p class="text-xs text-slate-400 truncate">{{ $printer->model ?? 'Network Laser Printer' }}</p>
                    </div>
                    <div class="w-9 h-9 rounded bg-slate-100 flex items-center justify-center text-slate-600">
                        <i class="fa-solid fa-print"></i>
                    </div>
                </div>

                <div class="mt-3 bg-slate-50 rounded p-2.5 border border-slate-100 space-y-1">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400">IP Address:</span>
                        <span class="font-mono font-bold text-brand">{{ $printer->ip_address }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400">Location:</span>
                        <span class="font-medium text-slate-700 truncate max-w-[120px]">{{ $printer->location ?? 'Headquarters' }}</span>
                    </div>
                </div>

                <!-- Per Page Rates -->
                <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
                    <div class="bg-slate-50 p-2 rounded border border-slate-100">
                        <span class="text-[10px] text-slate-400 uppercase block font-semibold">B&W Cost</span>
                        <span class="font-black text-slate-900 text-sm">{{ $currency }}{{ number_format($printer->cost_per_bw_page, 2) }}</span>
                    </div>
                    <div class="bg-slate-50 p-2 rounded border border-slate-100">
                        <span class="text-[10px] text-slate-400 uppercase block font-semibold">Color Cost</span>
                        <span class="font-black text-purple-700 text-sm">{{ $currency }}{{ number_format($printer->cost_per_color_page, 2) }}</span>
                    </div>
                </div>

                <!-- Stats -->
                <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Total Jobs: <strong>{{ number_format($printer->total_jobs ?? 0) }}</strong></span>
                    <span>Pages: <strong>{{ number_format($printer->total_pages_printed ?? 0) }}</strong></span>
                </div>
            </div>

            <!-- Edit Button -->
            <div class="mt-4 pt-3 border-t border-slate-100">
                <button type="button" onclick="openEditPrinterModal({{ $printer->toJson() }})" 
                        class="w-full py-1.5 text-xs font-semibold rounded border border-slate-300 text-slate-700 hover:bg-slate-50 flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-pen-to-square text-slate-400"></i>
                    <span>Edit Rates & Details</span>
                </button>
            </div>
        </div>
        @endforeach
    </div>

</div>

<!-- Add Printer Modal -->
<div id="addPrinterModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-2xl max-w-md w-full border border-slate-200 overflow-hidden">
        <div class="bg-[#0B192C] px-5 py-4 flex items-center justify-between text-white">
            <h3 class="font-bold text-sm">Add New Network Printer</h3>
            <button onclick="document.getElementById('addPrinterModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form action="{{ route('admin.printers.store') }}" method="POST" class="p-5 space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Printer Display Name</label>
                <input type="text" name="name" placeholder="e.g. Printer-4 (Operations)" required class="w-full px-3 py-2 border rounded focus:ring-1 focus:ring-brand">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Printer IP Address</label>
                <input type="text" name="ip_address" placeholder="e.g. 192.167.0.139" required class="w-full px-3 py-2 border rounded font-mono focus:ring-1 focus:ring-brand">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Printer Model</label>
                <input type="text" name="model" placeholder="e.g. HP LaserJet Enterprise M608" class="w-full px-3 py-2 border rounded focus:ring-1 focus:ring-brand">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Physical Location</label>
                <input type="text" name="location" placeholder="e.g. 3rd Floor Engineering Bay" class="w-full px-3 py-2 border rounded focus:ring-1 focus:ring-brand">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">B&W Cost / Page ({{ $currency }})</label>
                    <input type="number" step="0.01" name="cost_per_bw_page" value="0.50" required class="w-full px-3 py-2 border rounded focus:ring-1 focus:ring-brand">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Color Cost / Page ({{ $currency }})</label>
                    <input type="number" step="0.01" name="cost_per_color_page" value="2.50" required class="w-full px-3 py-2 border rounded focus:ring-1 focus:ring-brand">
                </div>
            </div>
            <div class="pt-3 border-t flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('addPrinterModal').classList.add('hidden')" class="btn-outline-custom px-4 py-2">Cancel</button>
                <button type="submit" class="btn-brand px-4 py-2 font-bold">Save Printer</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Printer Modal -->
<div id="editPrinterModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-2xl max-w-md w-full border border-slate-200 overflow-hidden">
        <div class="bg-[#0B192C] px-5 py-4 flex items-center justify-between text-white">
            <h3 class="font-bold text-sm">Edit Printer Configuration</h3>
            <button onclick="document.getElementById('editPrinterModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="editPrinterForm" method="POST" class="p-5 space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Printer Display Name</label>
                <input type="text" id="edit_name" name="name" required class="w-full px-3 py-2 border rounded">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Printer IP Address</label>
                <input type="text" id="edit_ip" name="ip_address" required class="w-full px-3 py-2 border rounded font-mono">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Location</label>
                <input type="text" id="edit_location" name="location" class="w-full px-3 py-2 border rounded">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">B&W Rate ({{ $currency }})</label>
                    <input type="number" step="0.01" id="edit_bw" name="cost_per_bw_page" required class="w-full px-3 py-2 border rounded">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Color Rate ({{ $currency }})</label>
                    <input type="number" step="0.01" id="edit_color" name="cost_per_color_page" required class="w-full px-3 py-2 border rounded">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Status</label>
                <select id="edit_status" name="status" class="w-full px-3 py-2 border rounded">
                    <option value="active">Active (Accepting Jobs)</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="offline">Offline</option>
                </select>
            </div>
            <div class="pt-3 border-t flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('editPrinterModal').classList.add('hidden')" class="btn-outline-custom px-4 py-2">Cancel</button>
                <button type="submit" class="btn-brand px-4 py-2 font-bold">Update Printer</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditPrinterModal(printer) {
        document.getElementById('editPrinterForm').action = "/admin/printers/" + printer.id;
        document.getElementById('edit_name').value = printer.name;
        document.getElementById('edit_ip').value = printer.ip_address;
        document.getElementById('edit_location').value = printer.location || '';
        document.getElementById('edit_bw').value = printer.cost_per_bw_page;
        document.getElementById('edit_color').value = printer.cost_per_color_page;
        document.getElementById('edit_status').value = printer.status;
        document.getElementById('editPrinterModal').classList.remove('hidden');
    }
</script>
@endsection
