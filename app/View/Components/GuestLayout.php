<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    /**
     * Devolve a vista Blade usada pelo componente de layout para visitantes.
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}
