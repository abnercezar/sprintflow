<?php

namespace App\Services;

use App\Models\Sprint;
use App\Models\SprintCapacity;
use App\Models\SprintTask;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class SprintPlanningService
{
    public function __construct(private SprintMetricsService $sprintMetricsService)
    {
    }

    /**
     * @return Collection<int, Sprint>
     */
    public function listSprints(): Collection
    {
        return Sprint::query()->orderByDesc('id')->get();
    }

    public function createSprint(array $attributes): Sprint
    {
        return Sprint::query()->create($attributes);
    }

    /**
     * @return array<string, mixed>
     */
    public function sprintDetails(Sprint $sprint): array
    {
        $sprint->load([
            'sprintTasks.task:id,code,title',
            'sprintTasks.user:id,name',
            'capacities:user_id,sprint_id,capacity_hours',
        ]);

        $users = User::query()->where('is_active', true)->select('id', 'name')->orderBy('name')->get();
        $metrics = $this->sprintMetricsService->calculate($sprint, $sprint->sprintTasks, $users);

        return [
            'sprint' => $sprint,
            'metrics' => $metrics,
            'sprint_tasks' => $sprint->sprintTasks->map(fn (SprintTask $item): array => [
                'id' => $item->id,
                'task_id' => $item->task_id,
                'code' => $item->task?->code,
                'title' => $item->task?->title,
                'hours' => (int) $item->hours,
                'user_id' => $item->user_id,
                'user_name' => $item->user?->name,
                'is_herdado' => (bool) $item->is_herdado,
                'is_extra' => (bool) $item->is_extra,
                'type' => $item->is_herdado ? 'herdado' : ($item->is_extra ? 'extra' : 'normal'),
            ])->values(),
        ];
    }

    public function getCurrentSprint(): ?Sprint
    {
        return Sprint::query()
            ->with([
                'sprintTasks.task:id,code,title',
                'sprintTasks.user:id,name',
                'capacities:user_id,sprint_id,capacity_hours',
            ])
            ->orderByDesc('start_date')
            ->first();
    }

    /**
     * @return Collection<int, Task>
     */
    public function listTasks(): Collection
    {
        return Task::query()->orderBy('code')->get();
    }

    public function createTask(array $attributes): Task
    {
        return Task::query()->create($attributes);
    }

    public function createSprintTask(array $attributes): SprintTask
    {
        return SprintTask::query()->create($attributes)->load(['task:id,code,title', 'user:id,name']);
    }

    public function updateSprintTask(SprintTask $sprintTask, array $attributes): SprintTask
    {
        $sprintTask->update($attributes);

        return $sprintTask->load(['task:id,code,title', 'user:id,name']);
    }

    public function deleteSprintTask(SprintTask $sprintTask): void
    {
        $sprintTask->delete();
    }

    /**
     * @return array<string, mixed>
     */
    public function dashboardPayload(): array
    {
        $sprint = $this->getCurrentSprint();
        $users = User::query()->where('is_active', true)->select('id', 'name')->orderBy('name')->get();

        if (! $sprint) {
            return [
                'sprint' => null,
                'metrics' => null,
                'tasks' => [],
                'users' => $users->toArray(),
            ];
        }

        $metrics = $this->sprintMetricsService->calculate($sprint, $sprint->sprintTasks, $users);
        $tasks = $this->sprintDetails($sprint)['sprint_tasks'];

        return [
            'sprint' => $sprint,
            'metrics' => $metrics,
            'tasks' => $tasks,
            'users' => $users->toArray(),
        ];
    }

    /**
     * @param  array<int, array{user_id:int, capacity_hours:int}>  $capacities
     */
    public function updateSprintCapacities(Sprint $sprint, array $capacities): void
    {
        SprintCapacity::query()->upsert(
            collect($capacities)
                ->map(fn (array $item): array => [
                    'sprint_id' => $sprint->id,
                    'user_id' => (int) $item['user_id'],
                    'capacity_hours' => (int) $item['capacity_hours'],
                ])
                ->all(),
            ['sprint_id', 'user_id'],
            ['capacity_hours']
        );
    }
}
