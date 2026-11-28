<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('printers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('ip_address')->unique();
            $table->string('model')->nullable();
            $table->string('location')->nullable();
            $table->decimal('cost_per_bw_page', 8, 2)->default(0.50);
            $table->decimal('cost_per_color_page', 8, 2)->default(2.50);
            $table->string('status')->default('active'); // active, maintenance, offline
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('printers');
    }
};
