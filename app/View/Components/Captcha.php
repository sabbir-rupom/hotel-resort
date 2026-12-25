<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Captcha extends Component
{
    public $path;

    public $placeholder;

    public function __construct($path = null, $placeholder = false)
    {
        $this->path = $path;
        $this->placeholder = $placeholder;
    }

    public function render(): View|\Closure|string
    {
        if ($this->path) {
            return view($this->path.'.captcha');
        }
        $placeholder = $this->placeholder;

        return view('partials.captcha', compact('placeholder'));
    }
}
