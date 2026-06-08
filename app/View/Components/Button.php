<?php
// File: app/View/Components/Button.php

namespace App\View\Components;

use Illuminate\View\Component;

class Button extends Component
{
    public function __construct(
        public string  $variant = 'primary',
        public ?string $href    = null,
        public string  $type    = 'button',
    ) {}

    public function render()
    {
        return view('components.button');
    }
}
