<?php

namespace App\View\Components\Finora;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    public function __construct(
        public string $variant = 'primary',
        public string $type = 'button'
    ) {}

    public function classes(): string
    {
        return match ($this->variant) {
            'secondary' => 'bg-gray-200 text-gray-800 hover:bg-gray-300',
            'danger' => 'bg-red-600 text-white hover:bg-red-700',
            'success' => 'bg-green-600 text-white hover:bg-green-700',
            default => 'bg-indigo-600 text-white hover:bg-indigo-700',
        };
    }

    public function render(): View|Closure|string
    {
        return view('components.finora.button');
    }
}