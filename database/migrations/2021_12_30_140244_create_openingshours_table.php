<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpeningshoursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('openingshours', function (Blueprint $table) {
            $table->id();
            $table->string('restaurant_id');
            $table->string('restaurantname');
            $table->string('payment_type');
            $table->string('admin_commission');
            $table->string('delivery_commission');
            $table->string('featured_promocost');
            $table->string('specialoffer_discount');
            $table->string('btw_takeaway_delivery');
            $table->string('btw_restaurant');
            $table->string('timing1_monday');
            $table->string('timing2_monday');
            $table->string('timing3_monday');
            $table->string('timing4_monday');
            $table->string('timing1_tudesday');
            $table->string('timing2_tudesday');
            $table->string('timing3_tudesday');
            $table->string('timing4_tudesday');
            $table->string('timing1_wednesday');
            $table->string('timing2_wednesday');
            $table->string('timing3_wednesday');
            $table->string('timing4_wednesday');
            $table->string('timing1_thursday');
            $table->string('timing2_thursday');
            $table->string('timing3_thursday');
            $table->string('timing4_thursday');
            $table->string('timing1_friday');
            $table->string('timing2_friday');
            $table->string('timing3_friday');
            $table->string('timing4_frisday');
            $table->string('timing1_saturday');
            $table->string('timing2_saturday');
            $table->string('timing3_saturday');
            $table->string('timing4_saturday');
            $table->string('timing1_sunday');
            $table->string('timing2_sunday');
            $table->string('timing3_sunday');
            $table->string('timing4_sunday');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('openingshours');
    }
}
