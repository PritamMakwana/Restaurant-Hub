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
        Schema::create('gift_cards', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();

            $table->unsignedBigInteger('shared_user_id')->nullable();
            $table->foreign('shared_user_id')->references('id')->on('users')->nullOnDelete();
            
            $table->string('gift_card_number')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            
            $table->enum('status', ['1', '0'])->default('1');
            $table->enum('is_admin', ['1', '0'])->default('0');
            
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
        Schema::dropIfExists('gift_cards');
    }
};