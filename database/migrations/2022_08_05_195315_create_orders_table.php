<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {   
         
        if (!Schema::hasTable('orders')) {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('restaurant_id');
            $table->foreign('restaurant_id')->references('id')->on('restaurants');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('customer_address_id');
            $table->enum('order_status' ,['order_placed', 'order_processing', 'order_out_for_delivery',
            'order_ready_for_pickup', 'order_delivered', 'order_picked_up', 'order_cancelled_by_seller', 'order_cancelled_by_admin']);
            $table->enum('order_type', ['is_delivery', 'is_takeaway']);
            $table->foreign('customer_address_id')->references('id')->on('customer_addresses');
            $table->text('notes')->nullable();
            $table->enum('payment_method', ['online', 'cash']);
            $table->enum('payment_type', ['mp', 'bc', 'cod']);
            $table->string('transaction_id')->nullable();
            $table->string('currency');
            $table->string('amount', 6, 2);
            $table->string('order_number');
            $table->string('invoice_no')->nullable();
            $table->timestamp('order_date');
            $table->timestamp('pickup_date')->nullable();
            $table->timestamp('delivery_date')->nullable();
            $table->timestamp('delivered_date')->nullable();
            $table->timestamp('cancelled_date')->nullable();
            $table->text('cancelled_reason')->nullable();
            $table->string('cancelled_by')->nullable();
            $table->timestamp('return_reason')->nullable();
            $table->timestamp('return_date')->nullable();
            $table->timestamps();
        });
    }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
