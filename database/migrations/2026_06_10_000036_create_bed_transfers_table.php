<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('bed_transfers', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('admission_id')->nullable();
            $table->foreign('admission_id')->references('id')->on('admissions');
            $table->bigInteger('from_bed_id')->nullable();
            $table->foreign('from_bed_id')->references('id')->on('ward_beds');
            $table->bigInteger('to_bed_id')->nullable();
            $table->foreign('to_bed_id')->references('id')->on('ward_beds');
            $table->timestamp('transferred_at')->nullable();
            $table->text('notes')->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('bed_transfers');
    }
};
