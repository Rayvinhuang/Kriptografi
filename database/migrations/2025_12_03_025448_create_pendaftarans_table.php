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
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Relasi ke User
            $table->string('alamat');
            $table->string('asal_sekolah');
            $table->float('nilai_rata_rata');
            // File upload (optional, kita buat string dulu)
            $table->string('foto_ijazah')->nullable();
            
            // Status Pendaftaran: 
            // null/new = belum dicek
            // verified = lolos (tombol bayar muncul)
            // rejected = tidak lolos
            $table->enum('status_pendaftaran', ['new', 'verified', 'rejected'])->default('new');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pendaftarans');
    }
};
