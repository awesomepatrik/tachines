<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateAdvertisementDetailsTable extends Migration {

	public function up()
	{
		Schema::create('advertisement_details', function(Blueprint $table) {
			$table->increments('id');
			$table->integer('advertisement_id');
			$table->integer('category_detail_id');
			$table->text('label')->nullable();
			$table->text('value')->nullable();
			$table->timestamps();
			$table->softDeletes();
		});
	}

	public function down()
	{
		Schema::drop('advertisement_details');
	}
}