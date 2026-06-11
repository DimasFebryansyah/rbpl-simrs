<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('igd_tracking', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('visit_id')->nullable();
            $table->foreign('visit_id')->references('id')->on('visits');
            $table->string('current_stage', 255)->nullable();
            $table->text('notes')->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('igd_tracking');
    }
};
