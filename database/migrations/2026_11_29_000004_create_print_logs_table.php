<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('print_logs', function (Blueprint $table) {
            $table->id();
            $table->string('job_identifier')->nullable()->index(); // Unique token/hash to avoid duplicate logs
            $table->foreignId('client_machine_id')->nullable()->constrained('client_machines')->nullOnDelete();
            $table->string('computer_user');
            $table->string('computer_name');
            $table->string('client_ip');
            $table->foreignId('printer_id')->nullable()->constrained('printers')->nullOnDelete();
            $table->string('printer_name')->nullable();
            $table->string('printer_ip');
            $table->string('document_name');
            $table->string('file_extension', 30)->nullable()->index();
            $table->unsignedInteger('pages')->default(1);
            $table->unsignedInteger('copies')->default(1);
            $table->unsignedInteger('total_pages')->default(1);
            $table->string('color_mode', 20)->default('MONO'); // MONO, COLOR
            $table->string('paper_size', 20)->default('A4');
            $table->decimal('cost_per_page', 8, 2)->default(0.50);
            $table->decimal('total_cost', 10, 2)->default(0.50);
            $table->timestamp('printed_at')->useCurrent()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('print_logs');
    }
};
