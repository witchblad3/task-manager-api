<?php

namespace App\Services\Task\Action;

use App\Mail\TaskCreatedMail;
use App\Models\Task;
use App\Repositories\Write\Task\TaskWriteRepositoryInterface;
use App\Services\Task\Dto\TaskStoreDto;
use Illuminate\Support\Facades\Mail;

class StoreTaskAction
{
    public function __construct(
        private readonly TaskWriteRepositoryInterface $taskWriteRepository,
    ) {}

    public function handle(TaskStoreDto $dto): Task
    {
        $task = $this->taskWriteRepository->create([
            'project_id' => $dto->projectId,
            'author_id' => $dto->authorId,
            'assignee_id' => $dto->assigneeId,
            'title' => $dto->title,
            'description' => $dto->description,
            'status' => $dto->status->value,
            'due_date' => $dto->dueDate,
        ]);

        if ($dto->attachment) {
            $task->addMedia($dto->attachment)
                ->toMediaCollection('attachments');
        }

        if ($task->assignee) {
            Mail::to($task->assignee->email)->send(new TaskCreatedMail($task));
        }

        return $task->load('assignee', 'project', 'media');
    }
}
