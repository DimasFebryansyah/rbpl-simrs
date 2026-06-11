<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('lab_orders', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('visit_id')->nullable();
            $table->foreign('visit_id')->references('id')->on('visits');
            $table->bigInteger('doctor_id')->nullable();
            $table->foreign('doctor_id')->references('id')->on('doctors');
            $table->text('notes')->nullable();
            $table->string('priority', 255)->nullable();
            $table->string('status', 255)->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->bigInteger('validated_by')->nullable();
            $table->foreign('validated_by')->references('id')->on('users');

        });
    }

    public function down()
    {
        Schema::dropIfExists('lab_orders');
    }
};
