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
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->increments('detailid');
            $table->unsignedInteger('pesananid');
            $table->unsignedInteger('barangid');
            $table->string('ukuran');
            $table->string('namapesanan');
            // $table->string('keterangan')->nullable();
            $table->string('alamat');
            $table->integer('jumlah');
            $table->integer('hargatotal');
            $table->timestamps();
        
            $table->foreign('barangid')->references('barangid')->on('barang')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
