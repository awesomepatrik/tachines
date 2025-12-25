<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCronFrequenciesTable extends Migration {

	public function up()
	{
		Schema::create('cron_frequencies', function(Blueprint $table) {
			$table->increments('id');
			$table->text('frequency');
			$table->text('cron_text');
			$table->timestamps();
			$table->softDeletes();
		});
	}

	public function down()
	{
		Schema::drop('cron_frequencies');
	}
}