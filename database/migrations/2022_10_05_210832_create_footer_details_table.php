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
        Schema::create('footer_details', function (Blueprint $table) {
            $table->id();
            $table->string('platform_logo')->nullable();
            $table->string('company_name')->nullable();
            $table->string('street_name')->nullable();
            $table->string('postcode_city')->nullable();
            $table->string('tel_number')->nullable();
            $table->string('email')->nullable();
            $table->string('company_registernr')->nullable();
            $table->string('vat_nr')->nullable();
            $table->string('edition_year')->nullable();
            $table->text('terms_condition')->nullable();
            $table->text('privacy_policy')->nullable();
            $table->text('takeaway_delivery_info')->nullable();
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
        Schema::dropIfExists('footer_details');
    }
};
