<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Layout untuk halaman yang memerlukan login (sidebar).
     */
    public function render(): View
    {
        return view('layouts.app');
    }
}
