<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel ringan yang aman dibaca publik untuk Supabase Realtime: hanya nama depan dan kategori lari,
 * tanpa email dan telepon. Baris dibuat otomatis saat ada pendaftaran baru (lihat model Registration)
 * dan ikut terhapus saat pendaftarnya dihapus.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registration_feed', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->unique()->constrained('registrations')->cascadeOnDelete();
            $table->string('display_name');
            $table->string('kategori_lari');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_feed');
    }
};
