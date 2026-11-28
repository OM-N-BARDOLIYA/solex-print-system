<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClientMachine;
use App\Models\Printer;
use App\Models\PrintLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PrintAgentController extends Controller
{
    /**
     * Ingest print job details sent by the Solex client agent on user PCs.
     */
    public function logPrint(Request $request)
    {
        // 1. Authenticate Agent Request
        $configuredSecret = Setting::get('agent_secret_key', 'solex_agent_secret_key_2026');
        $providedSecret = $request->header('X-Agent-Secret', $request->input('secret_key'));

        if ($configuredSecret && $providedSecret !== $configuredSecret) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized: Invalid agent secret key.',
            ], 401);
        }

        // 2. Validate Ingestion Payload
        $validator = Validator::make($request->all(), [
            'computer_user' => 'required|string|max:100',
            'computer_name' => 'required|string|max:100',
            'client_ip'     => 'required|string|max:45',
            'printer_ip'    => 'required|string|max:45',
            'printer_name'  => 'nullable|string|max:100',
            'document_name' => 'required|string|max:255',
            'file_extension'=> 'nullable|string|max:30',
            'pages'         => 'required|integer|min:1',
            'copies'        => 'nullable|integer|min:1',
            'total_pages'   => 'nullable|integer|min:1',
            'color_mode'    => 'nullable|string|in:MONO,COLOR,mono,color',
            'paper_size'    => 'nullable|string|max:20',
            'job_identifier'=> 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'validation_error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $jobId = $request->input('job_identifier') ?? ('JOB_' . strtoupper(substr(md5(uniqid()), 0, 12)));

        // 3. Deduplication Check (Avoid double-billing if spooler retries event)
        if ($request->filled('job_identifier')) {
            $existingJob = PrintLog::where('job_identifier', $request->input('job_identifier'))
                ->where('created_at', '>=', Carbon::now()->subMinutes(10))
                ->first();

            if ($existingJob) {
                return response()->json([
                    'status' => 'duplicate',
                    'message' => 'Job already recorded recently.',
                    'log_id' => $existingJob->id,
                    'total_cost' => $existingJob->total_cost,
                ], 200);
            }
        }

        // 4. Resolve / Register Client Computer
        $clientMachine = ClientMachine::firstOrCreate(
            ['computer_name' => $request->input('computer_name')],
            [
                'assigned_user' => $request->input('computer_user'),
                'last_ip_address' => $request->input('client_ip'),
                'status' => 'online',
                'last_seen_at' => Carbon::now(),
                'agent_version' => $request->header('X-Agent-Version', '1.0.0'),
            ]
        );

        $clientMachine->update([
            'last_ip_address' => $request->input('client_ip'),
            'assigned_user'   => $request->input('computer_user'),
            'last_seen_at'    => Carbon::now(),
            'status'          => 'online',
        ]);

        // 5. Resolve / Register Target Network Printer
        $printer = Printer::where('ip_address', $request->input('printer_ip'))->first();
        if (!$printer) {
            // Auto-detect and register new network printer if not previously registered
            $printer = Printer::create([
                'name' => $request->input('printer_name') ?? ('Network Printer (' . $request->input('printer_ip') . ')'),
                'ip_address' => $request->input('printer_ip'),
                'model' => 'Standard Network Printer',
                'location' => 'Auto-detected via Agent',
                'cost_per_bw_page' => (float) Setting::get('default_bw_cost', 0.50),
                'cost_per_color_page' => (float) Setting::get('default_color_cost', 2.50),
                'status' => 'active',
                'last_seen_at' => Carbon::now(),
            ]);
        } else {
            $printer->update(['last_seen_at' => Carbon::now(), 'status' => 'active']);
        }

        // 6. Compute Pages and Cost
        $pages = (int) $request->input('pages', 1);
        $copies = (int) $request->input('copies', 1);
        $totalPages = $request->filled('total_pages') ? (int) $request->input('total_pages') : ($pages * $copies);
        $colorMode = strtoupper($request->input('color_mode', 'MONO'));
        
        $rate = ($colorMode === 'COLOR') 
            ? (float) $printer->cost_per_color_page 
            : (float) $printer->cost_per_bw_page;

        $totalCost = round($totalPages * $rate, 2);

        // 7. Extract File Extension
        $docName = $request->input('document_name');
        $ext = $request->input('file_extension');
        if (!$ext && str_contains($docName, '.')) {
            $ext = strtolower(pathinfo($docName, PATHINFO_EXTENSION));
        }

        // 8. Create Print Log Entry
        $printLog = PrintLog::create([
            'job_identifier'   => $jobId,
            'client_machine_id'=> $clientMachine->id,
            'computer_user'    => $request->input('computer_user'),
            'computer_name'    => $request->input('computer_name'),
            'client_ip'        => $request->input('client_ip'),
            'printer_id'       => $printer->id,
            'printer_name'     => $printer->name,
            'printer_ip'       => $printer->ip_address,
            'document_name'    => $docName,
            'file_extension'   => $ext ?: 'doc',
            'pages'            => $pages,
            'copies'           => $copies,
            'total_pages'      => $totalPages,
            'color_mode'       => $colorMode,
            'paper_size'       => $request->input('paper_size', 'A4'),
            'cost_per_page'    => $rate,
            'total_cost'       => $totalCost,
            'printed_at'       => Carbon::now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Print job logged successfully.',
            'data' => [
                'log_id'         => $printLog->id,
                'job_identifier' => $printLog->job_identifier,
                'document'       => $printLog->document_name,
                'user'           => $printLog->computer_user,
                'machine'        => $printLog->computer_name,
                'printer'        => $printLog->printer_name,
                'total_pages'    => $printLog->total_pages,
                'rate_per_page'  => $printLog->cost_per_page,
                'total_cost'     => $printLog->total_cost,
                'printed_at'     => $printLog->printed_at->toDateTimeString(),
            ]
        ], 201);
    }

    /**
     * Agent Heartbeat ping from client computers.
     */
    public function heartbeat(Request $request)
    {
        $configuredSecret = Setting::get('agent_secret_key', 'solex_agent_secret_key_2026');
        $providedSecret = $request->header('X-Agent-Secret', $request->input('secret_key'));

        if ($configuredSecret && $providedSecret !== $configuredSecret) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $machineName = $request->input('computer_name');
        if (!$machineName) {
            return response()->json(['status' => 'error', 'message' => 'computer_name required'], 422);
        }

        $machine = ClientMachine::updateOrCreate(
            ['computer_name' => $machineName],
            [
                'assigned_user'   => $request->input('computer_user'),
                'last_ip_address' => $request->input('client_ip', $request->ip()),
                'agent_version'   => $request->input('agent_version', '1.0.0'),
                'status'          => 'online',
                'last_seen_at'    => Carbon::now(),
            ]
        );

        return response()->json([
            'status' => 'ok',
            'server_time' => Carbon::now()->toIso8601String(),
            'client_machine_id' => $machine->id,
        ]);
    }

    /**
     * Return list of known network printers and costs.
     */
    public function getPrinters()
    {
        $printers = Printer::where('status', 'active')->get([
            'id', 'name', 'ip_address', 'cost_per_bw_page', 'cost_per_color_page'
        ]);

        return response()->json([
            'status' => 'success',
            'printers' => $printers,
        ]);
    }
}
