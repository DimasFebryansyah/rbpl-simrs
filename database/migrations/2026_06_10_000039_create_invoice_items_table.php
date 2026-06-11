<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('invoice_id')->nullable();
            $table->foreign('invoice_id')->references('id')->on('invoices');
            $table->string('description', 255)->nullable();
            $table->integer('quantity')->nullable();
            $table->decimal('unit_price', 8, 2)->nullable();
            $table->decimal('total_price', 8, 2)->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('invoice_items');
    }
};
