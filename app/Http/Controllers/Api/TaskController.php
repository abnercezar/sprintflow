<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Services\SprintPlanningService;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function __construct(private SprintPlanningService $sprintPlanningService)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json($this->sprintPlanningService->listTasks());
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = $this->sprintPlanningService->createTask($request->validated());

        return response()->json($task, 201);
    }
}
