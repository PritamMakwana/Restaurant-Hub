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
        Schema::table('food_categories', function (Blueprint $table) {
            $table->string('food_category_name_nl')->nullable()->after('foodcategory');
            $table->string('food_category_name_fr')->nullable()->after('food_category_name_nl');
            $table->string('food_category_slug')->nullable()->after('food_category_name_fr');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('food_categories', function (Blueprint $table) {
            $table->dropColumn(['food_category_name_nl', 'food_category_name_fr', 'food_category_slug']);
        });
    }
};
