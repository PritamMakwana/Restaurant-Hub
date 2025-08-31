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
        Schema::create('restaurant_representatives_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_representatives_id')
                ->constrained('restaurant_representatives')
                ->onDelete('cascade')
                ->index()
                ->name('fk_representatives_payout');
            $table->enum('status', ['pending', 'approved', 'disapproved'])->default('pending');
            $table->decimal('payout_amount', 10, 2)->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_representatives_payout', function (Blueprint $table) {
            $table->dropForeign('fk_representatives_payout');
        });

        Schema::dropIfExists('restaurant_representatives_payout');
    }
};
