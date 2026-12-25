<?php

namespace App\Services\DB;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;

class SettingsService
{
    public function __construct(public array $errors = [], public $model = new Setting) {}

    public function updateSystemConfiguration(array $input): bool
    {
        $configKeys = ['registration', 'force_ssl', 'agree', 'secure_password', 'ev', 'en', 'sv', 'sn'];
        foreach ($configKeys as $key) {
            $key = trim($key);
            if (array_key_exists($key, $input)) {
                Setting::saveOption($key, isTrue($input[$key]) ? '1' : '0', 'bool');
            } else {
                Setting::saveOption($key, '0', 'bool');
            }
        }

        return true;
    }

    public function updateLogoSettings(Request $request): bool
    {
        $path = public_path(getFilePath('logoIcon'));
        File::ensureDirectoryExists($path, 0755);

        if ($request->hasFile('logo')) {
            try {
                ImageManager::gd()->read($request->logo)->save($path.'/logo.png');
            } catch (\Throwable $exp) {
                $this->errors[] = 'Couldn\'t upload the logo: '.$exp->getMessage();
            }
        }

        if ($request->hasFile('logo_dark')) {
            try {
                ImageManager::gd()->read($request->logo_dark)->save($path.'/logo_dark.png');
            } catch (\Throwable $exp) {
                $this->errors[] = 'Couldn\'t upload the dark logo: '.$exp->getMessage();
            }
        }

        if ($request->hasFile('favicon')) {
            try {
                $size = explode('x', getFileSize('favicon'));
                ImageManager::gd()->read($request->favicon)->resize((int) $size[0], (int) $size[1])->save($path.'/favicon.png');
            } catch (\Throwable $exp) {
                $this->errors[] = 'Couldn\'t upload the favicon: '.$exp->getMessage();
            }
        }

        return true;
    }

    public function updateEmailSettings(Request $request): bool
    {
        if ($request->email_method == 'php') {
            Setting::saveOption('mail_config', json_encode(['name' => 'php']), 'json');
        } elseif ($request->email_method == 'smtp') {
            $data = $request->merge(['name' => 'smtp'])->only('name', 'host', 'port', 'enc', 'username', 'password', 'driver');
            Setting::saveOption('mail_config', json_encode($data), 'json');
        } elseif ($request->email_method == 'sendgrid') {
            $data = $request->merge(['name' => 'sendgrid'])->only('name', 'appkey');
            Setting::saveOption('mail_config', json_encode($data), 'json');
        } elseif ($request->email_method == 'mailjet') {
            $data = $request->merge(['name' => 'mailjet'])->only('name', 'public_key', 'secret_key');
            Setting::saveOption('mail_config', json_encode($data), 'json');
        }

        return true;
    }

    public function updatePreloaderSettings(Request $request): bool
    {
        Setting::saveOption('preloader_status', isTrue($request->preloader_status) ? '1' : '0', 'bool');
        if ($request->hasFile('preloader_image')) {
            try {
                $path = rtrim(getFilePath('logoIcon'), '/');
                File::ensureDirectoryExists(public_path($path), 0755);

                $request->preloader_image->move(public_path($path), 'preloader.gif');
                Setting::saveOption('preloader_image', $path.'/preloader.gif', 'string');
            } catch (\Throwable $exp) {
                $this->errors[] = 'Couldn\'t upload the preloader: '.$exp->getMessage();
            }
        }

        return true;
    }

    public function updateBreadcrumbSettings(Request $request): bool
    {
        if ($request->hasFile('breadcrumb_image')) {
            try {
                File::ensureDirectoryExists(public_path('uploads'), 0755);
                $request->breadcrumb_image->move(public_path('uploads'), 'breadcrumb.png');
            } catch (\Throwable $exp) {
                $this->errors[] = 'Couldn\'t upload the breadcrumb image: '.$exp->getMessage();
            }
        }

        return true;
    }
}
