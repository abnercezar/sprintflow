<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Team\DeleteTeamMemberRequest;
use App\Http\Requests\Team\StoreTeamMemberRequest;
use App\Http\Requests\Team\UpdateTeamMemberStatusRequest;
use App\Models\SprintCapacity;
use App\Models\SprintTask;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeamMemberController extends Controller
{
    public function index(): JsonResponse
    {
        $users = User::query()
            ->select('id', 'name', 'email', 'is_active')
            ->withCount('sprintTasks')
            ->orderBy('name')
            ->get();

        return response()->json($users);
    }

    public function store(StoreTeamMemberRequest $request): JsonResponse
    {
        $payload = $request->validated();
        $user = User::query()->create([
            'name' => $payload['name'],
            'email' => $payload['email'],
            'password' => Hash::make($payload['password'] ?? 'password'),
            'is_active' => true,
        ]);

        return response()->json($user, 201);
    }

    public function updateStatus(UpdateTeamMemberStatusRequest $request, User $user): JsonResponse
    {
        if ((int) auth()->id() === $user->id && ! $request->boolean('is_active')) {
            return response()->json(['message' => 'Nao e permitido desativar o proprio usuario logado.'], 422);
        }

        DB::transaction(function () use ($request, $user): void {
            $isActive = $request->boolean('is_active');

            $user->update(['is_active' => $isActive]);

            if (! $isActive) {
                SprintTask::query()
                    ->where('user_id', $user->id)
                    ->update(['user_id' => null]);

                SprintCapacity::query()
                    ->where('user_id', $user->id)
                    ->delete();
            }
        });

        return response()->json($user->fresh(['sprintTasks']));
    }

    public function destroy(DeleteTeamMemberRequest $request, User $user): JsonResponse
    {
        if ((int) auth()->id() === $user->id) {
            return response()->json(['message' => 'Nao e permitido remover o proprio usuario logado.'], 422);
        }

        DB::transaction(function () use ($request, $user): void {
            if ($request->boolean('move_to_backlog', true)) {
                SprintTask::query()
                    ->where('user_id', $user->id)
                    ->update(['user_id' => null]);
            }

            $user->delete();
        });

        return response()->json(status: 204);
    }
}
