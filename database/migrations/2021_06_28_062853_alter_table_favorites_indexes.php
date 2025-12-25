<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableFavoritesIndexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('favorites', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('advertisement_id');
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
        Schema::table('favorites', function (Blueprint $table) {
            $table->dropIndex('favorites_user_id_index');
            $table->dropIndex('favorites_advertisement_id_index');
        });
    }
}
