<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('visit_id')->nullable();
            $table->foreign('visit_id')->references('id')->on('visits');
            $table->bigInteger('doctor_id')->nullable();
            $table->foreign('doctor_id')->references('id')->on('doctors');
            $table->string('status', 255)->nullable();
            $table->timestamp('prescribed_at')->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('prescriptions');
    }
};
