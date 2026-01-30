<?php

declare(strict_types=1);

namespace App\Core\Interfaces;

use Illuminate\Http\Request;

interface DatatableInterface
{
    public static function columns();

    public function datatables(Request $request);

    public function query(Request $request);
}
