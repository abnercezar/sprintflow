<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sprint\StoreSprintRequest;
use App\Http\Requests\Sprint\UpdateSprintCapacitiesRequest;
use App\Models\Sprint;
use App\Services\SprintPlanningService;
use Illuminate\Http\JsonResponse;

class SprintController extends Controller
{
    public function __construct(private SprintPlanningService $sprintPlanningService)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json($this->sprintPlanningService->listSprints());
    }

    public function store(StoreSprintRequest $request): JsonResponse
    {
        $sprint = $this->sprintPlanningService->createSprint($request->validated());

        return response()->json($sprint, 201);
    }

    public function show(Sprint $sprint): JsonResponse
    {
        return response()->json($this->sprintPlanningService->sprintDetails($sprint));
    }

    public function updateCapacities(UpdateSprintCapacitiesRequest $request, Sprint $sprint): JsonResponse
    {
        $this->sprintPlanningService->updateSprintCapacities($sprint, $request->validated('capacities'));

        return response()->json($this->sprintPlanningService->sprintDetails($sprint));
    }
}
