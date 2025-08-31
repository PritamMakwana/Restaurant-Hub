<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->decimal('coupon_amount', 10, 2)->nullable()->after('coupon_code');
            $table->string('gift_card_number')->nullable()->after( 'coupon_amount');
            $table->decimal('gift_card_amount', 10, 2)->nullable()->after('gift_card_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn(['coupon_amount', 'gift_card_number', 'gift_card_amount']);
        });
    }
};
