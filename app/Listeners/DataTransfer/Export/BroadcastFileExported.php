<?php

namespace App\Listeners\DataTransfer\Export;

use App\Events\Broadcast\DataTransfer\FileExported;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class BroadcastFileExported
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        broadcast(new FileExported($event->fileName, $event->filePath, $event->userId));
    }
}
