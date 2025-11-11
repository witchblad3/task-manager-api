<?php

namespace App\Repositories\Read\Task;

use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TaskReadRepositoryInterface
{
    public function getById(int $id): ?Task;

    public function getProjectTasks(
        int $projectId,
        ?string $status,
        ?int $assigneeId,
        ?string $dueDate
    ): LengthAwarePaginator;
}
