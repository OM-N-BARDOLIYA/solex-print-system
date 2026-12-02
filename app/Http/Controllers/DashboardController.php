<?php

namespace App\Http\Controllers;

use App\Models\ClientMachine;
use App\Models\Department;
use App\Models\Printer;
use App\Models\PrintLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Main Executive Dashboard
     */
    public function index(Request $request)
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // 1. Metric Cards
        $pagesToday = PrintLog::whereDate('printed_at', $today)->sum('total_pages');
        $costToday = PrintLog::whereDate('printed_at', $today)->sum('total_cost');

        $pagesMonth = PrintLog::where('printed_at', '>=', $startOfMonth)->sum('total_pages');
        $costMonth = PrintLog::where('printed_at', '>=', $startOfMonth)->sum('total_cost');

        $totalJobs = PrintLog::count();
        $activePrintersCount = Printer::where('status', 'active')->count();
        $totalComputersCount = ClientMachine::count();

        // 2. Printers Fleet Overview
        $printers = Printer::withCount(['printLogs as total_jobs'])
            ->withSum('printLogs as total_pages_printed', 'total_pages')
            ->withSum('printLogs as total_revenue', 'total_cost')
            ->get();

        // 3. Filtered Print Logs Stream
        $query = PrintLog::with(['printer', 'clientMachine.department'])
            ->orderBy('printed_at', 'desc');

        if ($request->filled('printer_id')) {
            $query->where('printer_id', $request->input('printer_id'));
        }

        if ($request->filled('extension')) {
            $query->where('file_extension', strtolower($request->input('extension')));
        }

        if ($request->filled('search')) {
            $s = '%' . $request->input('search') . '%';
            $query->where(function ($q) use ($s) {
                $q->where('document_name', 'like', $s)
                  ->orWhere('computer_user', 'like', $s)
                  ->orWhere('computer_name', 'like', $s)
                  ->orWhere('client_ip', 'like', $s)
                  ->orWhere('printer_ip', 'like', $s);
            });
        }

        if ($request->filled('date_range')) {
            switch ($request->input('date_range')) {
                case 'today':
                    $query->whereDate('printed_at', Carbon::today());
                    break;
                case 'yesterday':
                    $query->whereDate('printed_at', Carbon::yesterday());
                    break;
                case 'week':
                    $query->where('printed_at', '>=', Carbon::now()->subDays(7));
                    break;
                case 'month':
                    $query->where('printed_at', '>=', Carbon::now()->startOfMonth());
                    break;
            }
        }

        $printLogs = $query->paginate(15)->withQueryString();

        // 4. Daily Cost Trend (Continuous Last 7 Days)
        $rawTrends = PrintLog::select(
                DB::raw('DATE(printed_at) as log_date'),
                DB::raw('SUM(total_pages) as pages_sum'),
                DB::raw('SUM(total_cost) as cost_sum')
            )
            ->where('printed_at', '>=', Carbon::today()->subDays(6))
            ->groupBy(DB::raw('DATE(printed_at)'))
            ->orderBy('log_date', 'asc')
            ->get()
            ->keyBy('log_date');

        $dailyTrends = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->format('Y-m-d');
            $row = $rawTrends->get($key);

            $dailyTrends->push([
                'log_date'  => $key,
                'label'     => $date->format('d M'),
                'pages_sum' => $row ? (int) $row->pages_sum : 0,
                'cost_sum'  => $row ? round((float) $row->cost_sum, 2) : 0,
            ]);
        }

        // 5. Top 5 High-Volume Users
        $topUsers = PrintLog::select('computer_user', 'computer_name', DB::raw('SUM(total_pages) as sum_pages'), DB::raw('SUM(total_cost) as sum_cost'))
            ->groupBy('computer_user', 'computer_name')
            ->orderBy('sum_pages', 'desc')
            ->limit(5)
            ->get();

        // 6. File Types Breakdown
        $fileTypes = PrintLog::select('file_extension', DB::raw('COUNT(*) as count'))
            ->groupBy('file_extension')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        $allPrinters = Printer::all();
        $currency = Setting::get('currency_symbol', '₹');

        return view('admin.dashboard', compact(
            'pagesToday', 'costToday', 'pagesMonth', 'costMonth',
            'totalJobs', 'activePrintersCount', 'totalComputersCount',
            'printers', 'printLogs', 'dailyTrends', 'topUsers', 'fileTypes',
            'allPrinters', 'currency'
        ));
    }

    /**
     * Printers Management Page
     */
    public function printers()
    {
        $printers = Printer::withCount(['printLogs as total_jobs'])
            ->withSum('printLogs as total_pages_printed', 'total_pages')
            ->withSum('printLogs as total_cost_generated', 'total_cost')
            ->get();
        $currency = Setting::get('currency_symbol', '₹');

        return view('admin.printers.index', compact('printers', 'currency'));
    }

    /**
     * Store new network printer
     */
    public function storePrinter(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'ip_address' => 'required|string|max:45|unique:printers,ip_address',
            'model' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:100',
            'cost_per_bw_page' => 'required|numeric|min:0',
            'cost_per_color_page' => 'required|numeric|min:0',
        ]);

        Printer::create([
            'name' => $request->input('name'),
            'ip_address' => $request->input('ip_address'),
            'model' => $request->input('model'),
            'location' => $request->input('location'),
            'cost_per_bw_page' => $request->input('cost_per_bw_page'),
            'cost_per_color_page' => $request->input('cost_per_color_page'),
            'status' => 'active',
            'last_seen_at' => Carbon::now(),
        ]);

        return redirect()->route('admin.printers')->with('success', 'Printer added successfully!');
    }

    /**
     * Update printer rates & info
     */
    public function updatePrinter(Request $request, $id)
    {
        $printer = Printer::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'ip_address' => 'required|string|max:45|unique:printers,ip_address,' . $id,
            'model' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:100',
            'cost_per_bw_page' => 'required|numeric|min:0',
            'cost_per_color_page' => 'required|numeric|min:0',
            'status' => 'required|in:active,maintenance,offline',
        ]);

        $printer->update($request->all());

        return redirect()->route('admin.printers')->with('success', 'Printer updated successfully!');
    }

    /**
     * Client Computers Fleet
     */
    public function computers()
    {
        $computers = ClientMachine::with('department')
            ->withCount(['printLogs as total_jobs'])
            ->withSum('printLogs as total_pages_printed', 'total_pages')
            ->withSum('printLogs as total_cost_generated', 'total_cost')
            ->orderBy('last_seen_at', 'desc')
            ->paginate(25);

        $departments = Department::all();
        $currency = Setting::get('currency_symbol', '₹');

        return view('admin.computers.index', compact('computers', 'departments', 'currency'));
    }

    /**
     * Cost & Usage Reports
     */
    public function reports(Request $request)
    {
        $currency = Setting::get('currency_symbol', '₹');

        // Department Breakdown
        $departmentCosts = Department::withCount('clientMachines')
            ->get()
            ->map(function ($dept) {
                $machineIds = $dept->clientMachines->pluck('id');
                $dept->total_pages = PrintLog::whereIn('client_machine_id', $machineIds)->sum('total_pages');
                $dept->total_cost = PrintLog::whereIn('client_machine_id', $machineIds)->sum('total_cost');
                $dept->budget_usage_percent = $dept->monthly_budget > 0 
                    ? min(100, round(($dept->total_cost / $dept->monthly_budget) * 100, 1)) 
                    : 0;
                return $dept;
            });

        return view('admin.reports.index', compact('departmentCosts', 'currency'));
    }

    /**
     * Export Print Logs to CSV (Supports Selected Records or Full Filtered Export)
     */
    public function exportCsv(Request $request)
    {
        $fileName = 'Solex_Print_Audit_' . date('Y_m_d_His') . '.csv';

        $query = PrintLog::query();

        // 1. If specific records are selected via checkboxes
        if ($request->filled('selected_ids')) {
            $ids = is_array($request->input('selected_ids'))
                ? $request->input('selected_ids')
                : explode(',', $request->input('selected_ids'));
            $ids = array_filter(array_map('intval', $ids));
            if (!empty($ids)) {
                $query->whereIn('id', $ids);
            }
        } else {
            // 2. Otherwise apply active filters
            if ($request->filled('printer_id')) {
                $query->where('printer_id', $request->input('printer_id'));
            }

            if ($request->filled('extension')) {
                $query->where('file_extension', strtolower($request->input('extension')));
            }

            if ($request->filled('search')) {
                $s = '%' . $request->input('search') . '%';
                $query->where(function ($q) use ($s) {
                    $q->where('document_name', 'like', $s)
                      ->orWhere('computer_user', 'like', $s)
                      ->orWhere('computer_name', 'like', $s)
                      ->orWhere('client_ip', 'like', $s)
                      ->orWhere('printer_ip', 'like', $s);
                });
            }

            if ($request->filled('date_range')) {
                switch ($request->input('date_range')) {
                    case 'today':
                        $query->whereDate('printed_at', Carbon::today());
                        break;
                    case 'yesterday':
                        $query->whereDate('printed_at', Carbon::yesterday());
                        break;
                    case 'week':
                        $query->where('printed_at', '>=', Carbon::now()->subDays(7));
                        break;
                    case 'month':
                        $query->where('printed_at', '>=', Carbon::now()->startOfMonth());
                        break;
                }
            }
        }

        $logs = $query->orderBy('printed_at', 'desc')->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = [
            'Log ID', 'Document Name', 'Extension', 'User', 'Computer Hostname',
            'Client IP', 'Printer Name', 'Printer IP', 'Pages', 'Copies', 'Total Pages',
            'Color Mode', 'Paper Size', 'Cost Per Page', 'Total Cost', 'Printed Date'
        ];

        $callback = function () use ($logs, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->document_name,
                    $log->file_extension,
                    $log->computer_user,
                    $log->computer_name,
                    $log->client_ip,
                    $log->printer_name,
                    $log->printer_ip,
                    $log->pages,
                    $log->copies,
                    $log->total_pages,
                    $log->color_mode,
                    $log->paper_size,
                    $log->cost_per_page,
                    $log->total_cost,
                    $log->printed_at->toDateTimeString(),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Simulate a test print job directly from web UI
     */
    public function simulate(Request $request)
    {
        $request->validate([
            'document_name' => 'required|string',
            'pages'         => 'required|integer|min:1',
            'printer_ip'    => 'required|string',
            'user'          => 'required|string',
            'computer_name' => 'required|string',
            'color_mode'    => 'required|in:MONO,COLOR',
        ]);

        $printer = Printer::where('ip_address', $request->input('printer_ip'))->first();
        if (!$printer) {
            $printer = Printer::first();
        }

        $pages = (int) $request->input('pages');
        $color = $request->input('color_mode');
        $rate = ($color === 'COLOR') ? (float) $printer->cost_per_color_page : (float) $printer->cost_per_bw_page;
        $totalCost = round($pages * $rate, 2);

        $ext = strtolower(pathinfo($request->input('document_name'), PATHINFO_EXTENSION)) ?: 'pdf';

        $machine = ClientMachine::firstOrCreate(
            ['computer_name' => $request->input('computer_name')],
            [
                'assigned_user' => $request->input('user'),
                'last_ip_address' => '192.167.0.' . rand(20, 220),
                'status' => 'online',
                'last_seen_at' => Carbon::now(),
            ]
        );

        PrintLog::create([
            'job_identifier'   => 'SIM_' . strtoupper(substr(md5(uniqid()), 0, 10)),
            'client_machine_id'=> $machine->id,
            'computer_user'    => $request->input('user'),
            'computer_name'    => $machine->computer_name,
            'client_ip'        => $machine->last_ip_address,
            'printer_id'       => $printer->id,
            'printer_name'     => $printer->name,
            'printer_ip'       => $printer->ip_address,
            'document_name'    => $request->input('document_name'),
            'file_extension'   => $ext,
            'pages'            => $pages,
            'copies'           => 1,
            'total_pages'      => $pages,
            'color_mode'       => $color,
            'paper_size'       => 'A4',
            'cost_per_page'    => $rate,
            'total_cost'       => $totalCost,
            'printed_at'       => Carbon::now(),
        ]);

        return redirect()->back()->with('success', "Simulated print of '{$request->input('document_name')}' ({$pages} pages) to {$printer->name} recorded successfully! Total Cost: ₹{$totalCost}");
    }
}
