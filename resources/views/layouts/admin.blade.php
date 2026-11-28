<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Solex PrintGuard - Print Audit & Cost Management System')</title>

    <!-- Tailwind CSS CDN + Chart.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            DEFAULT: '#F6821F',
                            50: '#fff7ed',
                            100: '#ffedd5',
                            500: '#F6821F',
                            600: '#ea580c',
                            700: '#c2410c',
                        },
                        navy: {
                            800: '#1E3E62',
                            900: '#0B192C',
                            950: '#060E18',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .btn-brand {
            background-color: #F6821F;
            color: #ffffff;
            transition: all 0.2s ease;
        }
        .btn-brand:hover {
            background-color: #ea580c;
        }
        .badge-pdf { background-color: #fee2e2; color: #b91c1c; border-color: #fca5a5; }
        .badge-xlsx { background-color: #dcfce7; color: #15803d; border-color: #86efac; }
        .badge-docx { background-color: #dbeafe; color: #1d4ed8; border-color: #93c5fd; }
        .badge-other { background-color: #f3f4f6; color: #4b5563; border-color: #e5e7eb; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Top Navigation Header -->
    <header class="bg-navy-900 border-b border-navy-800 sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand & Logo -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-brand flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-brand/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-xl font-extrabold text-white tracking-tight">SOLEX <span class="text-brand">PRINTGUARD</span></span>
                            <span class="block text-[10px] text-slate-400 uppercase tracking-widest font-semibold">Print Audit & Cost Management</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Tabs -->
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-md text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-navy-800 text-brand' : 'text-slate-300 hover:text-white hover:bg-navy-800/60' }} transition">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.printers') }}" class="px-3.5 py-2 rounded-md text-sm font-semibold {{ request()->routeIs('admin.printers') ? 'bg-navy-800 text-brand' : 'text-slate-300 hover:text-white hover:bg-navy-800/60' }} transition">
                        Printers Fleet
                    </a>
                    <a href="{{ route('admin.computers') }}" class="px-3.5 py-2 rounded-md text-sm font-semibold {{ request()->routeIs('admin.computers') ? 'bg-navy-800 text-brand' : 'text-slate-300 hover:text-white hover:bg-navy-800/60' }} transition">
                        Client PCs (300-400)
                    </a>
                    <a href="{{ route('admin.reports') }}" class="px-3.5 py-2 rounded-md text-sm font-semibold {{ request()->routeIs('admin.reports') ? 'bg-navy-800 text-brand' : 'text-slate-300 hover:text-white hover:bg-navy-800/60' }} transition">
                        Cost Reports
                    </a>
                </nav>

                <!-- Actions & Profile -->
                <div class="flex items-center space-x-3">
                    <button onclick="document.getElementById('simulateModal').classList.remove('hidden')" class="px-3 py-1.5 rounded-md text-xs font-semibold bg-brand/20 text-brand border border-brand/40 hover:bg-brand hover:text-white transition flex items-center space-x-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Simulate Print</span>
                    </button>

                    <div class="flex items-center space-x-2 pl-2 border-l border-navy-800">
                        <div class="w-8 h-8 rounded-full bg-navy-800 border border-brand/40 flex items-center justify-center text-xs font-bold text-white">
                            OB
                        </div>
                        <div class="hidden lg:block text-left text-xs">
                            <span class="block font-semibold text-white">Om Bardoliya</span>
                            <span class="block text-[10px] text-slate-400">Admin</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Notification Toasts -->
    @if(session('success'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-md shadow-sm flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span class="text-sm font-semibold text-emerald-800">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-sm font-bold">&times;</button>
        </div>
    </div>
    @endif

    <!-- Main Page Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-12 py-5 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; {{ date('Y') }} <strong>Solex Energy Ltd.</strong> — All Rights Reserved.</span>
            <div class="flex items-center space-x-4 text-slate-400">
                <span>Print Audit System v1.0.4</span>
                <span>•</span>
                <span>Laravel 13 + MySQL</span>
            </div>
        </div>
    </footer>

    <!-- Simulate Print Job Modal -->
    <div id="simulateModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full border border-slate-200 overflow-hidden">
            <div class="bg-navy-900 px-6 py-4 flex items-center justify-between text-white border-b border-navy-800">
                <div class="flex items-center space-x-2">
                    <div class="w-7 h-7 rounded bg-brand flex items-center justify-center text-white text-sm font-bold">
                        P
                    </div>
                    <h3 class="font-bold text-base">Simulate Live Print Job</h3>
                </div>
                <button onclick="document.getElementById('simulateModal').classList.add('hidden')" class="text-slate-400 hover:text-white text-xl font-bold">&times;</button>
            </div>
            <form action="{{ route('admin.simulate') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Document Name (with extension)</label>
                    <input type="text" name="document_name" value="example.pdf" required class="w-full text-sm px-3 py-2 rounded border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand">
                    <span class="text-[11px] text-slate-400">e.g. example.pdf, quarterly_report.docx, balance_sheet.xlsx</span>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Total Pages</label>
                        <input type="number" name="pages" value="100" min="1" required class="w-full text-sm px-3 py-2 rounded border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Color Mode</label>
                        <select name="color_mode" class="w-full text-sm px-3 py-2 rounded border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand">
                            <option value="MONO">B&W (Mono)</option>
                            <option value="COLOR">Full Color</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Target Network Printer</label>
                    <select name="printer_ip" class="w-full text-sm px-3 py-2 rounded border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand">
                        <option value="192.167.0.135">Printer-1 (192.167.0.135) - Ground Floor</option>
                        <option value="192.167.0.136">Printer-2 (192.167.0.136) - 1st Floor Accounts</option>
                        <option value="192.167.0.137">Printer-3 (192.167.0.137) - 2nd Floor Engineering</option>
                        <option value="192.167.0.138">Printer-4 (192.167.0.138) - Plant Operations</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Computer User</label>
                        <input type="text" name="user" value="rahul.sharma" required class="w-full text-sm px-3 py-2 rounded border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Computer Name (PC)</label>
                        <input type="text" name="computer_name" value="SOLEX-PC-045" required class="w-full text-sm px-3 py-2 rounded border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand">
                    </div>
                </div>
                <div class="pt-2 flex justify-end space-x-2">
                    <button type="button" onclick="document.getElementById('simulateModal').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold rounded border border-slate-300 text-slate-600 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold rounded btn-brand shadow">Record Print Job</button>
                </div>
            </form>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
