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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->char('status',1)->default('0');
            $table->bigInteger('subtotal');
            $table->bigInteger('discount')->default('0');
            $table->bigInteger('total');
            $table->string('pengiriman');
            $table->string('pembayaran');
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users');
            $table->char('soft_delete',1)->default('0');
            $table->foreignId('updater_id',1)->nullable();
            $table->foreign('updater_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
