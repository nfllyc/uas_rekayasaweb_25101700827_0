<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('asets', function (Blueprint $table) {
        $table->id();

        $table->foreignId('kategori_aset_id')
            ->constrained('kategori_asets')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        $table->foreignId('lokasi_id')
            ->constrained('lokasis')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        $table->string('kode_aset')->unique();
        $table->string('nama_aset');
        $table->text('deskripsi')->nullable();
        $table->string('merek')->nullable();
        $table->string('kondisi')->default('baik')->index();
        $table->string('status')->default('tersedia')->index();
        $table->string('foto')->nullable();

        $table->timestamps();
    });
}
public function down(): void
{
    Schema::dropIfExists('asets');
}
};
