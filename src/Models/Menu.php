<?php

namespace RapidWeb\LaravelDynamicMenu\Models;

use Illuminate\Database\Eloquent\Model;
use RapidWeb\LaravelDynamicMenu\Interfaces\Menuable;

class Menu extends Model
{
    protected $table = 'ldm_menus';
    protected $with = ['menuItems'];

    private $renderOptions = [];

    public function allMenuItems()
    {
        return $this->hasMany(MenuItem::class)->orderBy('display_order')->orderBy('id');
    }

    public function menuItems()
    {
        return $this->allMenuItems()->where('parent_id', 0)->with('menuItems');
    }

    public function add(string $name, Menuable $menuable = null, int $parent_id = 0, $display_order = null)
    {
        $menuItem = new MenuItem();
        $menuItem->menu_id = $this->id;
        $menuItem->parent_id = $parent_id;
        $menuItem->name = $name;
        $menuItem->display_order = $display_order === null
            ? ((float) $this->allMenuItems()->where('parent_id', $parent_id)->max('display_order')) + 1
            : $display_order;

        if ($menuable) {
            $menuItem->menuable_id = $menuable->id;
            $menuItem->menuable_type = get_class($menuable);
        }

        $menuItem->save();

        return $menuItem;
    }

    public function clear()
    {
        foreach ($this->allMenuItems as $menuItem) {
            $menuItem->delete();
        }
    }
}
