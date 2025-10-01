<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePesanansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->string('nama'); // Nama pelanggan
            $table->date('tanggal'); // Tanggal pemesanan
            $table->decimal('total_harga', 10, 2); // Total harga (format decimal)
            $table->enum('status', ['pending', 'dibayar', 'selesai', 'dibatalkan'])->default('pending'); // Status pesanan
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }



    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pesanans');
    }
}
