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
        Schema::create('pemasukkan', function (Blueprint $table) {
            $table->increments('pemasukkanid');
            // $table->unsignedInteger('pesananid');
            
            $table->string('namapemesan');
            $table->integer('harga');
            $table->timestamps();
        
            // $table->foreign('pesananid')->references('pesananid')->on('pesanan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemasukan');
    }
};
