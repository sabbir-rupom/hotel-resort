<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Setting;
use App\Rules\FileTypeValidate;
use App\Services\DB\SettingsService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ThemeController extends Controller
{
    /**
     * Show website footer edit form
     *
     * @return View|Factory
     */
    public function footerInfo()
    {
        return view('admin.frontend.footer-info', [
            'pageTitle' => 'Footer Information',
        ]);
    }

    /**
     * Update website footer
     *
     * @return RedirectResponse
     */
    public function updateFooterInfo(Request $request)
    {
        $request->validate([
            'footer_logo' => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png', 'gif'])],
            'footer_about' => $request->footer_about ? 'string' : '',
            'footer_text' => 'required|string',
        ]);

        $inputs = $request->except(['_token', 'footer_logo']);
        Setting::updateArray($inputs);

        if ($request->hasFile('footer_logo')) {
            try {

                $upload = fileUploader($request->footer_logo, null, null, getSetting('footer_logo'));
                Setting::saveOption('footer_logo', $upload, 'string');
            } catch (\Exception $exp) {
                $notify[] = ['error',  'Couldn\'t upload footer logo: '.$exp->getMessage()];
            }
        }

        $notify[] = ['success', 'Footer information updated successfully'];

        return back()->withNotify($notify);
    }

    public function footerQuickLinks(Request $request)
    {
        $language = $request->language ?? 'en';

        $menu = Menu::firstOrCreate(
            ['slug' => 'quick-link', 'language' => $language],
            ['name' => 'Quick Links', 'links' => json_encode([]), 'is_main' => false]
        );

        return view('admin.frontend.footer-quick-links', [
            'pageTitle' => 'Quick Links',
            'quickLinks' => json_decode((string) $menu->links, true) ?? [],
            'menuId' => $menu->id,
            'language' => $language,
        ]);
    }

    public function addFooterQuickLink(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'url' => 'required|url',
            'language' => 'required|string',
        ]);

        $menu = Menu::firstOrCreate(
            ['slug' => 'quick-link', 'language' => $request->language],
            ['name' => 'Quick Links', 'links' => json_encode([]), 'is_main' => false]
        );

        $menuItems = json_decode((string) $menu->links, true) ?? [];
        array_push($menuItems, [
            'url' => $request->url,
            'title' => $request->title,
            'serial' => intval($request->serial),
        ]);

        usort($menuItems, function ($a, $b) {
            return $a['serial'] <=> $b['serial'];
        });

        $menu->links = json_encode($menuItems);
        $menu->save();

        Cache::put('footer_quick_links_'.$menu->language, $menuItems);

        $notify[] = ['success', 'Footer quick links updated successfully'];

        return back()->withNotify($notify);
    }

    public function updateFooterQuickLinks(Request $request, Menu $menu)
    {
        $request->validate([
            'quick_link' => 'array',
        ]);

        $menuItems = $request->quick_link;
        if (! empty($menuItems)) {
            usort($menuItems, function ($a, $b) {
                return $a['serial'] <=> $b['serial'];
            });
        }

        $menu->links = json_encode($menuItems);
        $menu->save();

        Cache::put('footer_quick_links_'.$menu->language, $menuItems);

        $notify[] = ['success', 'Footer quick links updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Show website preloader edit form
     *
     * @return View|Factory
     */
    public function preloader()
    {
        $pageTitle = 'Frontend Preloader';

        return view('admin.frontend.preloader', compact('pageTitle'));
    }

    /**
     * Update website preloader
     *
     * @return RedirectResponse
     */
    public function preloaderUpdate(Request $request)
    {
        $request->validate([
            'preloader_image' => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png', 'gif'])],
        ]);

        $service = new SettingsService;
        $service->updatePreloaderSettings($request);

        if ($service->errors) {
            return back()->withNotify(array_map(fn ($e) => ['error', $e], $service->errors));
        }

        $notify[] = ['success', 'Preloader updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Show website appearence settings form
     *
     * @return View|Factory
     */
    public function colorAppearence()
    {
        $pageTitle = 'Website Appearence';

        return view('admin.frontend.web-appearence', compact('pageTitle'));
    }

    /**
     * Update website appearence settings
     *
     * @return RedirectResponse
     */
    public function colorAppearenceUpdate(Request $request)
    {
        $inputs = $request->except(['_token', 'color_breadcrumb_overlay_opacity']);
        Setting::updateArray($inputs);

        Setting::saveOption('color_breadcrumb_overlay_opacity', $request->color_breadcrumb_overlay_opacity, 'float');

        $notify[] = ['success', 'Website appearence updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Show website breadcrumb edit form
     *
     * @return View|Factory
     */
    public function breadcrumb()
    {
        $pageTitle = 'Website Breadcrumb';

        return view('admin.frontend.breadcrumb', compact('pageTitle'));
    }

    /**
     * Update website breadcrumb
     *
     * @return RedirectResponse
     */
    public function breadcrumbUpdate(Request $request)
    {
        $request->validate([
            'breadcrumb_image' => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ]);

        $service = new SettingsService;

        $service->updateBreadcrumbSettings($request);

        if ($service->errors) {
            return back()->withNotify(array_map(fn ($e) => ['error', $e], $service->errors));
        }

        $notify[] = ['success', 'Breadcrumb updated successfully'];

        return back()->withNotify($notify);
    }
}
