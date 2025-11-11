<?php

namespace App\Repositories\Write\Task;

use App\Models\Task;

class TaskWriteRepository implements TaskWriteRepositoryInterface
{
    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);

        return $task;
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }
}
