<?php

namespace App\View\Components\Finora;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Badge extends Component
{
    public function __construct(
        public string $variant = 'default'
    ) {
    }

    public function classes(): string
    {
        return match ($this->variant) {

            'income' =>
                'bg-green-100 text-green-700',

            'expense' =>
                'bg-red-100 text-red-700',

            'saving' =>
                'bg-blue-100 text-blue-700',

            'active' =>
                'bg-emerald-100 text-emerald-700',

            'inactive' =>
                'bg-gray-100 text-gray-700',

            default =>
                'bg-slate-100 text-slate-700',
        };
    }

    public function render(): View|Closure|string
    {
        return view('components.finora.badge');
    }
}