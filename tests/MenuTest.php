<?php

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;
use PHPUnit\Framework\TestCase;
use RapidWeb\LaravelDynamicMenu\Models\Menu;
use RapidWeb\LaravelDynamicMenu\Models\MenuItem;

class MenuTest extends TestCase
{
    public function testItemsCanBeAddedWithoutAMenuableAndAreOrderedAutomatically()
    {
        $menu = $this->newMenu();

        $first = $menu->add('First');
        $second = $menu->add('Second');
        $nested = $first->add('Nested');

        $this->assertSame('', $first->url());
        $this->assertSame(1.0, $first->display_order);
        $this->assertSame(2.0, $second->display_order);
        $this->assertSame($first->id, $nested->parent_id);
        $this->assertSame(1.0, $nested->display_order);
        $this->assertSame(['First', 'Second'], $menu->fresh()->menuItems->pluck('name')->all());
    }

    public function testExplicitOrderingAndClear()
    {
        $menu = $this->newMenu();

        $item = $menu->add('First', null, 0, 0.5);

        $this->assertSame(0.5, $item->display_order);
        $menu->clear();
        $this->assertSame(0, MenuItem::query()->count());
    }

    private function newMenu()
    {
        $capsule = new Capsule();
        $capsule->addConnection([
            'driver' => 'sqlite',
            'database' => ':memory:',
        ]);
        $capsule->setAsGlobal();
        $capsule->bootEloquent();

        $capsule->schema()->create('ldm_menus', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->timestamps();
        });
        $capsule->schema()->create('ldm_menu_items', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('menu_id')->index();
            $table->integer('parent_id')->index();
            $table->string('name');
            $table->string('menuable_type')->nullable()->index();
            $table->integer('menuable_id')->nullable()->index();
            $table->decimal('display_order', 8, 2)->default(0);
            $table->timestamps();
        });

        $menu = new Menu();
        $menu->name = 'Main';
        $menu->save();

        return $menu;
    }
}
