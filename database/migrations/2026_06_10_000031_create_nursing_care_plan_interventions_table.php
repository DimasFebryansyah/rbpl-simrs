<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('nursing_care_plan_interventions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('nursing_care_plan_id')->nullable();
            $table->foreign('nursing_care_plan_id')->references('id')->on('nursing_care_plans');
            $table->bigInteger('nursing_intervention_id')->nullable();
            $table->foreign('nursing_intervention_id')->references('id')->on('nursing_interventions');

        });
    }

    public function down()
    {
        Schema::dropIfExists('nursing_care_plan_interventions');
    }
};
