<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenuItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ldm_menu_items', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('menu_id')->index();
            $table->integer('parent_id')->index();
            $table->string('name');
            $table->string('menuable_type')->nullable()->index();
            $table->integer('menuable_id')->nullable()->index();
            $table->decimal('display_order', 8, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ldm_menu_items');
    }
}
