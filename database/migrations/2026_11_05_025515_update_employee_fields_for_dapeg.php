<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ubah NIP dan Email menjadi opsional
        Schema::table('employees', function (Blueprint $table) {
            $table->string('nip')->nullable()->change();
            $table->string('email')->nullable()->change();
        });

        // 2. Ganti nama kolom Direktorat menjadi Jabatan
        Schema::table('employees', function (Blueprint $table) {
            $table->renameColumn('direktorat', 'jabatan');
            $table->renameColumn('bidang', 'status_pegawai');
        });

        // 3. Tambahkan kolom Jenis Kelamin
        Schema::table('employees', function (Blueprint $table) {
            $table->string('jenis_kelamin', 10)
                ->nullable()
                ->after('tanggal_lahir');
        });
    }

    public function down(): void
    {
        // Mengembalikan nama kolom
        Schema::table('employees', function (Blueprint $table) {
            $table->renameColumn('jabatan', 'direktorat');
            $table->renameColumn('status_pegawai', 'bidang');
        });

        // Menghapus kolom Jenis Kelamin
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('jenis_kelamin');
        });

        // Mengembalikan NIP dan Email menjadi wajib
        Schema::table('employees', function (Blueprint $table) {
            $table->string('nip')->nullable(false)->change();
            $table->string('email')->nullable(false)->change();
        });
    }
};