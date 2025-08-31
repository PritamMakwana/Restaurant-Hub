<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_charges_restaurant_distance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_charges_restaurant_id')
                ->constrained('delivery_charges_restaurant', 'id')
                ->onDelete('cascade')
                ->name('delivery_charges_restaurant_distance_foreign_key');
            $table->decimal('from', 8, 2)->nullable();
            $table->decimal('to', 8, 2)->nullable();
            $table->decimal('charge', 8, 2)->nullable();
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
        Schema::dropIfExists('delivery_charges_restaurant_distance');
    }
};
