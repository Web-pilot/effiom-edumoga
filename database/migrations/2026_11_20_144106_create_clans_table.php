<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   
public function up(): void
{
    Schema::create('clans', function (Blueprint $table) {
        $table->id();
        $table->string('clan_name');
        $table->foreignId('village_group_id')
            ->constrained('village_groups')
            ->restrictOnDelete();

        $table->text('description')->nullable();
        $table->foreignId('registered_by')
            ->constrained('users')
            ->restrictOnDelete();

        $table->timestamps();

        $table->unique(['clan_name', 'village_group_id']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clans');
    }
};
