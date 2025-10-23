<?php

namespace App\Providers;

use App\Events\DataTransfer\FileExported;
use App\Events\DataTransfer\FileImported;
use App\Listeners\DataTransfer\Export\BroadcastFileExported;
use App\Listeners\DataTransfer\Export\SendEmailFileExported;
use App\Listeners\DataTransfer\Import\BroadcastFileImported;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\Order\OrderCreated as OrderCreatedEvent;
use App\Events\Order\OrderZeroPriceCreated;
use App\Listeners\Order\GenerateCodeAndUpdateOrderZeroPrice;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        OrderCreatedEvent::class => [
        ],
        FileExported::class => [
            BroadcastFileExported::class,
            SendEmailFileExported::class
        ],
        FileImported::class => [
            BroadcastFileImported::class
        ],
        OrderZeroPriceCreated::class => [
            GenerateCodeAndUpdateOrderZeroPrice::class
        ]
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
