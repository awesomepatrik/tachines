<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesRepresentativeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_representative', function (Blueprint $table) {
            $table->id();
            $table->integer('dealer_id');
            $table->boolean('is_standard')->default(true);
            $table->string('name', 255)->nullable();
			$table->string('email');
            $table->text('phone')->nullable();
            $table->text('mobile_no')->nullable();
            $table->text('cvr_no')->nullable();
            $table->text('corporation')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sales_representative');
    }
}
