<?php

namespace App\Http\Controllers;

use App\Services\SprintPlanningService;
use Inertia\Inertia;
use Inertia\Response;

class SprintDashboardController extends Controller
{
    public function __construct(private SprintPlanningService $sprintPlanningService)
    {
    }

    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', $this->sprintPlanningService->dashboardPayload());
    }
}
