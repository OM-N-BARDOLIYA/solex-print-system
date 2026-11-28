<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Printer;
use App\Models\Department;
use App\Models\ClientMachine;
use App\Models\PrintLog;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin Users
        User::updateOrCreate(
            ['email' => 'ombardoliya871@gmail.com'],
            [
                'name' => 'Om Bardoliya',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@solex.in'],
            [
                'name' => 'Solex Administrator',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Settings
        Setting::set('company_name', 'Solex Energy Ltd.');
        Setting::set('currency_symbol', '₹');
        Setting::set('agent_secret_key', 'solex_agent_secret_key_2026');
        Setting::set('default_bw_cost', '0.50');
        Setting::set('default_color_cost', '2.50');

        // 3. Departments
        $deptAccounts = Department::create([
            'name' => 'Accounts & Finance',
            'code' => 'ACC',
            'monthly_budget' => 6000.00,
            'contact_person' => 'Rahul Mehta',
            'email' => 'accounts@solex.in',
        ]);

        $deptEngineering = Department::create([
            'name' => 'Engineering & R&D',
            'code' => 'ENG',
            'monthly_budget' => 8500.00,
            'contact_person' => 'Sneha Patel',
            'email' => 'engineering@solex.in',
        ]);

        $deptHR = Department::create([
            'name' => 'Human Resources & Admin',
            'code' => 'HR',
            'monthly_budget' => 3500.00,
            'contact_person' => 'Amit Sharma',
            'email' => 'hr@solex.in',
        ]);

        $deptOperations = Department::create([
            'name' => 'Plant Operations & Logistics',
            'code' => 'OPS',
            'monthly_budget' => 7000.00,
            'contact_person' => 'Vikram Deshmukh',
            'email' => 'operations@solex.in',
        ]);

        // 4. Printers (Matching user exact requirement: 192.167.0.135, 192.167.0.136, 192.167.0.137)
        $printer1 = Printer::create([
            'name' => 'Printer-1 (Ground Floor - Reception)',
            'ip_address' => '192.167.0.135',
            'model' => 'HP LaserJet Enterprise M608dn',
            'location' => 'Ground Floor Admin Bay',
            'cost_per_bw_page' => 0.50,
            'cost_per_color_page' => 2.50,
            'status' => 'active',
            'last_seen_at' => Carbon::now(),
        ]);

        $printer2 = Printer::create([
            'name' => 'Printer-2 (1st Floor - Accounts & Finance)',
            'ip_address' => '192.167.0.136',
            'model' => 'Canon imageRUNNER ADVANCE C3530i',
            'location' => '1st Floor Finance Wing',
            'cost_per_bw_page' => 0.60,
            'cost_per_color_page' => 2.80,
            'status' => 'active',
            'last_seen_at' => Carbon::now(),
        ]);

        $printer3 = Printer::create([
            'name' => 'Printer-3 (2nd Floor - Engineering & R&D)',
            'ip_address' => '192.167.0.137',
            'model' => 'Epson WorkForce Pro WF-C879R',
            'location' => '2nd Floor Design Lab',
            'cost_per_bw_page' => 0.45,
            'cost_per_color_page' => 2.20,
            'status' => 'active',
            'last_seen_at' => Carbon::now(),
        ]);

        $printer4 = Printer::create([
            'name' => 'Printer-4 (Plant Operations Floor)',
            'ip_address' => '192.167.0.138',
            'model' => 'Brother HL-L6400DW Heavy Duty',
            'location' => 'Plant Production Bay 3',
            'cost_per_bw_page' => 0.40,
            'cost_per_color_page' => 2.00,
            'status' => 'active',
            'last_seen_at' => Carbon::now(),
        ]);

        $printers = [$printer1, $printer2, $printer3, $printer4];

        // 5. Sample Client Machines (representing 300-400 user fleet)
        $sampleComputers = [
            ['name' => 'SOLEX-ACC-PC01', 'user' => 'rahul.mehta', 'ip' => '192.167.0.41', 'dept' => $deptAccounts],
            ['name' => 'SOLEX-ACC-PC04', 'user' => 'priya.sharma', 'ip' => '192.167.0.44', 'dept' => $deptAccounts],
            ['name' => 'SOLEX-ENG-CAD02', 'user' => 'karan.verma', 'ip' => '192.167.0.72', 'dept' => $deptEngineering],
            ['name' => 'SOLEX-ENG-LAB01', 'user' => 'sneha.patel', 'ip' => '192.167.0.75', 'dept' => $deptEngineering],
            ['name' => 'SOLEX-HR-PC02', 'user' => 'neha.joshi', 'ip' => '192.167.0.112', 'dept' => $deptHR],
            ['name' => 'SOLEX-OPS-DISP01', 'user' => 'dinesh.babu', 'ip' => '192.167.0.160', 'dept' => $deptOperations],
            ['name' => 'SOLEX-OPS-STORE02', 'user' => 'suresh.kumar', 'ip' => '192.167.0.165', 'dept' => $deptOperations],
            ['name' => 'SOLEX-EXEC-LAP03', 'user' => 'om.bardoliya', 'ip' => '192.167.0.25', 'dept' => $deptAccounts],
        ];

        $machineModels = [];
        foreach ($sampleComputers as $c) {
            $machineModels[] = ClientMachine::create([
                'computer_name' => $c['name'],
                'assigned_user' => $c['user'],
                'last_ip_address' => $c['ip'],
                'department_id' => $c['dept']->id,
                'agent_version' => '1.0.4',
                'status' => 'online',
                'last_seen_at' => Carbon::now()->subMinutes(rand(1, 45)),
            ]);
        }

        // 6. Realistic Historical Print Logs
        $sampleDocs = [
            ['name' => 'Annual_Financial_Audit_2025_2026.pdf', 'ext' => 'pdf', 'pages' => 100, 'copies' => 1, 'color' => 'MONO'],
            ['name' => 'Q3_Tax_Audit_Report_Final.pdf', 'ext' => 'pdf', 'pages' => 45, 'copies' => 2, 'color' => 'MONO'],
            ['name' => 'Solar_Panel_Cell_Efficiency_Analysis.xlsx', 'ext' => 'xlsx', 'pages' => 8, 'copies' => 3, 'color' => 'COLOR'],
            ['name' => 'Employee_Offer_Letters_Batch_Nov.docx', 'ext' => 'docx', 'pages' => 18, 'copies' => 1, 'color' => 'MONO'],
            ['name' => 'Daily_Dispatch_Challans_Plot_2.pdf', 'ext' => 'pdf', 'pages' => 12, 'copies' => 4, 'color' => 'MONO'],
            ['name' => 'Factory_Safety_Compliance_Manual.pdf', 'ext' => 'pdf', 'pages' => 35, 'copies' => 1, 'color' => 'COLOR'],
            ['name' => 'Module_Mounting_Structure_CAD_Drawing.pdf', 'ext' => 'pdf', 'pages' => 4, 'copies' => 5, 'color' => 'COLOR'],
            ['name' => 'Vendor_Payment_Vouchers_Nov28.pdf', 'ext' => 'pdf', 'pages' => 22, 'copies' => 1, 'color' => 'MONO'],
            ['name' => 'Monthly_Attendance_Sheet_AllDepts.xlsx', 'ext' => 'xlsx', 'pages' => 15, 'copies' => 2, 'color' => 'MONO'],
            ['name' => 'Quality_Assurance_Inspection_Checklist.docx', 'ext' => 'docx', 'pages' => 6, 'copies' => 3, 'color' => 'MONO'],
        ];

        for ($i = 0; $i < 35; $i++) {
            $machine = $machineModels[array_rand($machineModels)];
            $printer = $printers[array_rand($printers)];
            $doc = $sampleDocs[array_rand($sampleDocs)];
            
            $pages = $doc['pages'];
            $copies = $doc['copies'];
            $totalPages = $pages * $copies;
            $rate = ($doc['color'] === 'COLOR') ? (float)$printer->cost_per_color_page : (float)$printer->cost_per_bw_page;
            $totalCost = round($totalPages * $rate, 2);

            $printedTime = Carbon::now()->subHours(rand(0, 72))->subMinutes(rand(0, 59));

            PrintLog::create([
                'job_identifier' => 'JOB_' . strtoupper(substr(md5(uniqid()), 0, 12)),
                'client_machine_id' => $machine->id,
                'computer_user' => $machine->assigned_user,
                'computer_name' => $machine->computer_name,
                'client_ip' => $machine->last_ip_address,
                'printer_id' => $printer->id,
                'printer_name' => $printer->name,
                'printer_ip' => $printer->ip_address,
                'document_name' => $doc['name'],
                'file_extension' => $doc['ext'],
                'pages' => $pages,
                'copies' => $copies,
                'total_pages' => $totalPages,
                'color_mode' => $doc['color'],
                'paper_size' => 'A4',
                'cost_per_page' => $rate,
                'total_cost' => $totalCost,
                'printed_at' => $printedTime,
                'created_at' => $printedTime,
                'updated_at' => $printedTime,
            ]);
        }
    }
}
