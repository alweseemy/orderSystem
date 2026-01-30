<?php

declare(strict_types=1);

use App\Providers\AppServiceProvider;
use App\Providers\ComponentServiceProvider;
use App\Providers\TelescopeServiceProvider;
use Yajra\DataTables\DataTablesServiceProvider;
use Spatie\Permission\PermissionServiceProvider;

return [
    AppServiceProvider::class,
    TelescopeServiceProvider::class,
    AppServiceProvider::class,
    TelescopeServiceProvider::class,
    PermissionServiceProvider::class,
    ComponentServiceProvider::class,
    DataTablesServiceProvider::class,
];
