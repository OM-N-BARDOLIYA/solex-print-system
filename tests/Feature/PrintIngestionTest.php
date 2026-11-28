<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Printer;
use App\Models\PrintLog;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PrintIngestionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed basic settings & printer
        Setting::set('agent_secret_key', 'solex_agent_secret_key_2026');
        Setting::set('currency_symbol', '₹');

        Printer::create([
            'name' => 'Printer-1 (Ground Floor)',
            'ip_address' => '192.167.0.135',
            'cost_per_bw_page' => 0.50,
            'cost_per_color_page' => 2.50,
            'status' => 'active',
        ]);
    }

    public function test_agent_can_log_user_print_job(): void
    {
        $payload = [
            'computer_user' => 'User_A',
            'computer_name' => 'SOLEX-PC-USERA',
            'client_ip'     => '192.167.0.45',
            'printer_ip'    => '192.167.0.135',
            'printer_name'  => 'Printer-1 (Ground Floor)',
            'document_name' => 'example.pdf',
            'pages'         => 100,
            'copies'        => 1,
            'color_mode'    => 'MONO',
            'paper_size'    => 'A4',
            'job_identifier'=> 'TEST_JOB_' . uniqid(),
            'secret_key'    => 'solex_agent_secret_key_2026',
        ];

        $response = $this->postJson('/api/v1/agent/log-print', $payload);

        $response->assertStatus(201)
                 ->assertJson([
                     'status' => 'success',
                     'data' => [
                         'document' => 'example.pdf',
                         'user' => 'User_A',
                         'machine' => 'SOLEX-PC-USERA',
                         'total_pages' => 100,
                         'rate_per_page' => '0.50',
                         'total_cost' => '50.00',
                     ]
                 ]);

        $this->assertDatabaseHas('print_logs', [
            'document_name'  => 'example.pdf',
            'file_extension' => 'pdf',
            'computer_user'  => 'User_A',
            'computer_name'  => 'SOLEX-PC-USERA',
            'client_ip'      => '192.167.0.45',
            'printer_ip'     => '192.167.0.135',
            'total_pages'    => 100,
            'total_cost'     => 50.00,
        ]);
    }

    public function test_dashboard_renders_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('SOLEX');
        $response->assertSee('192.167.0.135');
    }

    public function test_export_csv_downloads_records(): void
    {
        // Create sample record
        $log1 = PrintLog::create([
            'computer_user'  => 'User_A',
            'computer_name'  => 'SOLEX-PC-USERA',
            'client_ip'      => '192.167.0.45',
            'printer_ip'     => '192.167.0.135',
            'printer_name'   => 'Printer-1',
            'document_name'  => 'example.pdf',
            'file_extension' => 'pdf',
            'pages'          => 100,
            'copies'         => 1,
            'total_pages'    => 100,
            'color_mode'     => 'MONO',
            'cost_per_page'  => 0.50,
            'total_cost'     => 50.00,
            'printed_at'     => now(),
        ]);

        $log2 = PrintLog::create([
            'computer_user'  => 'User_B',
            'computer_name'  => 'SOLEX-PC-USERB',
            'client_ip'      => '192.167.0.46',
            'printer_ip'     => '192.167.0.136',
            'printer_name'   => 'Printer-2',
            'document_name'  => 'report.docx',
            'file_extension' => 'docx',
            'pages'          => 20,
            'copies'         => 1,
            'total_pages'    => 20,
            'color_mode'     => 'MONO',
            'cost_per_page'  => 0.60,
            'total_cost'     => 12.00,
            'printed_at'     => now(),
        ]);

        // 1. Test downloading all
        $response = $this->get('/admin/export/csv');
        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-disposition'), 'Solex_Print_Audit_'));

        // 2. Test downloading only selected IDs (checkbox selection)
        $selectedResponse = $this->post('/admin/export/csv', [
            'selected_ids' => [$log1->id]
        ]);
        $selectedResponse->assertStatus(200);
    }
}
