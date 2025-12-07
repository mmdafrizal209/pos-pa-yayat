<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pastikan class ini bernama CreateMembersTable
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pastikan Anda menggunakan Schema::create('members', ...)
        Schema::create('members', function (Blueprint $table) {
            $table->id(); // Kunci primer (Pastikan ini ada!)
            // Tambahkan kolom lain untuk tabel members
            // $table->string('nama');
            // $table->string('alamat')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};