<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('patient_id')->nullable();
            $table->foreign('patient_id')->references('id')->on('patients');
            $table->bigInteger('doctor_id')->nullable();
            $table->foreign('doctor_id')->references('id')->on('doctors');
            $table->bigInteger('poly_id')->nullable();
            $table->foreign('poly_id')->references('id')->on('polies');
            $table->bigInteger('queue_id')->nullable();
            $table->foreign('queue_id')->references('id')->on('queues');
            $table->string('visit_type', 255)->nullable();
            $table->timestamp('visit_date')->nullable();
            $table->string('status', 255)->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('visits');
    }
};
