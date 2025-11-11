<?php

namespace App\Repositories\Read\Task;

use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskReadRepository implements TaskReadRepositoryInterface
{
    public function getById(int $id): ?Task
    {
        return Task::with(['assignee', 'project', 'media'])->find($id);
    }

    public function getProjectTasks(
        int $projectId,
        ?string $status,
        ?int $assigneeId,
        ?string $dueDate
    ): LengthAwarePaginator {
        $query = Task::query()
            ->where('project_id', $projectId)
            ->with(['assignee', 'project', 'media']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($assigneeId) {
            $query->where('assignee_id', $assigneeId);
        }

        if ($dueDate) {
            $query->whereDate('due_date', $dueDate);
        }

        return $query->paginate(15);
    }
}
