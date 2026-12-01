<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AdminLayout extends Component
{
    public string $header;

    public function __construct(string $header = 'Admin')
    {
        $this->header = $header;
    }

    public function render(): View|Closure|string
    {
        return view('layouts.admin');
    }
}
