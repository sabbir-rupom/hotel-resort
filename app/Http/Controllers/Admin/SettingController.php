<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Rules\FileTypeValidate;
use App\Services\DB\SettingsService;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Object of Service class
     *
     * @var SettingsService
     */
    public $service;

    public function __construct()
    {
        $this->service = new SettingsService;
    }

    /**
     * Show business settings information form
     *
     * @return View|Factory
     */
    public function index()
    {
        $pageTitle = 'Business Information';

        return view('admin.setting.index', compact('pageTitle'));
    }

    /**
     * Update business settings
     *
     * @return RedirectResponse
     */
    public function businessInfoUpdate(Request $request)
    {
        $inputs = $request->except('_token');
        Setting::updateArray($inputs);
        $notify[] = ['success', 'Business information updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Show application configuration settings form
     *
     * @return View|Factory
     */
    public function systemConfiguration()
    {
        $pageTitle = 'System Configuration';

        return view('admin.setting.configuration', compact('pageTitle'));
    }

    /**
     * Update application configuration
     *
     * @return RedirectResponse
     */
    public function systemConfigurationSubmit(Request $request)
    {
        $this->service->updateSystemConfiguration($request->except('_token'));

        $notify[] = ['success', 'System configuration updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Show Logo & Icon Update Form
     *
     * @return View|Factory
     */
    public function logoIcon()
    {
        $pageTitle = 'Logo & Favicon';

        return view('admin.setting.logo-icon', compact('pageTitle'));
    }

    /**
     * Update logo & favicon
     *
     * @return RedirectResponse
     */
    public function logoIconUpdate(Request $request)
    {
        $request->validate([
            'logo' => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'logo_dark' => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'favicon' => ['image', new FileTypeValidate(['png'])],
        ]);

        $this->service->updateLogoSettings($request);

        if ($this->service->errors) {

            return back()->withNotify($this->_errorNotify());
        }

        $notify[] = ['success', 'Logo & favicon updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Show currency settings form
     *
     * @return View|Factory
     */
    public function currency()
    {
        $pageTitle = 'Currency';

        return view('admin.setting.currency', compact('pageTitle'));
    }

    /**
     * Update currency settings
     *
     * @return RedirectResponse
     */
    public function currencyUpdate(Request $request)
    {
        $inputs = $request->except(['_token', 'cur_base_rate']);
        Setting::updateArray($inputs);

        Setting::saveOption('cur_base_rate', $request->cur_base_rate, 'float');

        $notify[] = ['success', 'Currency updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Download attachments
     *
     * @param  string  $fileHash
     * @return false|int|string
     */
    public function downloadAttachment($fileHash)
    {
        try {
            $filePath = decrypt($fileHash);
        } catch (DecryptException) {
            abort(404);
        }

        $realUploads = realpath(public_path('uploads'));
        $resolved = realpath(str_starts_with((string) $filePath, DIRECTORY_SEPARATOR) || preg_match('/^[a-zA-Z]:[\\\\\/]/', (string) $filePath)
            ? (string) $filePath
            : public_path((string) $filePath));

        if (! $resolved || ! $realUploads || ! str_starts_with($resolved, $realUploads) || ! is_file($resolved)) {
            abort(404);
        }

        $extension = pathinfo($resolved, PATHINFO_EXTENSION);
        $title = slug(gs()->site_name ?? 'hotel').'-attachment.'.$extension;

        return response()->download($resolved, $title);
    }

    /**
     * Prepare service error notification array
     */
    private function _errorNotify(): array
    {
        $notify = [];
        foreach ($this->service->errors as $value) {
            $notify[] = ['error', $value];
        }

        return $notify;
    }
}
