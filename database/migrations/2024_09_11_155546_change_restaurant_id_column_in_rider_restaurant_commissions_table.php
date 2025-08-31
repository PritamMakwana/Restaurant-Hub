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
        Schema::table('rider_restaurant_commissions', function (Blueprint $table) {
            $table->string('restaurant_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rider_restaurant_commissions', function (Blueprint $table) {
            $table->bigInteger('restaurant_id')->nullable()->change();
        });
    }
};
