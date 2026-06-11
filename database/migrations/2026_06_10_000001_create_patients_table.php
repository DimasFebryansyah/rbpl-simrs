<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('medical_record_number', 255)->nullable()->unique();
            $table->string('national_id', 255)->nullable();
            $table->string('full_name', 255)->nullable();
            $table->string('gender', 255)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('phone', 255)->nullable();
            $table->text('address')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('patients');
    }
};
