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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->unsignedBigInteger('pesanans_id'); // Foreign Key to 'pesanans' table (sesuaikan dengan nama kolom)
            $table->decimal('jumlah_pembayaran', 10, 2); // Amount
            $table->string('metode_pembayaran', 50); // Payment Method (QRIS, Bank Transfer, etc.)
            $table->enum('status_pembayaran', ['pending', 'completed', 'failed']); // Status
            $table->timestamp('tanggal_pembayaran')->useCurrent(); // Payment Date
            $table->timestamps(); // Created_At and Updated_At

            // Foreign key constraint
            $table->foreign('pesanans_id')->references('id')->on('pesanans')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pembayaran');
    }
};
