<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Artikel opini yang terbit di media massa (koran cetak maupun daring).
     * Dipisah dari tabel publications karena atributnya berbeda: yang penting
     * di sini nama media, tanggal terbit, dan tautan ke halaman aslinya,
     * bukan volume/DOI/indeksasi.
     */
    public function up(): void
    {
        Schema::create('media_articles', function (Blueprint $table) {
            $table->id();
            $table->string('title', 500);
            $table->string('outlet', 150);                       // dailyklik.id, Waspada, Kompas…
            $table->date('published_at')->index();
            $table->string('url', 500)->unique();                 // tautan ke artikel asli
            $table->string('co_authors')->nullable();             // penulis pendamping, bila ada
            $table->string('topic', 50)->default('technology')->index();
            $table->text('summary')->nullable();                  // ringkasan singkat buatan sendiri
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_articles');
    }
};
