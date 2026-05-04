<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class TeamController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Team', [
            'members' => User::query()
                ->select('id', 'name', 'email', 'is_active')
                ->withCount('sprintTasks')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
