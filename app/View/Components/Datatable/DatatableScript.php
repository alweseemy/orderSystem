<?php

namespace App\View\Components\Datatable;

use Illuminate\View\Component;

class DatatableScript extends Component
{
    public $route;
    public $columns;
    public $extraData;

    public function __construct($route, $columns, $extraData = null)
    {
        $this->route = $route;
        $this->columns = $columns;
        $this->extraData = $extraData;
    }

    public function render()
    {
        return view('components.datatable.script');
    }
}
