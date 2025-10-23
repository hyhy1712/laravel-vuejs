<?php

namespace App\Events\Broadcast\DataTransfer;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FileExported implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public $fileName, public $filePath, public $userId)
    {

    }

    public function broadcastOn()
    {
        return new PrivateChannel('data.transfer.' . $this->userId);
    }

    public function broadcastAs(): string
    {
        return 'file.exported';
    }

    public function broadcastWith(): array
    {
        return [
            'file_name' => $this->fileName,
            'file_path' => $this->filePath,
        ];
    }
}
