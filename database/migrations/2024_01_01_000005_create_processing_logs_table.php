<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('processing_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('batch_id')
                ->constrained('batches')
                ->cascadeOnDelete();

            $table->foreignId('operator_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->enum('stage', [
                'washing',
                'cutting',
                'cooking',
                'packaging',
            ]);

            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();

            $table->decimal('temperature_celsius', 5, 2)->nullable();
            $table->decimal('humidity_percent', 5, 2)->nullable();

            $table->boolean('threshold_breached')->default(false);

            $table->enum('status', [
                'in_progress',
                'completed',
                'failed',
            ])->default('in_progress');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['batch_id', 'stage']);
            $table->index('status');
            $table->index('threshold_breached');
            $table->index('started_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('processing_logs');
    }
};