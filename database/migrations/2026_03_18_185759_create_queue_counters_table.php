<?php
// Place at: database/migrations/xxxx_xx_xx_create_queue_counters_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queue_counters', function (Blueprint $table) {
            $table->id();

            $table->string('name', 60);               // e.g. "Counter 1"
            $table->string('agent_name', 100)->nullable(); // staff name
            $table->string('service_types')->default('general,billing,inquiry'); // CSV of types it handles

            // State
            $table->boolean('is_active')->default(true);
            $table->boolean('is_open')->default(true);
            $table->unsignedBigInteger('current_ticket_id')->nullable(); // ticket being served now

            // AI metrics (updated after each ticket)
            $table->decimal('avg_service_time', 5, 2)->default(5.00); // minutes per ticket
            $table->unsignedInteger('tickets_served_today')->default(0);
            $table->timestamp('last_activity_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queue_counters');
    }
};