<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateAdvertisementImagesTable extends Migration {

	public function up()
	{
		Schema::create('advertisement_images', function(Blueprint $table) {
			$table->increments('id');
			$table->integer('advertisement_id');
			$table->text('image_url');
			$table->timestamps();
			$table->softDeletes();
		});
	}

	public function down()
	{
		Schema::drop('advertisement_images');
	}
}