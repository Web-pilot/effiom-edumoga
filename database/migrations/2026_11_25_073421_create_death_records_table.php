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
    Schema::create('death_records', function (Blueprint $table) {
        $table->id();

        $table->foreignId('person_id')
            ->unique()
            ->constrained('people')
            ->restrictOnDelete();

        $table->date('date_of_death');

        $table->string('place_of_death')->nullable();

        $table->string('cause_of_death')->nullable();

        $table->date('burial_date')->nullable();

        $table->string('burial_location')->nullable();

        $table->string('death_certificate_number')
            ->nullable()
            ->unique();

        $table->text('notes')->nullable();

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
        Schema::dropIfExists('death_records');
    }
};
