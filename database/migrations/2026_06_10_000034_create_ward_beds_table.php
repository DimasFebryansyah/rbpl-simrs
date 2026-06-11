<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('ward_beds', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('ward_id')->nullable();
            $table->foreign('ward_id')->references('id')->on('wards');
            $table->string('bed_number', 255)->nullable();
            $table->string('status', 255)->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('ward_beds');
    }
};
