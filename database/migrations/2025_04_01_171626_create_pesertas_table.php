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
        Schema::create('peserta', function (Blueprint $table) {
            $table->id();
            $table->string('nim')->index();
            $table->string('nama');
            $table->string('email');
            $table->string('prodi');
            $table->string('jenis_kelamin');
            $table->string('tinggi_badan');
            $table->string('alamat');
            $table->string('profil_image');
            $table->string('screenshot_ig');
            $table->string('screenshot_tiktok');
            $table->string('nohp')->index();
            $table->integer('pengalaman')->default(0);
            $table->string('alat')->nullable();
            $table->string('tahun')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
        Schema::dropIfExists('peserta');
    }
};
