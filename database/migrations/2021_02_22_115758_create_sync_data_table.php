<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSyncDataTable extends Migration {

	public function up()
	{
		Schema::create('sync_data', function(Blueprint $table) {
			$table->increments('id');
			$table->integer('user_id');
			$table->string('sync_url');
			$table->text('frequency')->nullable();
			$table->timestamps();
			$table->softDeletes();
		});
	}

	public function down()
	{
		Schema::drop('sync_data');
	}
}