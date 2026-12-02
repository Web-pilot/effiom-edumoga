
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('people', function (Blueprint $table) {

            $table->foreignId('father_id')
                ->nullable()
                ->constrained('people')
                ->restrictOnDelete();

            $table->foreignId('mother_id')
                ->nullable()
                ->constrained('people')
                ->restrictOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('people', function (Blueprint $table) {

            $table->dropForeign(['father_id']);
            $table->dropForeign(['mother_id']);

            $table->dropColumn(['father_id', 'mother_id']);

        });
    }
};
