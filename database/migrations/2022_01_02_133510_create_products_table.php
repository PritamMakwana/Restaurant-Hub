<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer('restaurant_id');
            $table->string('restaurant_name');
            $table->string('category_id');
            $table->string('category_name');
            $table->string('subcategory_id');
            $table->string('model_nr');
            $table->string('product_name_en');
            $table->string('product_name_nl');
            $table->string('product_slug');
            $table->string('product_code');
            $table->string('ingredient_saus');
            $table->string('product_tags');
            $table->string('product_size_en')->nullable();
            $table->string('product_size_nl')->nullable();
            $table->decimal('selling_price', 11, 2);
            $table->decimal('discount_price', 11, 2)->nullable();
            $table->string('long_descp_en');
            $table->string('long_descp_nl');
            $table->string('product_thambnail');
            $table->integer('hot_deals')->nullable();
            $table->integer('featured')->nullable();
            $table->integer('special_offer')->nullable();
            $table->integer('special_deals')->nullable();
            $table->integer('status')->default(1);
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
        Schema::dropIfExists('products');
    }
}
