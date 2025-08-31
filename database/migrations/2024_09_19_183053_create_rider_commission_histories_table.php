<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rider_commission_histories', function (Blueprint $table) {
            $table->id();

            $table->string('transaction_id')->nullable();

            $table->foreignId('rider_id')->constrained('riders')->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            
            $table->enum('status',['pending','credited','request_to_payout', 'payout_accepted'])->default('pending');
            $table->float('amount', 8, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rider_commission_histories');
    }
};
