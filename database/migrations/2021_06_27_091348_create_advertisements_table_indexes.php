<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateAdvertisementsTableIndexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
//        DB::statement('ALTER TABLE advertisements ADD FULLTEXT advertisements_description_index(description)');

        Schema::table('advertisements', function (Blueprint $table) {

            $table->string('year',255)->change();
            $table->string('mileage', 255)->change();
            $table->string('model', 255)->change();
            $table->string('stelnr', 255)->change();
            $table->string('refnr', 255)->change();
            $table->string('aksel', 255)->change();
            $table->string('price', 255)->change();
            $table->string('slug', 255)->change();

            $table->index('category_id');
            $table->index('brand_id');
            $table->index('opbygning');
            $table->index('year');
            $table->index('mileage');
            $table->index('model');
            $table->index('stelnr');
            $table->index('refnr');
            $table->index('price');
            $table->index('slug');
            $table->index('paid');
            $table->index('auto');
            $table->index('ad_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('advertisements', function (Blueprint $table) {

            $table->text('year')->change();
            $table->text('mileage')->change();
            $table->text('model')->change();
            $table->text('stelnr')->change();
            $table->text('refnr')->change();
            $table->text('aksel')->change();
            $table->text('price')->change();
            $table->text('slug')->change();

            $table->dropIndex('advertisements_category_id_index');
            $table->dropIndex('advertisements_brand_id_index');
            $table->dropIndex('advertisements_opbygning_index');
            $table->dropIndex('advertisements_year_index');
            $table->dropIndex('advertisements_mileage_index');
            $table->dropIndex('advertisements_model_index');
            $table->dropIndex('advertisements_stelnr_index');
            $table->dropIndex('advertisements_refnr_index');
            $table->dropIndex('advertisements_price_index');
            $table->dropIndex('advertisements_slug_index');
            $table->dropIndex('advertisements_paid_index');
            $table->dropIndex('advertisements_auto_index');
            $table->dropIndex('advertisements_ad_type_index');
//            $table->dropIndex('advertisements_description_index');
        });
    }
}
