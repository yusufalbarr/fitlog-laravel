<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    /**
     * Layout untuk halaman tamu (login, registrasi, reset password).
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}
