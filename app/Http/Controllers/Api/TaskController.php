<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\TaskIndexRequest;
use App\Http\Requests\Task\TaskStoreRequest;
use App\Http\Requests\Task\TaskUpdateRequest;
use App\Http\Resources\Task\TaskResource;
use App\Services\Task\Action\DestroyTaskAction;
use App\Services\Task\Action\GetProjectTasksAction;
use App\Services\Task\Action\ShowTaskAction;
use App\Services\Task\Action\StoreTaskAction;
use App\Services\Task\Action\UpdateTaskAction;
use App\Services\Task\Dto\TaskFilterDto;
use App\Services\Task\Dto\TaskStoreDto;
use App\Services\Task\Dto\TaskUpdateDto;
use Illuminate\Http\JsonResponse;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig;

class TaskController extends Controller
{
    public function index(
        TaskIndexRequest $request,
        GetProjectTasksAction $action,
    ): JsonResponse {
        $dto = TaskFilterDto::fromRequest($request);
        $tasks = $action->handle($dto);

        return response()->json(
            TaskResource::collection($tasks)->response()->getData(true)
        );
    }

    public function store(
        TaskStoreRequest $request,
        StoreTaskAction $action,
    ): JsonResponse {
        $dto = TaskStoreDto::fromRequest($request);
        $task = $action->handle($dto);

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    }

    public function show(
        int $id,
        ShowTaskAction $action,
    ): JsonResponse {
        $task = $action->handle($id);

        if (! $task) {
            return response()->json([
                'message' => 'Task not found',
            ], 404);
        }

        return (new TaskResource($task))->response();
    }

    /**
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     */
    public function update(
        TaskUpdateRequest $request,
        UpdateTaskAction $action,
    ): JsonResponse {
        $dto = TaskUpdateDto::fromRequest($request);
        $task = $action->handle($dto);

        if (! $task) {
            return response()->json([
                'message' => 'Task not found',
            ], 404);
        }

        return (new TaskResource($task))->response();
    }

    public function destroy(
        int $id,
        DestroyTaskAction $action,
    ): JsonResponse {
        $deleted = $action->run($id);

        if (! $deleted) {
            return response()->json([
                'message' => 'Task not found',
            ], 404);
        }

        return response()->json(null, 204);
    }
}
