<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('penaksir', function (Blueprint $table) {
            $table->id('id_penaksir');
            $table->string('nama_penaksir');
            $table->date('tanggal_penaksir');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('penaksir');
    }
};