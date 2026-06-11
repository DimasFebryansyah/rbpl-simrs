<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('radiology_order_items', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('radiology_order_id')->nullable();
            $table->foreign('radiology_order_id')->references('id')->on('radiology_orders');
            $table->bigInteger('radiology_exam_id')->nullable();
            $table->foreign('radiology_exam_id')->references('id')->on('radiology_exams');

        });
    }

    public function down()
    {
        Schema::dropIfExists('radiology_order_items');
    }
};
