<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vessels', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('call_sign', 20)->nullable();
            $table->string('imo', 10)->nullable()->unique();
            $table->string('line', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('voyages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vessel_id')->constrained()->cascadeOnDelete();
            $table->string('voyage_no', 30);
            $table->string('berth', 30)->nullable();
            $table->timestamp('eta')->nullable();
            $table->timestamp('etd')->nullable();
            $table->timestamp('ata')->nullable();
            $table->timestamp('atd')->nullable();
            $table->string('status', 20)->default('planned')->index();
            $table->timestamps();
            $table->unique(['vessel_id', 'voyage_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voyages');
        Schema::dropIfExists('vessels');
    }
};
