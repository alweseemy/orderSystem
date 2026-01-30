<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Artisan;
use Illuminate\Console\Command;

final class TranslateCommand extends Command
{
    protected $signature = 'trans';

    protected $description = 'Translate files existing in lang folder into [ar] lang';

    public function handle(): void
    {
        Artisan::call('translation:sync-missing-translation-keys');
    }
}
