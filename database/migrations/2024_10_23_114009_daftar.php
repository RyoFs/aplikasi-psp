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
        Schema::create('daftar', function (Blueprint $table) {
            $table->id(); 
            $table->string('nopkr')->nullable();
            $table->string('nama');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('email');
            $table->string('nohp');
            $table->string('alamat');
            $table->string('pekerjaan');
            $table->string('agama');
            $table->string('pendidikan');
            $table->timestamps();
        });
        
    }

    public function down()
    {
        
    }

};
