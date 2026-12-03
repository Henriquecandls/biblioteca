<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Devolve a vista Blade usada pelo componente de layout da aplicação.
     */
    public function render(): View
    {
        return view('layouts.app');
    }
}
