<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('user_name'); // Nama pelaku
            $table->string('action');    // Misal: "Input Nilai", "Upload Ijazah"
            $table->text('description'); // Detail aktivitas
            
            // INI KUNCI BLOCKCHAIN-NYA
            $table->string('previous_hash')->nullable(); // Hash dari baris sebelumnya
            $table->string('current_hash');              // Hash baris ini
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('activity_logs');
    }
};