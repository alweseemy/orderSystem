<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 3:05 PM
 */
namespace App\Providers;
use App\Models\Order;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        parent::boot();

        Route::bind('order', function ($value) {
            $userId = request()->user()?->id;

            return Order::query()
                ->whereKey($value)
                ->where('user_id', $userId)
                ->firstOrFail();
        });
    }
}
