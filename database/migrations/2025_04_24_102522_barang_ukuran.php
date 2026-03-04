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
        Schema::create('barang_ukuran', function (Blueprint $table) {
            $table->increments('barangukuranid'); // PRIMARY AUTO_INCREMENT
            $table->unsignedInteger('barangid');   // foreign key harus unsignedInteger
            $table->unsignedInteger('ukuranid');   // foreign key harus unsignedInteger
            $table->integer('harga');
            $table->string('gambar')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('barangid')->references('barangid')->on('barang')->onDelete('cascade');
            $table->foreign('ukuranid')->references('ukuranid')->on('ukuran')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_ukuran');
    }
};
