<?php

declare(strict_types=1);

namespace App\View\Components\Datatable;

use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

final class DatatableBody extends Component
{
    public function render(): View
    {
        return view('components.datatable.body');
    }
}
