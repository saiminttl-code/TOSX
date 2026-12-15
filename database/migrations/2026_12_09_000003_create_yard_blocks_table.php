<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('yard_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->unsignedSmallInteger('bays');
            $table->unsignedSmallInteger('rows');
            $table->unsignedSmallInteger('tiers');
            $table->string('notes', 200)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yard_blocks');
    }
};
