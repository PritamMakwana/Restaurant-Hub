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
        Schema::create('user_gift_cards', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();

            $table->unsignedBigInteger('shared_user_id')->nullable();
            $table->foreign('shared_user_id')->references('id')->on('users')->nullOnDelete();

            $table->unsignedBigInteger('gift_card_id')->nullable();
            $table->foreign('gift_card_id')->references('id')->on('gift_cards')->onDelete('cascade');

            $table->float('amount', 8, 2)->nullable();

            $table->enum('is_payment_received', ['1', '0'])->default('0');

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
        Schema::dropIfExists('user_gift_cards');
    }
};
