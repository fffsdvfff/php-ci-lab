<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Assignment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendAssignmentCreatedNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Assignment $assignment
    ) {}

    public function handle(): void
    {
        Log::info('Створено нове навчальне завдання', [
            'assignment_id' => $this->assignment->id,
            'title' => $this->assignment->title,
            'group_id' => $this->assignment->group_id,
        ]);
    }
}
