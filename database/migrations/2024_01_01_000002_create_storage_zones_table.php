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
        Schema::create('storage_zones', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);
            $table->string('location', 255);

            $table->enum('temperature_zone', [
                'frozen',
                'chilled',
                'ambient',
            ]);

            $table->unsignedInteger('capacity_units');
            $table->unsignedInteger('used_units')->default(0);

            $table->decimal('min_temperature', 5, 2)->nullable();
            $table->decimal('max_temperature', 5, 2)->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('temperature_zone');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('storage_zones');
    }
};