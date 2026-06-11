<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('triage_assessments', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('visit_id')->nullable();
            $table->foreign('visit_id')->references('id')->on('visits');
            $table->integer('esi_level')->nullable();
            $table->string('triage_zone', 255)->nullable();
            $table->text('chief_complaint')->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('triage_assessments');
    }
};
