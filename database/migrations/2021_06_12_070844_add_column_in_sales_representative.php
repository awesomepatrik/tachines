<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInSalesRepresentative extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_representative', function (Blueprint $table) {
            //
            $table->integer('lbb_agent_id')->nullable()->after('corporation');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_representative', function (Blueprint $table) {
            //
            $table->dropColumn('lbb_agent_id');
        });
    }
}
