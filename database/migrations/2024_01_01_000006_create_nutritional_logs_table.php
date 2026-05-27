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
        Schema::create('nutritional_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('batch_id')
                ->constrained('batches')
                ->cascadeOnDelete();

            $table->foreignId('recorded_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('nutrient_type'); // protein, carbohydrate, fat, vitamin_c

            $table->decimal('pre_processing_value', 10, 4);
            $table->decimal('post_processing_value', 10, 4);

            $table->string('unit'); // g, mg, kcal

            $table->decimal('retention_percent', 5, 2)
                ->storedAs('(post_processing_value / pre_processing_value) * 100');

            $table->timestamps();

            $table->index(['batch_id', 'nutrient_type']);

            $table->unique([
                'batch_id',
                'nutrient_type'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nutritional_logs');
    }
};