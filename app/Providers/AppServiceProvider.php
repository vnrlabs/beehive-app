<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use VnrLabs\Beehive\PlatformAuditDatabase\DatabaseAuditRecorder;
use VnrLabs\Beehive\PlatformContracts\AuditRecorder;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AuditRecorder::class, DatabaseAuditRecorder::class);
    }
}
