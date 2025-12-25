<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCategoryDetailTable extends Migration {

	public function up()
	{
		Schema::create('category_detail', function(Blueprint $table) {
			$table->increments('id');
			$table->text('name');
			$table->boolean('status')->default(true);
			$table->timestamps();
			$table->softDeletes();
		});
	}

	public function down()
	{
		Schema::drop('category_detail');
	}
}