<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use stdClass;

class Setting extends Model
{
    protected $fillable = [
        'name',
        'value',
        'data_type',
    ];

    public static function getAll()
    {
        return Cache::remember('settings', 1200, function () {
            $options = new stdClass;
            foreach (Setting::get() as $data) {
                $options->{$data->name} = dataConvert($data);
            }

            return $options;
        });
    }

    /**
     * Get Site Meta Value by Key
     *
     * @param  any  $default
     * @return string|array|null
     */
    public static function getOption(string $key, $default = null)
    {
        $data = Cache::remember("setting_{$key}", 1200, function () use ($key) {
            $option = Setting::where('name', $key)->first();

            return $option ? dataConvert($option) : null;
        });

        if (($data === null || $data === '') && ! is_null($default)) {
            return $default;
        }

        return $data;
    }

    /**
     * Update Site Meta Values by Array of Keys
     *
     * @param  array  $info
     * @return void
     */
    public static function updateArray(array $inputs)
    {

        foreach ($inputs as $key => $value) {
            if (is_array($value)) {
                $value = implode(',', $value);
            }

            $trimmed = is_string($value) ? trim($value) : $value;
            Setting::updateOrCreate(['name' => $key], ['value' => $trimmed]);
            Cache::put('setting_'.$key, $trimmed, 1200);
        }

        Cache::forget('settings');

        return true;
    }

    /**
     * Save Site Meta Value by Key
     *
     * @param  bool  $isFile
     * @param  string  $label
     * @return Setting
     */
    public static function saveOption(string $key, ?string $value = null, string $type = 'string')
    {
        $option = Setting::updateOrCreate([
            'name' => $key,
        ], [
            'value' => $value,
            'data_type' => $type,
        ]);

        Cache::forget('settings');

        Cache::put('setting_'.$key, $value, 1200);

        return $option;
    }
}
