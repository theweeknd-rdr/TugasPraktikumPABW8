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
        Schema::create('mahasiswas', function (Blueprint $table) {

            $table->id(); // seting id biarkan seperti ini karena otomatis Al [cite: 418]
            $table->string('nama'); //tipe string membuat varchar(255) [cite: 418]
            $table->string('nim')->unique(); // dibuat unik di DB [cite: 419]
            $table->string('prodi');
            $table->timestamps(); // waktu saat pengisian [cite: 421]
        });
    }

    public function down()
    {
        Schema::dropIfExists('mahasiswas'); //jika sudah ada dan akan ada [cite: 426]
        // pembaruan maka akan ditimpa migration yang baru. [cite: 426]
    }
    /**
     * Reverse the migrations.
     */
};
