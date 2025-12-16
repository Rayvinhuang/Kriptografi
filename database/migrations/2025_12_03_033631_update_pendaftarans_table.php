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
        // Mengubah kolom enum agar ada status 'revisi' (Perlu install doctrine/dbal jika pakai method change(), 
        // tapi cara termudah di Laravel native tanpa paket tambahan adalah raw query atau tambah kolom baru status string)
        
        // Opsi Aman & Cepat: Kita ubah kolom status jadi string saja agar fleksibel, atau tambah opsi enum
        // Disini saya gunakan DB::statement untuk menambah opsi enum (MySQL Only)
        DB::statement("ALTER TABLE pendaftarans MODIFY COLUMN status_pendaftaran ENUM('new', 'verified', 'rejected', 'revisi') DEFAULT 'new'");

        // Tambah kolom catatan revisi
        $table->text('catatan_revisi')->nullable()->after('status_pendaftaran');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
