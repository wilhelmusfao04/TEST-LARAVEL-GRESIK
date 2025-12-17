<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('sppd', function (Blueprint $table) {

        $table->id();
        $table->unsignedBigInteger('pegawai_id');     // ID Pegawai
        $table->unsignedBigInteger('kegiatan_id');    // ID Kegiatan
        $table->unsignedBigInteger('kota_id');        // ID Kota

        $table->date('tgl_berangkat');
        $table->date('tgl_pulang');

        $table->decimal('total_biaya', 14, 2);
        $table->string('lampiran')->nullable();

        $table->enum('status', [
            'draft',
            'diajukan',
            'disetujui',
            'ditolak'
        ])->default('draft');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sppd');
    }
};
