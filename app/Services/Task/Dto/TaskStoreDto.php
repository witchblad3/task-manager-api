<?php

namespace App\Services\Task\Dto;

use App\Enum\TaskStatusEnum;
use App\Http\Requests\Task\TaskStoreRequest;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

class TaskStoreDto extends Data
{
    public int $projectId;
    public int $authorId;
    public ?int $assigneeId;
    public string $title;
    public ?string $description;
    public TaskStatusEnum $status;
    public ?string $dueDate;
    public ?UploadedFile $attachment;

    public static function fromRequest(TaskStoreRequest $request): self
    {
        return self::from([
            'projectId' => $request->getProjectId(),
            'authorId' => $request->getAuthorId(),
            'assigneeId' => $request->getAssigneeId(),
            'title' => $request->getTitle(),
            'description' => $request->getDescription(),
            'status' => TaskStatusEnum::from($request->getStatus() ?? 'planned'),
            'dueDate' => $request->getDueDate(),
            'attachment' => $request->getAttachment(),
        ]);
    }
}
