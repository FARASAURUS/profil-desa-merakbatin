<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('profil_desa', function (Blueprint $table) {
    $table->id();
    $table->string('nama_desa');
    $table->text('sejarah')->nullable();
    $table->text('visi')->nullable();
    $table->text('misi')->nullable();
    $table->string('alamat')->nullable();
    $table->string('kecamatan')->nullable();
    $table->string('kabupaten')->nullable();
    $table->string('provinsi')->nullable();
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('profil_desa');
    }
};

