<?php

namespace App\Services\Task\Action;

use App\Repositories\Read\Task\TaskReadRepositoryInterface;
use App\Models\Task;

class ShowTaskAction
{
    public function __construct(
        private readonly TaskReadRepositoryInterface $taskReadRepository,
    ) {}

    public function handle(int $taskId): ?Task
    {
        return $this->taskReadRepository->getById($taskId);
    }
}
