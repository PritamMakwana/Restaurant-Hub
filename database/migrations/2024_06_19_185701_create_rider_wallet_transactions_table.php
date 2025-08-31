<?php

use App\Models\Rider;
use App\Models\RiderWallet;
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
        Schema::create('rider_wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Rider::class);
            $table->foreignIdFor(RiderWallet::class);
            $table->text('transaction_id')->nullable();
            $table->text('screenshot')->nullable();
            $table->decimal('amount', 10, 2)->default(0);
            $table->decimal('current_amount', 10, 2)->default(0);
            $table->enum('type', ['credit', 'debit']);
            $table->enum('mode', ['online', 'offline', 'cod']);
            $table->enum('status', ['processing','received','pending', 'approved','rejected', 'deducted']);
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
        Schema::dropIfExists('rider_wallet_transactions');
    }
};
