<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('wards', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->nullable();
            $table->string('class', 255)->nullable();
            $table->decimal('daily_rate', 8, 2)->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('wards');
    }
};
