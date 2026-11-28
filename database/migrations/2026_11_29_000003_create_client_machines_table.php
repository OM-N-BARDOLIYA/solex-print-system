<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_machines', function (Blueprint $table) {
            $table->id();
            $table->string('computer_name')->unique();
            $table->string('assigned_user')->nullable();
            $table->string('last_ip_address')->nullable();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('agent_version')->nullable();
            $table->string('status')->default('online'); // online, offline, inactive
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_machines');
    }
};
