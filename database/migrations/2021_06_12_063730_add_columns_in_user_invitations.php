<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsInUserInvitations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_invitations', function (Blueprint $table) {
            //
            $table->integer('lbb_user_id')->nullable()->after('temporary_password');
            $table->integer('lbb_dealer_id')->nullable()->after('lbb_user_id');
            $table->renameColumn('password_changed','activated');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_invitations', function (Blueprint $table) {
            //
            $table->dropColumn('lbb_user_id');
            $table->dropColumn('lbb_dealer_id');
            $table->renameColumn('activated','password_changed');
        });
    }
}
