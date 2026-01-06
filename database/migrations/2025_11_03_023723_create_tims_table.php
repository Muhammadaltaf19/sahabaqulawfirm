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
        Schema::create('tims', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('gelar')->nullable(); // S.H., M.H., etc
            $table->string('posisi')->nullable(); // Managing Partner, Senior Partner, etc
            $table->text('bio')->nullable();
            $table->string('foto')->nullable();
            $table->json('keahlian')->nullable(); // Array of expertise tags
            $table->string('pengalaman')->nullable(); // e.g., "10+ tahun"
            $table->integer('total_klien')->default(0);
            $table->decimal('harga_mulai', 10, 2)->nullable();
            $table->string('warna_gradient')->nullable(); // e.g., "from-emerald-500 to-teal-600"
            $table->json('topik_hukum')->nullable(); // Array of legal topics
            $table->boolean('premium')->default(false);
            $table->boolean('online')->default(false);
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tims');
    }
};
