<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableAdvertisementDetailsIndexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('advertisement_details', function (Blueprint $table) {
            $table->index('advertisement_id');
            $table->index('category_detail_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::table('advertisement_details', function (Blueprint $table) {
            $table->dropIndex('advertisement_details_advertisement_id_index');
            $table->dropIndex('advertisement_details_category_detail_id_index');
        });
    }
}
