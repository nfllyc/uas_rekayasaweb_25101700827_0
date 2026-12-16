<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('perawatans', function (Blueprint $table) {
        $table->id();

        $table->foreignId('aset_id')
            ->constrained('asets')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        $table->foreignId('user_id')
            ->constrained('users')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        $table->date('tanggal_perawatan');
        $table->string('jenis_perawatan');
        $table->text('deskripsi');
        $table->string('kondisi_sebelum');
        $table->string('kondisi_sesudah');
        $table->decimal('biaya', 12, 2)->default(0);

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('perawatans');
}
};
