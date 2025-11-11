<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class TaskUpdateRequest extends FormRequest
{
    private const TITLE = 'title';
    private const DESCRIPTION = 'description';
    private const STATUS = 'status';
    private const ASSIGNEE_ID = 'assignee_id';
    private const DUE_DATE = 'due_date';
    private const ATTACHMENT = 'attachment';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            self::TITLE => [
                'sometimes',
                'string',
                'max:255',
            ],
            self::DESCRIPTION => [
                'sometimes',
                'nullable',
                'string',
            ],
            self::STATUS => [
                'sometimes',
                'in:planned,in_progress,done',
            ],
            self::ASSIGNEE_ID => [
                'sometimes',
                'nullable',
                'integer',
                'exists:users,id',
            ],
            self::DUE_DATE => [
                'sometimes',
                'nullable',
                'date',
            ],
            self::ATTACHMENT => [
                'sometimes',
                'nullable',
                'file',
                'max:10240',
            ],
        ];
    }

    public function getTitle(): ?string
    {
        return $this->get(self::TITLE);
    }

    public function getDescription(): ?string
    {
        return $this->get(self::DESCRIPTION);
    }

    public function getStatus(): ?string
    {
        return $this->get(self::STATUS);
    }

    public function getAssigneeId(): ?int
    {
        return $this->get(self::ASSIGNEE_ID);
    }

    public function getDueDate(): ?string
    {
        return $this->get(self::DUE_DATE);
    }

    public function getAttachment()
    {
        return $this->file(self::ATTACHMENT);
    }

    public function getTaskId(): int
    {
        return (int) $this->route('id');
    }
}
