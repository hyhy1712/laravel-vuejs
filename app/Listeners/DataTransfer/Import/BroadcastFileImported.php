<?php

namespace App\Listeners\DataTransfer\Import;

use App\Events\Broadcast\DataTransfer\FileImported;

class BroadcastFileImported
{
    public function handle(object $event): void
    {
        broadcast(new FileImported($event->fileName, $event->userId));
    }
}
