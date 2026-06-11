<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('medicine_stocks', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('medicine_id')->nullable();
            $table->foreign('medicine_id')->references('id')->on('medicines');
            $table->integer('quantity')->nullable();
            $table->integer('minimum_stock')->nullable();
            $table->timestamp('updated_at')->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('medicine_stocks');
    }
};
