<?php

namespace App\Repositories\Write\Task;

use App\Models\Task;

interface TaskWriteRepositoryInterface
{
    public function create(array $data): Task;

    public function update(Task $task, array $data): Task;

    public function delete(Task $task): void;
}
