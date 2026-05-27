<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('storage_inventory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->restrictOnDelete();
            $table->foreignId('storage_zone_id')->constrained('storage_zones')->restrictOnDelete();
            $table->decimal('quantity', 10, 3);
            $table->string('unit');
            $table->string('packaging_type');
            $table->date('stored_at');
            $table->date('expiry_date');
            $table->enum('status', ['available', 'reserved', 'expired', 'dispatched'])->default('available');
            $table->timestamps();

            $table->index('expiry_date');
            $table->index('status');
            $table->index(['storage_zone_id', 'status']);
            $table->index(['batch_id', 'stored_at']);           // FIFO ordering index
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('storage_inventory');
    }
};