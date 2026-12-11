<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_pplgs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jurusan')->default('PPLG');
            $table->string('nama_sekolah')->default('SMK Negeri 4 Tasikmalaya');
            $table->text('deskripsi')->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_pplgs');
    }
};
