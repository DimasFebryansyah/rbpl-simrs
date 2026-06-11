<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('prescription_id')->nullable();
            $table->foreign('prescription_id')->references('id')->on('prescriptions');
            $table->bigInteger('medicine_id')->nullable();
            $table->foreign('medicine_id')->references('id')->on('medicines');
            $table->integer('quantity')->nullable();
            $table->string('dosage', 255)->nullable();
            $table->string('instruction', 255)->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('prescription_items');
    }
};
