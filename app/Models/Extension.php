<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Extension extends Model
{
    use SoftDeletes;

    protected $casts = [
        'shortcode' => 'object',
    ];

    public function generateScript(): string
    {
        $script = (string) ($this->script ?? '');
        if (! is_iterable($this->shortcode)) {
            return $script;
        }

        foreach ($this->shortcode as $key => $item) {
            $value = is_object($item) ? ($item->value ?? '') : (is_array($item) ? ($item['value'] ?? '') : '');
            $script = str_replace('{{'.$key.'}}', (string) $value, $script);
        }

        return $script;
    }
}
