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
            $table->enum('commission_type', ['flat', 'percentage'])->default('flat')->after('basis_of_type');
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
            $table->dropColumn('commission_type');
        });
    }
};
