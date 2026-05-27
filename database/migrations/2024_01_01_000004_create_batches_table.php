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
        Schema::create('batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('raw_material_id')
                ->constrained('raw_materials')
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('batch_code')->unique(); // e.g. BATCH-2024-001234

            $table->decimal('quantity', 10, 3);
            $table->string('unit');

            $table->enum('status', [
                'registered',
                'in_processing',
                'qc_pending',
                'qc_approved',
                'qc_rejected',
                'in_storage',
                'dispatched',
                'delivered',
            ])->default('registered');

            $table->date('production_date');
            $table->date('best_before_date')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('production_date');
            $table->index('best_before_date');
            $table->index('batch_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};