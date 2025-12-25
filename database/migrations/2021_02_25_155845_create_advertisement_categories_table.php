<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateAdvertisementCategoriesTable extends Migration {

	public function up()
	{
		Schema::create('advertisement_categories', function(Blueprint $table) {
			$table->increments('id');
			$table->integer('advertisement_id');
			$table->integer('category_detail_id');
			$table->timestamps();
			$table->softDeletes();
		});
	}

	public function down()
	{
		Schema::drop('advertisement_categories');
	}
}