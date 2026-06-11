<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('coding_records', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('visit_id')->nullable();
            $table->foreign('visit_id')->references('id')->on('visits');
            $table->bigInteger('primary_icd10_id')->nullable();
            $table->foreign('primary_icd10_id')->references('id')->on('icd10');
            $table->bigInteger('primary_icd9cm_id')->nullable();
            $table->foreign('primary_icd9cm_id')->references('id')->on('icd9cm');
            $table->bigInteger('verified_by')->nullable();
            $table->foreign('verified_by')->references('id')->on('users');
            $table->timestamp('verified_at')->nullable();
            $table->text('notes')->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('coding_records');
    }
};
