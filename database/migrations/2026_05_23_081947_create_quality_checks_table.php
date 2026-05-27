<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('quality_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->cascadeOnDelete();
            $table->foreignId('inspector_id')->constrained('users')->restrictOnDelete();
            $table->json('parameters');                          // {color: {value:4, min:3, max:5}, ...}
            $table->decimal('ph_level', 4, 2)->nullable();
            $table->integer('microbial_count')->nullable();
            $table->enum('overall_status', ['pass', 'conditional_pass', 'fail'])->default('pass');
            $table->text('remarks')->nullable();
            $table->timestamp('inspected_at');
            $table->timestamps();

            $table->index('overall_status');
            $table->index('inspected_at');
            $table->index('batch_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quality_checks');
    }
};