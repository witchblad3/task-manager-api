<?php

namespace App\Services\Task\Action;

use App\Repositories\Read\Task\TaskReadRepositoryInterface;
use App\Repositories\Write\Task\TaskWriteRepositoryInterface;

class DestroyTaskAction
{
    public function __construct(
        private readonly TaskReadRepositoryInterface $taskReadRepository,
        private readonly TaskWriteRepositoryInterface $taskWriteRepository,
    ) {}

    public function run(int $taskId): bool
    {
        $task = $this->taskReadRepository->getById($taskId);

        if (! $task) {
            return false;
        }

        $this->taskWriteRepository->delete($task);

        return true;
    }
}
