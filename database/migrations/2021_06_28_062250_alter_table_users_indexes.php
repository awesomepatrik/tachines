<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AlterTableUsersIndexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        DB::statement('ALTER TABLE users ADD FULLTEXT users_last_name_index(last_name)');
        DB::statement('ALTER TABLE users ADD FULLTEXT users_first_name_index(first_name)');
        DB::statement('ALTER TABLE users ADD FULLTEXT users_slug_index(slug)');
        Schema::table('users', function (Blueprint $table) {
            $table->index('country_id');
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
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_last_name_index');
            $table->dropIndex('users_first_name_index');
            $table->dropIndex('users_slug_index');
            $table->dropIndex('users_country_id_index');
        });
    }
}
