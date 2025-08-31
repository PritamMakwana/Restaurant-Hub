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
        Schema::table('rider_restaurant_commissions', function (Blueprint $table) {
            $table->enum('basis_of_type', ['restaurant', 'distance'])->nullable()->after('id');
            $table->integer('from')->nullable()->after('basis_of_type');
            $table->integer('to')->nullable()->after('from');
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
            $table->dropColumn(['basis_of_type', 'from', 'to']);
        });
    }
};
