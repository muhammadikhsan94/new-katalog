<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('item_orders', function (Blueprint $table) {
            $table->string('ukuran')->nullable()->after('harga');
        });
    }

    public function down()
    {
        Schema::table('item_orders', function (Blueprint $table) {
            $table->dropColumn('ukuran');
        });
    }
};
