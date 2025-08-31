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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('coupon_restaurant');
            $table->string('coupon_name');
            $table->string('coupon_code')->unique();
            $table->string('coupon_description');
            $table->integer('percent_off');
            $table->integer('uses_limit');
            $table->integer('total_uses')->default(0);
            $table->enum('coupon_status', ['0', '1']);
            $table->date('coupon_validity');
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
        Schema::dropIfExists('coupons');
    }
};
