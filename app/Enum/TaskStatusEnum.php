<?php

namespace App\Enum;

enum TaskStatusEnum: string
{
    case PLANNED = 'planned';
    case IN_PROGRESS = 'in_progress';
    case DONE = 'done';
}
