<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRestaurantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->integer('seller_id');
            $table->string('ownername');
            $table->string('restaurantname');
            $table->string('category');
            $table->integer('food_category_id');
            $table->string('phone');
            $table->string('website');
            $table->string('email');
            $table->string('btw');
            $table->string('facebook');
            $table->string('twitter');
            $table->string('address');
            $table->string('postcode');
            $table->integer('city_id');
            $table->string('city');
            $table->string('delivery_start_time');
            $table->string('delivery_gap');
            $table->string('delivery_end_time');
            $table->string('preparationtime');
            $table->string('deliverytime');
            $table->string('minimumorder');
            $table->string('deliverby');
            $table->string('serves');
            $table->string('ispopular');
            $table->string('discount')->nullable();
            $table->integer('status')->default(1);
            $table->string('res_des');
            $table->string('res_image');
            $table->string('res_bannerimage');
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
        Schema::dropIfExists('restaurants');
    }
}
