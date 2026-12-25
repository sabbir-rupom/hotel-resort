<?php

namespace App\Http\Controllers\Admin\Frontend\Home;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Services\DB\HomeSetupService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ThemeSetupController extends Controller
{
    /**
     * Home page theme choice form
     *
     * @param  Request  $request
     * @return View
     */
    public function index()
    {
        return view('admin.frontend.home-page.theme.index', [
            'pageTitle' => 'Home Page Version',
            'versions' => ['static', 'slider', 'video', 'particles', 'water', 'parallax'],
        ]);
    }

    /**
     * Update home page theme
     *
     * @return RedirectResponse
     */
    public function updateChoice(Request $request)
    {
        $this->validate($request, [
            'version' => 'required|string|in:static,slider,video,particles,water,parallax',
        ]);

        (new HomeSetupService)->updateThemeChoice([
            'theme' => 'one',
            'version' => $request->version,
        ]);

        $notify = [
            ['success', 'Theme version saved successfully'],
        ];

        return back()->withNotify($notify);
    }

    /**
     * Show home page top banner/jumbotron section settings form
     *
     * @return View | RedirectResponse
     */
    public function bannerVersion(string $version, Request $request)
    {
        if ($version === 'slider') {
            $type = $request->type ?? 'home';
            $pageTitle = ucfirst($type).' Sliders';
            $sliders = Slider::where('type', $type)->get();

            return view('admin.frontend.home-page.slider.index', compact('pageTitle', 'sliders', 'type'));
        }

        $viewPath = 'admin.frontend.home-page.theme.'.$version;
        if (view()->exists($viewPath)) {
            return view($viewPath, [
                'pageTitle' => 'Home Page Version',
                'type' => 'home',
            ]);
        }

        $notify = [
            ['error', 'Theme section not found'],
        ];

        return redirect()->route('admin.dashboard')->withNotify($notify);
    }

    /**
     * Update home page top banner/jumbotron section
     *
     * @return RedirectResponse
     */
    public function saveBannerVersion(Request $request, string $version)
    {
        if ($version === 'slider') {
            return redirect()->route('admin.home-page.sliders.index');
        }

        (new HomeSetupService)->updateBannerVersion($request->except('_token'), $version);

        $notify = [
            ['success', 'Theme version saved successfully'],
        ];

        return back()->withNotify($notify);
    }
}
