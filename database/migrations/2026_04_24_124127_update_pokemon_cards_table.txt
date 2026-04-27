<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('pokemon_cards', function (Blueprint $table) {
        $table->renameColumn('hp', 'psa');
        $table->string('image')->nullable();
    });
}

public function down(): void
{
    Schema::table('pokemon_cards', function (Blueprint $table) {
        $table->renameColumn('psa', 'hp');
        $table->dropColumn('image');
    });
}
};
