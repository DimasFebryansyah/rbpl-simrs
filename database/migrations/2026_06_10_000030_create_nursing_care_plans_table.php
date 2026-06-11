<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('nursing_care_plans', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('visit_id')->nullable();
            $table->foreign('visit_id')->references('id')->on('visits');
            $table->bigInteger('nursing_diagnosis_id')->nullable();
            $table->foreign('nursing_diagnosis_id')->references('id')->on('nursing_diagnoses');
            $table->text('notes')->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('nursing_care_plans');
    }
};
