<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('visit_id')->nullable();
            $table->foreign('visit_id')->references('id')->on('visits');
            $table->bigInteger('admission_id')->nullable();
            $table->foreign('admission_id')->references('id')->on('admissions');
            $table->decimal('subtotal', 8, 2)->nullable();
            $table->decimal('discount', 8, 2)->nullable();
            $table->decimal('insurance_coverage', 8, 2)->nullable();
            $table->decimal('grand_total', 8, 2)->nullable();
            $table->string('status', 255)->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('invoices');
    }
};
