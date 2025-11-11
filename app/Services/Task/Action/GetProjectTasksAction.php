<?php

namespace App\Services\Task\Action;

use App\Repositories\Read\Task\TaskReadRepositoryInterface;
use App\Services\Task\Dto\TaskFilterDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetProjectTasksAction
{
    public function __construct(
        private readonly TaskReadRepositoryInterface $taskReadRepository,
    ) {}

    public function handle(TaskFilterDto $dto): LengthAwarePaginator
    {
        return $this->taskReadRepository->getProjectTasks(
            $dto->projectId,
            $dto->status,
            $dto->assigneeId,
            $dto->dueDate,
        );
    }
}
