<?php

namespace App\Services\DB;

use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;

class LanguageService
{
    public ?string $error = null;

    protected function sanitizeCode(string $code): ?string
    {
        $code = basename(trim($code));

        return preg_match('/^[a-zA-Z0-9_-]{2,10}$/', $code) ? $code : null;
    }

    public function save(Request $request, ?Language $language = null): bool
    {
        $code = $this->sanitizeCode((string) $request->code);
        if (! $code) {
            $this->error = 'Invalid language code.';

            return false;
        }

        $flagPath = null;
        $flagFile = $request->file('flag') ?? $request->file('image');
        if ($flagFile) {
            $relDir = getFilePath('language');
            $absDir = public_path($relDir);
            File::ensureDirectoryExists($absDir, 0755);

            $flagPath = $relDir.'/'.$code.'.png';
            $size = explode('x', getFileSize('language'));
            ImageManager::gd()->read($flagFile)->resize((int) $size[0], (int) $size[1])->save(public_path($flagPath));

            if ($language && is_string($language->image) && $language->image !== $flagPath) {
                fileManager()->removeFile(public_path($language->image));
            }
        }

        if (empty($language)) {
            $language = new Language;
            $this->createLanguageResource($code);
        }

        $language->name = $request->name;
        $language->code = $code;
        $language->native = $request->native;
        $language->status = isTrue($request->status);
        $makeDefault = isTrue($request->default);
        if ($makeDefault) {
            $language->is_default = 1;
        }
        $language->image = $flagPath ?? ($language->image ?? null);
        $language->save();

        if ($makeDefault) {
            Language::where('id', '!=', $language->id)->update(['is_default' => 0]);
            Cache::forget('language_default');
        }

        Cache::forget('all_languages');

        return true;
    }

    private function createLanguageResource(string $code): bool
    {
        $code = $this->sanitizeCode($code);
        if (! $code) {
            return false;
        }

        $defaultLanguagePath = resource_path('lang/en');
        $newPath = resource_path('lang/'.$code);

        if (! is_file($newPath.'.json')) {
            try {
                if (File::isDirectory($defaultLanguagePath)) {
                    File::ensureDirectoryExists($newPath, 0755);
                    File::copyDirectory($defaultLanguagePath, $newPath);
                } elseif (is_file($defaultLanguagePath.'.json')) {
                    File::copy($defaultLanguagePath.'.json', $newPath.'.json');
                } else {
                    File::put($newPath.'.json', json_encode([]));
                }
            } catch (\Throwable $e) {
                $this->error = $e->getMessage();

                return false;
            }
        }

        return true;
    }

    public function getLanguageResource(string $code): array
    {
        $code = $this->sanitizeCode($code);
        if (! $code) {
            $this->error = 'Invalid language code';

            return [];
        }

        $resourcePath = resource_path('lang/'.$code);
        $result = [];

        try {
            if (File::isDirectory($resourcePath)) {
                $files = File::allFiles($resourcePath);
                foreach ($files as $file) {
                    if (! str_ends_with($file->getFilename(), '.json')) {
                        continue;
                    }

                    $content = File::get($file->getPathname());
                    $result[$file->getFilename()] = json_decode($content, true) ?? [];
                }
            } elseif (is_file($resourcePath.'.json')) {
                $content = File::get($resourcePath.'.json');
                $result[0] = json_decode($content, true) ?? [];
            } else {
                $this->error = 'Language resource not found';
            }
        } catch (\Throwable $e) {
            $this->error = $e->getMessage();

            return [];
        }

        return $result;
    }

    public function saveLanguageResource(array $data, string $code): bool
    {
        $code = $this->sanitizeCode($code);
        if (! $code) {
            $this->error = 'Invalid language code';

            return false;
        }

        $resourceFile = resource_path('lang/'.$code.'.json');

        if (File::exists($resourceFile)) {
            try {
                $langData = json_decode(File::get($resourceFile), true) ?? [];

                foreach ($data as $key => $value) {
                    if (array_key_exists($key, $langData)) {
                        $langData[$key] = $value;
                    }
                }

                ksort($langData);

                File::put($resourceFile, json_encode($langData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
            } catch (\Throwable $e) {
                $this->error = $e->getMessage();

                return false;
            }
        } else {
            $this->error = 'Language '.$code.' resource not found';

            return false;
        }

        return true;
    }

    public function addTranslation(array $inputs): bool
    {
        foreach ($inputs['text_value'] as $key => $value) {
            $safeCode = $this->sanitizeCode((string) $key);
            if (! $safeCode) {
                continue;
            }

            $resourceFile = resource_path('lang/'.$safeCode.'.json');

            if (File::exists($resourceFile)) {
                try {
                    $langData = json_decode(File::get($resourceFile), true) ?? [];

                    if (! array_key_exists($inputs['text_key'], $langData)) {
                        $langData[$inputs['text_key']] = $value;
                        ksort($langData);

                        File::put($resourceFile, json_encode($langData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
                    }
                } catch (\Throwable $e) {
                    $this->error = $e->getMessage();

                    continue;
                }
            } else {
                $this->error = 'Language '.$safeCode.' resource not found';

                continue;
            }
        }

        return $this->error === null;
    }

    public function removeTranslation(string $textKey): bool
    {
        foreach (Language::all() as $lang) {
            $safeCode = $this->sanitizeCode((string) $lang->code);
            if (! $safeCode) {
                continue;
            }

            $resourceFile = resource_path('lang/'.$safeCode.'.json');

            if (File::exists($resourceFile)) {
                try {
                    $langData = json_decode(File::get($resourceFile), true) ?? [];
                    unset($langData[$textKey]);
                    File::put($resourceFile, json_encode($langData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
                } catch (\Throwable $e) {
                    session()->flash('error', $e->getMessage());
                }
            }
        }

        return true;
    }
}
