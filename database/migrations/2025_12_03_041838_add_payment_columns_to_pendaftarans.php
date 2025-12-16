<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->string('bukti_pembayaran')->nullable()->after('catatan_revisi');
            $table->string('nama_pengirim')->nullable()->after('bukti_pembayaran');
            $table->date('tanggal_bayar')->nullable()->after('nama_pengirim');
            
            // Update Enum: Menambah 'payment_review' (menunggu verifikasi bayar) dan 'terdaftar' (selesai)
            // Kita gunakan raw query lagi agar aman
            DB::statement("ALTER TABLE pendaftarans MODIFY COLUMN status_pendaftaran ENUM('new', 'revisi', 'verified', 'rejected', 'payment_review', 'terdaftar') DEFAULT 'new'");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            //
        });
    }
};
