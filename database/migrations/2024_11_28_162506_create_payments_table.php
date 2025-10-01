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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->decimal('amount', 10, 2);
        $table->string('payment_method');
        $table->string('bank_code')->nullable();
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('payments');
}

};
