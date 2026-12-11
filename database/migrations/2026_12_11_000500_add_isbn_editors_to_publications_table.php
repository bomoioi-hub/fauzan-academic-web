<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Kolom untuk buku dan bab buku: ISBN dan nama editor (peran yang banyak dijalankan pemilik situs). */
    public function up(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            $table->string('isbn', 20)->nullable()->after('doi');
            $table->string('editors')->nullable()->after('authors');
        });
    }

    public function down(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            $table->dropColumn(['isbn', 'editors']);
        });
    }
};
