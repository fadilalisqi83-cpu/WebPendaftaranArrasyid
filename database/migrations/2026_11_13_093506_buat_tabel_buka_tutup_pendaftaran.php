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
        Schema::create('buka_tutup_pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->boolean('buka')->default(false);
            $table->date('tanggal_tutup')->nullable();
            $table->unsignedInteger('kuota')->default(30);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buka_tutup_pendaftaran');
    }
};
