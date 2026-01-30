<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Core\Helpers\Firebase\SendFirebaseNotification;
use App\Models\Product;
use App\Models\ProductNotification;
use App\Models\ProductSize;
use Illuminate\Console\Command;

final class SendBackInStockNotificationsCommand extends Command
{
    protected $signature = 'products:send-back-in-stock-notifications';

    protected $description = 'Send notifications to users who subscribed to back-in-stock alerts when products or sizes are available.';

    public function handle(): int
    {
        $pending = ProductNotification::query()->where('is_notified', false)->get();

        foreach ($pending as $subscription) {
            $product = Product::query()->where('status', 1)->find($subscription->product_id);
            if (! $product) {
                continue;
            }

            $inStock = false;
            if (! empty($subscription->size_sku)) {
                $size = ProductSize::query()->where('product_id', $product->id)->where('sku', $subscription->size_sku)->first();
                $inStock = $size !== null && (int) $size->qty > 0;
            } else {
                $inStock = (int) $product->qty > 0;
            }

            if (! $inStock) {
                continue;
            }

            $user = $subscription->user;

            if (! $user) {
                continue;
            }

            if (! empty($user->device_token)) {
                SendFirebaseNotification::sendNotificationToDeviceToken(
                    title: [
                        'ar' => 'متوفر الان',
                        'en' => 'Available now',
                    ][$user->default_lang ?? 'ar'],
                    body: [
                        'ar' => ':product متوفر الان.',
                        'en' => ':product is available now.',
                    ][$user->default_lang ?? 'ar'],
                    device_token: $user->device_token,
                );
            }

            $subscription->update(['is_notified' => true]);
        }

        $this->info('Processed back-in-stock notifications.');

        return self::SUCCESS;
    }
}
