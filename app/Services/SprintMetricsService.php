<?php

namespace App\Services;

use App\Models\Sprint;
use App\Models\SprintTask;
use App\Models\User;
use Illuminate\Support\Collection;

class SprintMetricsService
{
    /**
     * @param  Collection<int, SprintTask>  $sprintTasks
     * @return array<string, mixed>
     */
    public function calculate(Sprint $sprint, Collection $sprintTasks, Collection $users): array
    {
        $distributedHours = (int) $sprintTasks->sum('hours');
        $availableHours = (int) max(0, $sprint->total_hours - $distributedHours);
        $pendingHours = (int) $sprintTasks->whereNull('user_id')->sum('hours');
        $defaultUserCapacity = $this->resolveUserCapacity($sprint, $users);
        $capacityMap = $sprint->capacities
            ->mapWithKeys(fn ($capacity): array => [(int) $capacity->user_id => (int) $capacity->capacity_hours]);

        $usersSummary = $users->map(function (User $user) use ($sprintTasks, $capacityMap, $defaultUserCapacity): array {
            $tasksForUser = $sprintTasks->where('user_id', $user->id)->values();
            $usedHours = (int) $tasksForUser->sum('hours');
            $capacity = (int) ($capacityMap->get($user->id) ?? $defaultUserCapacity);

            return [
                'id' => $user->id,
                'name' => $user->name,
                'capacity' => $capacity,
                'used_hours' => $usedHours,
                'balance' => $capacity - $usedHours,
                'status' => $this->resolveStatus($usedHours, $capacity),
                'tasks' => [
                    'herdadas' => $tasksForUser->where('is_herdado', true)->values()->map(fn (SprintTask $item): array => $this->serializeTask($item))->all(),
                    'extras' => $tasksForUser->where('is_extra', true)->values()->map(fn (SprintTask $item): array => $this->serializeTask($item))->all(),
                    'normais' => $tasksForUser->where('is_herdado', false)->where('is_extra', false)->values()->map(fn (SprintTask $item): array => $this->serializeTask($item))->all(),
                ],
            ];
        })->values();

        return [
            'total_hours' => (int) $sprint->total_hours,
            'distributed_hours' => $distributedHours,
            'available_hours' => $availableHours,
            'pending_hours' => $pendingHours,
            'users' => $usersSummary->all(),
            'backlog' => $sprintTasks->whereNull('user_id')->values()->map(fn (SprintTask $item): array => $this->serializeTask($item))->all(),
        ];
    }

    private function resolveUserCapacity(Sprint $sprint, Collection $users): int
    {
        $usersCount = max(1, $users->count());

        return (int) ceil($sprint->total_hours / $usersCount);
    }

    private function resolveStatus(int $usedHours, int $capacity): string
    {
        if ($capacity <= 0 || $usedHours > $capacity) {
            return 'overload';
        }

        if ($usedHours >= (int) ceil($capacity * 0.85)) {
            return 'warning';
        }

        return 'ok';
    }

    /**
     * Mesmo formato de `sprint_tasks` em `SprintPlanningService::sprintDetails` para o Vue consumir direto.
     *
     * @return array<string, mixed>
     */
    private function serializeTask(SprintTask $sprintTask): array
    {
        $isHerdado = (bool) $sprintTask->is_herdado;
        $isExtra = (bool) $sprintTask->is_extra;

        return [
            'id' => $sprintTask->id,
            'task_id' => $sprintTask->task_id,
            'code' => $sprintTask->task?->code ?? '',
            'title' => $sprintTask->task?->title,
            'hours' => (int) $sprintTask->hours,
            'user_id' => $sprintTask->user_id,
            'user_name' => $sprintTask->user?->name,
            'is_herdado' => $isHerdado,
            'is_extra' => $isExtra,
            'type' => $isHerdado ? 'herdado' : ($isExtra ? 'extra' : 'normal'),
        ];
    }
}
