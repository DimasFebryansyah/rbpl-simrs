<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('invoice_id')->nullable();
            $table->foreign('invoice_id')->references('id')->on('invoices');
            $table->string('payment_method', 255)->nullable();
            $table->decimal('amount_paid', 8, 2)->nullable();
            $table->timestamp('paid_at')->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
};
