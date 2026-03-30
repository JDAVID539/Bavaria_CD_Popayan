<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organigram_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->foreignId('leader_id')->nullable()->constrained('organigram_members')->nullOnDelete();
            $table->string('photo')->nullable();
            $table->enum('group', ['OL', 'UC'])->default('OL');
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organigram_members');
    }
};
