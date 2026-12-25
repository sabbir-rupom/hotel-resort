<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MenuSettings extends Controller
{
    public function index(Request $request)
    {
        $language = getLanguage($request->language);

        $currentMenu = Menu::where('is_main', 1)
            ->where('language', $language->code)
            ->first();

        if (empty($currentMenu)) {
            $currentMenu = Menu::create([
                'language' => $language->code,
                'name' => 'Main Menu '.$language->name,
                'slug' => slugify('Main Menu '.$language->name),
                'is_main' => 1,
                'links' => json_encode([]),
            ]);
        }

        $allPages = Page::where('status', 1)->get();

        // print_r($currentMenu->items); exit;

        return view('admin.frontend.menu-settings.index', [
            'currentMenu' => $currentMenu,
            'menu' => ($currentMenu && $currentMenu->links) ? json_decode($currentMenu->links, true) : [],
            'pages' => $allPages,
            'pageTitle' => 'Drag & Drop Menu Builder',
        ]);
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'items' => 'required',
            'menu_id' => 'required',
        ]);

        $menu = Menu::find($request->menu_id);

        if ($menu) {

            $menu->links = $request->items;
            $menu->save();

            Cache::put('main_menu_'.$menu->language, json_decode($menu->links, true));

            $notify[] = ['success', 'Menu updated successfully'];
        } else {
            $notify[] = ['error', 'Menu not found'];

            return back()->with('status', 'Menu not found');
        }

        return back()->withNotify($notify);
    }
}
