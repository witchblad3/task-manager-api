<?php

namespace App\Services\Task\Dto;

use App\Enum\TaskStatusEnum;
use App\Http\Requests\Task\TaskUpdateRequest;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

class TaskUpdateDto extends Data
{
    public int $taskId;
    public ?int $assigneeId;
    public ?string $title;
    public ?string $description;
    public ?TaskStatusEnum $status;
    public ?string $dueDate;
    public ?UploadedFile $attachment;

    public static function fromRequest(TaskUpdateRequest $request): self
    {
        return self::from([
            'taskId' => $request->getTaskId(),
            'assigneeId' => $request->getAssigneeId(),
            'title' => $request->getTitle(),
            'description'=> $request->getDescription(),
            'status' => $request->getStatus()
                ? TaskStatusEnum::from($request->getStatus())
                : null,
            'dueDate' => $request->getDueDate(),
            'attachment' => $request->getAttachment(),
        ]);
    }
}
