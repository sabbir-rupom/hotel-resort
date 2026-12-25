<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use stdClass;

class HomeSetting extends Model
{
    protected $fillable = [
        'name',
        'value',
        'data_type',
    ];

    public static function getAll()
    {
        return Cache::remember('home_settings', 1200, function () {
            $options = new stdClass;
            foreach (self::get() as $data) {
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
        $data = Cache::remember("home_{$key}", 1200, function () use ($key) {
            $option = self::where('name', $key)->first();

            return isset($option->value) ? dataConvert($option) : null;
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
     * @return bool
     */
    public static function updateArray(array $inputs, $type = null)
    {

        foreach ($inputs as $key => $value) {
            if (is_array($value)) {
                $value = implode(',', $value);
            }

            $trimmed = is_string($value) ? trim($value) : $value;
            self::updateOrCreate(['name' => $key], ['value' => $trimmed]);
            Cache::put('home_'.$key, $trimmed, 1200);
        }

        Cache::forget('home_settings');

        return true;
    }

    /**
     * Save Site Meta Value by Key
     *
     * @return HomeSetting
     */
    public static function saveOption(string $key, ?string $value = null, string $type = 'string')
    {
        $option = self::updateOrCreate([
            'name' => $key,
        ], [
            'value' => $value,
            'data_type' => $type,
        ]);

        Cache::forget('home_settings');

        Cache::put('home_'.$key, dataConvert($option), 1200);

        return $option;
    }
}
