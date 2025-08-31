<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryPostcodesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_postcodes', function (Blueprint $table) {
            $table->id();
            $table->string('restaurant_id');
            $table->string('restaurant_name');
            $table->string('postcode')->nullable();
            $table->string('city')->nullable();
            $table->string('min_order')->nullable();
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
        Schema::dropIfExists('delivery_postcodes');
    }
}
