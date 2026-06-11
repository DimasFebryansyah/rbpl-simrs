<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('radiology_results', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('radiology_order_id')->nullable();
            $table->foreign('radiology_order_id')->references('id')->on('radiology_orders');
            $table->string('image_path', 255)->nullable();
            $table->text('expertise')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');

        });
    }

    public function down()
    {
        Schema::dropIfExists('radiology_results');
    }
};
