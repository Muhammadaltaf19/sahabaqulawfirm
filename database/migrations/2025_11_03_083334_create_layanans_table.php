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
        Schema::create('layanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tim_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('bidang_praktik_id')->nullable()->constrained()->onDelete('set null');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->string('kategori'); // e.g., HUKUM PIDANA, PERKAWINAN, UTANG PIUTANG
            $table->decimal('harga_mulai', 15, 2);
            $table->integer('total_klien')->default(0);
            $table->decimal('rating', 3, 1)->default(0);
            $table->integer('total_review')->default(0);
            $table->boolean('premium')->default(false);
            $table->boolean('aktif')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanans');
    }
};
