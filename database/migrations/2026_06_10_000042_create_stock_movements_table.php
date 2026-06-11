<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('item_id')->nullable();
            $table->foreign('item_id')->references('id')->on('items');
            $table->string('type', 255)->nullable();
            $table->integer('quantity')->nullable();
            $table->text('notes')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->timestamp('created_at')->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_movements');
    }
};
