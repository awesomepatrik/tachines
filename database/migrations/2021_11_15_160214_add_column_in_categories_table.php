<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('categories', 'alias'))
        {
            Schema::table('categories', function (Blueprint $table) {
                //
                $table->string('alias',255)->nullable()->after('name');
            });
        }

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('categories', 'alias')){
            Schema::table('categories', function (Blueprint $table) {
                //
                $table->dropColumn('alias');
            });
        }

    }
}
