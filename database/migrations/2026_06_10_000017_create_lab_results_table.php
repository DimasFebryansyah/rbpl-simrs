<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('lab_results', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('lab_order_item_id')->nullable();
            $table->foreign('lab_order_item_id')->references('id')->on('lab_order_items');
            $table->string('result_value', 255)->nullable();
            $table->decimal('reference_min', 8, 2)->nullable();
            $table->decimal('reference_max', 8, 2)->nullable();
            $table->string('flag', 255)->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('lab_results');
    }
};
