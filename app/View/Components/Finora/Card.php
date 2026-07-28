<?php

namespace App\View\Components\Finora;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Card extends Component
{
    public function __construct(
        public bool $hover = false,
        public string $padding = 'p-6'
    ) {
    }

    public function classes(): string
    {
        $base = implode(' ', [
            'rounded-2xl',
            'bg-white',
            'border',
            'border-gray-100',
            'shadow-sm',
        ]);

        if ($this->hover) {
            $base .= ' transition-all duration-300 hover:-translate-y-1 hover:shadow-lg';
        }

        return "{$base} {$this->padding}";
    }

    public function render(): View|Closure|string
    {
        return view('components.finora.card');
    }
}