<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('skkp', function (Blueprint $table) {
            $table->id('id_skkp');
            $table->string('nomor_skkp');
            $table->string('nama_wajib_pajak');
            $table->date('tanggal_skkp');
            $table->unsignedBigInteger('id_penaksir'); 
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('skkp');
    }
};