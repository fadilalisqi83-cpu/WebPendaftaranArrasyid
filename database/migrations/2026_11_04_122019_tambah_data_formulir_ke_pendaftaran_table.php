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
    Schema::table('pendaftaran', function (Blueprint $table) {
        $table->string('nik', 16)->nullable()->unique()->after('user_id');
        $table->string('nama_lengkap')->nullable();
        $table->string('jenis_kelamin', 10)->nullable();
        $table->string('tempat_lahir')->nullable();
        $table->date('tanggal_lahir')->nullable();
        $table->string('nama_ayah')->nullable();
        $table->string('nama_ibu')->nullable();
        $table->string('no_hp', 20)->nullable();
        $table->string('berkas_kk')->nullable();
        $table->string('berkas_akta')->nullable();
        $table->string('berkas_foto')->nullable();
    });
}

public function down(): void
{
    Schema::table('pendaftaran', function (Blueprint $table) {
        $table->dropUnique(['nik']);
        $table->dropColumn([
            'nik', 'nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
            'nama_ayah', 'nama_ibu', 'no_hp', 'berkas_kk', 'berkas_akta', 'berkas_foto',
        ]);
    });
}
};
