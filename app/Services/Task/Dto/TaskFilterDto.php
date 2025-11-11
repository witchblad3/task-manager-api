<?php

namespace App\Services\Task\Dto;

use App\Http\Requests\Task\TaskIndexRequest;
use Spatie\LaravelData\Data;

class TaskFilterDto extends Data
{
    public int $projectId;
    public ?string $status;
    public ?int $assigneeId;
    public ?string $dueDate;

    public static function fromRequest(TaskIndexRequest $request): self
    {
        return self::from([
            'projectId' => $request->getProjectId(),
            'status' => $request->getStatus(),
            'assigneeId' => $request->getAssigneeId(),
            'dueDate' => $request->getDueDate(),
        ]);
    }
}
