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
    Schema::create('people', function (Blueprint $table) {
        $table->id();

        // Identification
        $table->string('person_id')->unique();

        // Personal information
        $table->string('first_name');
        $table->string('middle_name')->nullable();
        $table->string('last_name');
        $table->string('gender');
        $table->date('date_of_birth')->nullable();

        // Family information
        $table->string('family_name');

        // Contact information
        $table->string('phone')->nullable();
        $table->string('address')->nullable();

        // Additional information
        $table->string('photo')->nullable();
        $table->text('notes')->nullable();

        // Registration information
        $table->foreignId('registered_by')
            ->constrained('users')
            ->restrictOnDelete();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('people');
    }
};
