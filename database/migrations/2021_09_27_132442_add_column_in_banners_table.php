<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInBannersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('banners', function (Blueprint $table) {
            //
            $table->string('name', 500)->after('user_id');
            $table->integer('position_id')->after('banner_url')->default(1);
            $table->string('start_date',255)->after('order');
            $table->string('expiry_date',255)->after('start_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('banners', function (Blueprint $table) {
            //
            $table->dropColumn('name');
            $table->dropColumn('position_id');
            $table->dropColumn('start_date');
            $table->dropColumn('expiry_date');
        });
    }
}
