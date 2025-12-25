<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreatePaymentPackagesTable extends Migration {

	public function up()
	{
		Schema::create('payment_packages', function(Blueprint $table) {
			$table->increments('id');
			$table->text('name');
			$table->integer('monthly_duration');
			$table->boolean('status');
			$table->timestamps();
			$table->softDeletes();
		});
	}

	public function down()
	{
		Schema::drop('payment_packages');
	}
}