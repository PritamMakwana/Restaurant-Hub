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
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_name_fr')->nullable()->after('product_name_nl');
            $table->string('product_size_fr')->nullable()->after('product_size_nl');
            $table->string('long_descp_fr')->nullable()->after('long_descp_nl');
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
            $table->dropColumn('product_name_fr');
            $table->dropColumn('product_size_fr');
            $table->dropColumn('long_descp_fr');
        });
    }
};
