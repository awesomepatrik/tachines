<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableAdvertisementCategoriesIndexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('advertisement_categories', function (Blueprint $table) {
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
        Schema::table('advertisement_categories', function (Blueprint $table) {
            $table->dropIndex('advertisement_categories_advertisement_id_index');
            $table->dropIndex('advertisement_categories_category_detail_id_index');
        });
    }
}
