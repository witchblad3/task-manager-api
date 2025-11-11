<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class TaskIndexRequest extends FormRequest
{
    private const STATUS = 'status';
    private const ASSIGNEE_ID = 'assignee_id';
    private const DUE_DATE = 'due_date';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            self::STATUS => [
                'nullable',
                'in:planned,in_progress,done',
            ],
            self::ASSIGNEE_ID => [
                'nullable',
                'integer',
                'exists:users,id',
            ],
            self::DUE_DATE => [
                'nullable',
                'date',
            ],
        ];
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

    public function getProjectId(): int
    {
        return (int) $this->route('project_id');
    }
}
