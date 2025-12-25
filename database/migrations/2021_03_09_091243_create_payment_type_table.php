<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreatePaymentTypeTable extends Migration {

	public function up()
	{
		Schema::create('payment_type', function(Blueprint $table) {
			$table->increments('id');
			$table->text('name');
			$table->timestamps();
			$table->softDeletes();
		});
	}

	public function down()
	{
		Schema::drop('payment_type');
	}
}