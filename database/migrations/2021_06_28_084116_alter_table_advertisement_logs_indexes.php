<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AlterTableAdvertisementLogsIndexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        DB::statement('ALTER TABLE advertisement_logs ADD FULLTEXT advertisement_logs_user_ip_index(user_ip)');
        DB::statement('ALTER TABLE advertisement_logs ADD FULLTEXT advertisement_logs_type_index(type)');
        Schema::table('advertisement_logs', function (Blueprint $table) {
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
        Schema::table('advertisement_logs', function (Blueprint $table) {
            $table->dropIndex('advertisement_logs_user_ip_index');
            $table->dropIndex('advertisement_logs_advertisement_id_index');
            $table->dropIndex('advertisement_logs_type_index');
        });
    }
}
