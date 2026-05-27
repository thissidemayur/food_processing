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
        Schema::create('raw_materials', function (Blueprint $table) {
            $table->id();

            $table->foreignId('supplier_id')
                ->constrained('suppliers')
                ->restrictOnDelete();

            $table->foreignId('storage_zone_id')
                ->nullable()
                ->constrained('storage_zones')
                ->nullOnDelete();

            $table->string('name');
            $table->string('material_type');

            $table->decimal('quantity', 10, 3);
            $table->string('unit'); // kg, litre, unit

            $table->date('intake_date');

            $table->enum('quality_grade', [
                'A',
                'B',
                'C',
            ]);

            $table->text('notes')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index('material_type');
            $table->index('intake_date');
            $table->index('quality_grade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('raw_materials');
    }
};