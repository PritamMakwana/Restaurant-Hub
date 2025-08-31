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
        Schema::create('restaurant_representatives_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_representatives_id')
                ->constrained('restaurant_representatives')
                ->onDelete('cascade')
                ->index()
                ->name('fk_representatives_commission');
            $table->foreignId('seller_id')
                ->constrained('sellers')
                ->onDelete('cascade')
                ->index()
                ->name('fk_sellers_commission');
            $table->decimal('commission_amount', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_representatives_commissions', function (Blueprint $table) {
            $table->dropForeign('fk_representatives_commission');
            $table->dropForeign('fk_sellers_commission');
        });

        Schema::dropIfExists('restaurant_representatives_commissions');
    }
};
