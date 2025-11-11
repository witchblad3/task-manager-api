<?php

namespace App\Services\Task\Action;

use App\Models\Task;
use App\Repositories\Read\Task\TaskReadRepositoryInterface;
use App\Repositories\Write\Task\TaskWriteRepositoryInterface;
use App\Services\Task\Dto\TaskUpdateDto;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig;

class UpdateTaskAction
{
    public function __construct(
        private readonly TaskReadRepositoryInterface $taskReadRepository,
        private readonly TaskWriteRepositoryInterface $taskWriteRepository,
    ) {}

    /**
     * @throws FileIsTooBig
     * @throws FileDoesNotExist
     */
    public function handle(TaskUpdateDto $dto): ?Task
    {
        $task = $this->taskReadRepository->getById($dto->taskId);

        if (! $task) {
            return null;
        }

        $data = array_filter([
            'assignee_id' => $dto->assigneeId,
            'title' => $dto->title,
            'description' => $dto->description,
            'status' => $dto->status?->value,
            'due_date' => $dto->dueDate,
        ], static fn ($value) => !is_null($value));

        $task = $this->taskWriteRepository->update($task, $data);

        if ($dto->attachment) {
            $task->clearMediaCollection('attachments');
            $task->addMedia($dto->attachment)
                ->toMediaCollection('attachments');
        }

        return $task->load('assignee', 'project', 'media');
    }
}
