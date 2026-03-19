<?php
// Place at: database/migrations/xxxx_xx_xx_create_queue_tickets_table.php
// (keep the timestamp prefix Laravel generated — only replace the contents inside)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queue_tickets', function (Blueprint $table) {
            $table->id();

            // Ticket identity
            $table->string('ticket_number', 10)->unique();   // e.g. A001
            $table->string('customer_name', 100);
            $table->string('phone', 20)->nullable();
            $table->text('request_details')->nullable();

            // Service info
            $table->enum('service_type', [
                'general', 'billing', 'priority',
                'disability', 'inquiry', 'urgent'
            ])->default('general');

            $table->string('language', 5)->default('en');    // en | sw
            $table->string('join_channel', 20)->default('web'); // web | qr | walk-in

            // Queue state
            $table->enum('status', [
                'waiting', 'called', 'serving', 'done', 'noshow'
            ])->default('waiting');

            $table->unsignedInteger('position')->default(0); // position in queue
            $table->unsignedBigInteger('counter_id')->nullable(); // assigned counter

            // AI fields
            $table->unsignedInteger('ai_priority_score')->default(0); // 0-100
            $table->unsignedInteger('estimated_wait')->default(0);    // minutes
            $table->unsignedInteger('actual_wait')->nullable();       // minutes (set on done)

            // Timestamps
            $table->timestamp('called_at')->nullable();
            $table->timestamp('served_at')->nullable();
            $table->timestamp('done_at')->nullable();
            $table->timestamps(); // created_at = joined_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queue_tickets');
    }
};