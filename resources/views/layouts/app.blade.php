<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Solex PrintGuard - Cost & Print Auditing System')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN for instant rendering -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'sans-serif'],
                    },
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
                            950: '#060E18',
                            900: '#0B192C',
                            800: '#1E3E62',
                            700: '#2E5077',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
        }
        .btn-brand {
            background-color: #F6821F !important;
            color: #ffffff !important;
            border-radius: 4px !important;
            transition: all 0.2s ease;
        }
        .btn-brand:hover {
            background-color: #ea580c !important;
        }
        .btn-outline-custom {
            border: 1px solid #CBD5E1;
            border-radius: 4px !important;
            color: #334155;
            background: #ffffff;
            transition: all 0.2s;
        }
        .btn-outline-custom:hover {
            background: #F1F5F9;
        }
        .custom-card {
            background: #ffffff;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }
        .badge-file-pdf { background-color: #FEE2E2; color: #991B1B; }
        .badge-file-xlsx { background-color: #DCFCE7; color: #166534; }
        .badge-file-docx { background-color: #DBEAFE; color: #1E40AF; }
        .badge-file-txt { background-color: #F1F5F9; color: #475569; }
        .badge-file-other { background-color: #FEF3C7; color: #92400E; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col text-slate-800">

    <!-- Top Navigation Bar (Solex Corporate Header) -->
    <header class="bg-[#0B192C] text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2.5">
                        <div class="w-9 h-9 rounded bg-[#F6821F] flex items-center justify-center text-white font-black text-xl shadow-sm">
                            S
                        </div>
                        <div>
                            <span class="text-xl font-bold tracking-tight text-white">SOLEX</span>
                            <span class="text-xs uppercase tracking-wider text-[#F6821F] font-semibold block -mt-1">PrintGuard</span>
                        </div>
                    </a>
                    
                    <span class="h-6 w-px bg-slate-700 mx-2 hidden sm:block"></span>
                    <span class="text-xs text-slate-300 font-medium hidden sm:inline-flex items-center gap-1.5 bg-slate-800/80 px-2.5 py-1 rounded">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Network Active (300+ PCs)
                    </span>
                </div>

                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="px-3 py-2 rounded text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#1E3E62] text-[#F6821F]' : 'text-slate-200 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-chart-pie mr-1.5"></i> Dashboard
                    </a>

                    <a href="{{ route('admin.printers') }}" 
                       class="px-3 py-2 rounded text-sm font-medium transition {{ request()->routeIs('admin.printers*') ? 'bg-[#1E3E62] text-[#F6821F]' : 'text-slate-200 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-print mr-1.5"></i> Printers
                    </a>

                    <a href="{{ route('admin.computers') }}" 
                       class="px-3 py-2 rounded text-sm font-medium transition {{ request()->routeIs('admin.computers*') ? 'bg-[#1E3E62] text-[#F6821F]' : 'text-slate-200 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-desktop mr-1.5"></i> Computers (Fleet)
                    </a>

                    <a href="{{ route('admin.reports') }}" 
                       class="px-3 py-2 rounded text-sm font-medium transition {{ request()->routeIs('admin.reports*') ? 'bg-[#1E3E62] text-[#F6821F]' : 'text-slate-200 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-file-invoice-dollar mr-1.5"></i> Reports & Budgets
                    </a>
                </nav>

                <!-- Right Side Actions -->
                <div class="flex items-center space-x-3">
                    <!-- Simulate Print Modal Trigger -->
                    <button type="button" onclick="openSimulateModal()" 
                            class="btn-brand px-3 py-1.5 text-xs font-semibold inline-flex items-center gap-1.5 shadow">
                        <i class="fa-solid fa-bolt"></i>
                        <span>Simulate Print</span>
                    </button>

                    <!-- Export CSV Quick -->
                    <a href="{{ route('admin.export.csv') }}" 
                       class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-medium text-slate-200 rounded" 
                       style="border-radius: 4px;"
                       title="Download full CSV audit trail">
                        <i class="fa-solid fa-download text-slate-400"></i>
                        <span>Export CSV</span>
                    </a>

                    <!-- User Profile / Initials -->
                    <div class="flex items-center pl-2 border-l border-slate-700">
                        <div class="w-8 h-8 rounded-full bg-slate-800 border border-slate-600 flex items-center justify-center text-xs font-bold text-slate-200">
                            OB
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="bg-emerald-50 border-b border-emerald-200 px-4 py-3">
            <div class="max-w-7xl mx-auto flex items-center justify-between text-emerald-800 text-sm">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    @endif

    <!-- Main Content Body -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-auto py-4 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div>
                © {{ date('Y') }} <span class="font-bold text-[#F6821F]">Solex Energy Ltd.</span> — Print Cost Tracking & Auditing System
            </div>
            <div class="flex items-center gap-4 text-slate-400">
                <span><i class="fa-solid fa-server mr-1"></i> Central Server (Port 8000)</span>
                <span><i class="fa-solid fa-shield-halved mr-1"></i> Client Agent v1.0.4</span>
            </div>
        </div>
    </footer>

    <!-- Universal Simulate Print Modal -->
    <div id="simulateModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-2xl max-w-lg w-full border border-slate-200 overflow-hidden transform transition-all">
            <div class="bg-[#0B192C] px-5 py-4 flex items-center justify-between text-white">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-bolt text-[#F6821F]"></i>
                    <h3 class="font-bold text-base">Simulate Print Job (Testing Tool)</h3>
                </div>
                <button type="button" onclick="closeSimulateModal()" class="text-slate-400 hover:text-white">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            
            <form action="{{ route('admin.simulate') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div class="text-xs text-slate-500 bg-amber-50 border border-amber-200 rounded p-2.5 flex items-start gap-2">
                    <i class="fa-solid fa-circle-info text-amber-600 mt-0.5"></i>
                    <span>This simulates a real employee print event sent by the Solex Client Agent directly into the database.</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Document File Name (with extension)</label>
                    <input type="text" name="document_name" value="example.pdf" required 
                           class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-[#F6821F]" />
                    <p class="text-[11px] text-slate-400 mt-0.5">Example: example.pdf, Q3_Accounts_Audit.xlsx, Blueprint.pdf</p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Page Count</label>
                        <input type="number" name="pages" value="100" min="1" required 
                               class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-[#F6821F]" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Color Mode</label>
                        <select name="color_mode" class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-[#F6821F]">
                            <option value="MONO">B&W (Mono)</option>
                            <option value="COLOR">Color</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Target Network Printer</label>
                    <select name="printer_ip" class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-[#F6821F]">
                        <option value="192.167.0.135">Printer-1 (192.167.0.135) - Ground Floor</option>
                        <option value="192.167.0.136">Printer-2 (192.167.0.136) - 1st Floor Accounts</option>
                        <option value="192.167.0.137">Printer-3 (192.167.0.137) - 2nd Floor Engineering</option>
                        <option value="192.167.0.138">Printer-4 (192.167.0.138) - Operations</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Computer Username</label>
                        <input type="text" name="user" value="user_a" required 
                               class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-[#F6821F]" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Computer Hostname</label>
                        <input type="text" name="computer_name" value="SOLEX-PC-USERA" required 
                               class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-[#F6821F]" />
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeSimulateModal()" class="btn-outline-custom px-4 py-2 text-xs font-medium">Cancel</button>
                    <button type="submit" class="btn-brand px-4 py-2 text-xs font-bold shadow">
                        <i class="fa-solid fa-paper-plane mr-1"></i> Send Print Event
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openSimulateModal() {
            document.getElementById('simulateModal').classList.remove('hidden');
        }
        function closeSimulateModal() {
            document.getElementById('simulateModal').classList.add('hidden');
        }
    </script>

    @stack('scripts')
</body>
</html>
