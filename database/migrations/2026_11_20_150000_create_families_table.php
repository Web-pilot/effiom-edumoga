<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('families', function (Blueprint $table) {
            $table->id();

            $table->string('family_name');

            $table->foreignId('clan_id')
                ->constrained('clans')
                ->restrictOnDelete();

            $table->string('compound_name')->nullable();
            $table->string('village_area')->nullable();
            $table->text('description')->nullable();

            $table->foreignId('registered_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(['family_name', 'clan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('families');
    }
};