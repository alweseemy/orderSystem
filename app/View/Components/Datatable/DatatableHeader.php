<?php

declare(strict_types=1);

namespace App\View\Components\Datatable;

use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

final class DatatableHeader extends Component
{
    public function __construct(public string $title, public ?string $addRoute = null) {}

    public function render(): View
    {
        return view('components.datatable.header');
    }
}
