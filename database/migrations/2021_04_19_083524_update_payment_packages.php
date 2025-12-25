<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePaymentPackages extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payment_packages', function (Blueprint $table) {
            //
            $table->string('api_price_id')->after('name')->nullable();
            $table->string('price', 10)->after('api_price_id')->nullable();
            $table->string('currency', 10)->after('price')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payment_packages', function (Blueprint $table) {
            //
            $table->dropColumn('api_price_id');
            $table->dropColumn('price');
            $table->dropColumn('currency');
        });
    }
}
