<?php

namespace App\View\Components\Finora;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Input extends Component
{
    public function __construct(
        public string $type = 'text',
        public ?string $label = null,
        public ?string $name = null
    ) {
    }

    public function render(): View|Closure|string
    {
        return view('components.finora.input');
    }
}