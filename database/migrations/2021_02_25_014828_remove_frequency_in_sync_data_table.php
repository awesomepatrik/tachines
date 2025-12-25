<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveFrequencyInSyncDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sync_data', function (Blueprint $table) {
            //
            $table->dropColumn('frequency');
            $table->integer('cron_id')->after('sync_url');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sync_data', function (Blueprint $table) {
            //
            $table->text('frequency')->nullable();
            $table->dropColumn('cron_id');
        });
    }
}
