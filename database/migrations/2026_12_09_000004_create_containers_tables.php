<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('containers', function (Blueprint $table) {
            $table->id();
            $table->string('number', 11)->unique();
            $table->unsignedSmallInteger('size');
            $table->string('type', 2);
            $table->string('line', 50)->nullable();
            $table->char('full_empty', 1);
            $table->string('category', 20);
            $table->foreignId('voyage_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('gross_weight')->nullable();
            $table->string('seal_no', 30)->nullable();
            $table->string('condition', 10)->default('sound');
            $table->string('status', 10)->index();
            $table->foreignId('yard_block_id')->nullable()->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('bay')->nullable();
            $table->unsignedSmallInteger('row')->nullable();
            $table->unsignedSmallInteger('tier')->nullable();
            $table->timestamp('gate_in_at')->nullable();
            $table->timestamp('gate_out_at')->nullable();
            $table->timestamps();

            // Satu slot hanya boleh berisi satu kontainer.
            $table->unique(['yard_block_id', 'bay', 'row', 'tier']);
        });

        Schema::create('container_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('container_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20)->index();
            $table->string('truck_no', 20)->nullable();
            $table->string('driver_name', 100)->nullable();
            $table->string('seal_no', 30)->nullable();
            $table->string('location_from', 20)->nullable();
            $table->string('location_to', 20)->nullable();
            $table->foreignId('voyage_id')->nullable()->constrained()->nullOnDelete();
            $table->string('condition', 10)->nullable();
            $table->string('notes', 500)->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('occurred_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('container_events');
        Schema::dropIfExists('containers');
    }
};
