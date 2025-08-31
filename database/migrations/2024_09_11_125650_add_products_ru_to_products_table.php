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
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_name_ru')->nullable()->after('product_name_fr');
            $table->string('product_size_ru')->nullable()->after('product_size_fr');
            $table->string('long_descp_ru')->nullable()->after('long_descp_fr');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('product_name_ru');
            $table->dropColumn('product_size_ru');
            $table->dropColumn('long_descp_ru');
        });
    }
};
