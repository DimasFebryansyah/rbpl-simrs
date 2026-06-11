<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('discharge_summaries', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('admission_id')->nullable();
            $table->foreign('admission_id')->references('id')->on('admissions');
            $table->text('final_diagnosis')->nullable();
            $table->text('treatment_summary')->nullable();
            $table->text('discharge_instruction')->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('discharge_summaries');
    }
};
