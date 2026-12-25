<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SystemController extends Controller
{
    public function optimize()
    {
        $pageTitle = 'Clear System Cache';

        return view('admin.system.optimize', compact('pageTitle'));
    }

    public function optimizeClear()
    {
        Artisan::call('optimize:clear');
        $notify[] = ['success', 'Cache cleared successfully'];

        return back()->withNotify($notify);
    }

    public function systemServerInfo()
    {
        $currentPHP = phpversion();
        $pageTitle = 'Server Information';
        $allowedKeys = [
            'SERVER_SOFTWARE',
            'SERVER_NAME',
            'SERVER_ADDR',
            'SERVER_PORT',
            'SERVER_PROTOCOL',
            'REQUEST_SCHEME',
            'HTTP_HOST',
            'DOCUMENT_ROOT',
            'GATEWAY_INTERFACE',
        ];
        $serverDetails = array_intersect_key($_SERVER, array_flip($allowedKeys));

        return view('admin.system.server', compact('pageTitle', 'currentPHP', 'serverDetails'));
    }

    public function customCss()
    {
        $pageTitle = 'Custom CSS';
        $file_content = @file_get_contents(public_path('uploads/custom.css'));

        return view('admin.system.custom_css', compact('pageTitle', 'file_content'));
    }

    public function customCssSubmit(Request $request)
    {
        $dir = public_path('uploads');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $file = $dir.'/custom.css';
        file_put_contents($file, (string) ($request->css ?? ''));
        $notify[] = ['success', 'CSS updated successfully'];

        return back()->withNotify($notify);
    }

    public function cookie()
    {
        $pageTitle = 'GDPR Cookie';

        return view('admin.system.cookie', compact('pageTitle'));
    }

    public function cookieSubmit(Request $request)
    {

        $request->validate([
            'cookie_short_desc' => 'required',
            'cookie_description' => 'required',
        ]);

        Setting::updateArray([
            'cookie_short_desc' => $request->cookie_short_desc,
            'cookie_description' => $request->cookie_description,
            'cookie_status' => $request->cookie_status ? 1 : 0,
        ]);

        $notify[] = ['success', 'Cookie policy updated successfully'];

        return back()->withNotify($notify);
    }

    public function maintenanceMode()
    {
        $pageTitle = 'Maintenance Mode';

        return view('admin.system.maintenance', compact('pageTitle'));
    }

    public function maintenanceModeSubmit(Request $request)
    {
        $request->validate([
            'description' => 'required',
        ]);

        Setting::updateArray([
            'maintenance_description' => $request->description,
            'maintenance_mode' => $request->status ? 1 : 0,
        ]);

        $notify[] = ['success', 'Maintenance mode updated successfully'];

        return back()->withNotify($notify);
    }
}
