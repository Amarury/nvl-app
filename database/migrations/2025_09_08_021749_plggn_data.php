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
        Schema::create('pelanggan',Function(Blueprint $table){
             $table->bigIncrements('id_pelanggan');
             $table->string('nama',100);
             $table->text('email');
             $table->string('nomor_telepon',13);
             $table->string('alamat',100);
             
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
