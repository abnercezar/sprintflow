<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SprintTask\StoreSprintTaskRequest;
use App\Http\Requests\SprintTask\UpdateSprintTaskRequest;
use App\Models\SprintTask;
use App\Services\SprintPlanningService;
use Illuminate\Http\JsonResponse;

class SprintTaskController extends Controller
{
    public function __construct(private SprintPlanningService $sprintPlanningService)
    {
    }

    public function store(StoreSprintTaskRequest $request): JsonResponse
    {
        $payload = $request->validated();
        $payload['is_herdado'] = (bool) ($payload['is_herdado'] ?? false);
        $payload['is_extra'] = (bool) ($payload['is_extra'] ?? false);

        $sprintTask = $this->sprintPlanningService->createSprintTask($payload);

        return response()->json($sprintTask, 201);
    }

    public function update(UpdateSprintTaskRequest $request, SprintTask $sprintTask): JsonResponse
    {
        $sprintTask = $this->sprintPlanningService->updateSprintTask($sprintTask, $request->validated());

        return response()->json($sprintTask);
    }

    public function destroy(SprintTask $sprintTask): JsonResponse
    {
        $this->sprintPlanningService->deleteSprintTask($sprintTask);

        return response()->json(status: 204);
    }
}
