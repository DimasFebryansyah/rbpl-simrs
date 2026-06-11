<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('lab_order_items', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('lab_order_id')->nullable();
            $table->foreign('lab_order_id')->references('id')->on('lab_orders');
            $table->bigInteger('lab_test_id')->nullable();
            $table->foreign('lab_test_id')->references('id')->on('lab_tests');

        });
    }

    public function down()
    {
        Schema::dropIfExists('lab_order_items');
    }
};
