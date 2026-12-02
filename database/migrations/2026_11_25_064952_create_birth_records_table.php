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
    Schema::create('birth_records', function (Blueprint $table) {
        $table->id();

        $table->foreignId('person_id')
            ->unique()
            ->constrained('people')
            ->restrictOnDelete();

        $table->date('date_of_birth');

        $table->string('place_of_birth')->nullable();

        $table->string('father_name')->nullable();

        $table->string('mother_name')->nullable();

        $table->string('birth_certificate_number')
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
        Schema::dropIfExists('birth_records');
    }
};
