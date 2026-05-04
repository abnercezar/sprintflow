<?php

namespace Database\Seeders;

use App\Models\Sprint;
use App\Models\SprintTask;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class SprintPlanningSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = collect([
            ['name' => 'Abner Cezar', 'email' => 'abner@example.com'],
            ['name' => 'Abner Rosa', 'email' => 'rosa@example.com'],
            ['name' => 'Jhonny', 'email' => 'jhonny@example.com'],
        ])->map(fn (array $attributes): User => User::query()->updateOrCreate(
            ['email' => $attributes['email']],
            ['name' => $attributes['name'], 'password' => 'password']
        ));

        $sprint = Sprint::query()->updateOrCreate(
            ['name' => 'SPRINT JULHO-02'],
            [
                'start_date' => '2026-07-16',
                'end_date' => '2026-07-31',
                'total_hours' => 70,
            ]
        );

        SprintTask::query()->where('sprint_id', $sprint->id)->delete();

        $seedTasks = [
            ['code' => 'KC-728', 'title' => 'Implementar modulo de relatorios', 'hours' => 7, 'user' => 'Abner Cezar', 'is_herdado' => true, 'is_extra' => false],
            ['code' => 'KC-725', 'title' => 'Ajustes na API de usuarios', 'hours' => 3, 'user' => 'Abner Cezar', 'is_herdado' => true, 'is_extra' => false],
            ['code' => 'KC-700', 'title' => 'Refatoracao de servicos', 'hours' => 2, 'user' => 'Abner Cezar', 'is_herdado' => true, 'is_extra' => false],
            ['code' => 'KC-341', 'title' => 'Planejamento de sprint', 'hours' => 14, 'user' => 'Abner Rosa', 'is_herdado' => false, 'is_extra' => false],
            ['code' => 'KC-489', 'title' => 'Implementar filtros', 'hours' => 7, 'user' => 'Abner Rosa', 'is_herdado' => false, 'is_extra' => false],
            ['code' => 'KC-681', 'title' => 'Ajustar UX do modal', 'hours' => 14, 'user' => 'Abner Rosa', 'is_herdado' => false, 'is_extra' => false],
            ['code' => 'KC-714', 'title' => 'Correcoes de autenticacao', 'hours' => 7, 'user' => 'Jhonny', 'is_herdado' => false, 'is_extra' => false],
            ['code' => 'KC-715', 'title' => 'Rotina de backup', 'hours' => 7, 'user' => 'Jhonny', 'is_herdado' => false, 'is_extra' => false],
            ['code' => 'KC-626', 'title' => 'Melhorias em exportacao', 'hours' => 4, 'user' => 'Jhonny', 'is_herdado' => false, 'is_extra' => false],
            ['code' => 'KC-318', 'title' => 'Documentacao interna', 'hours' => 16, 'user' => 'Jhonny', 'is_herdado' => false, 'is_extra' => false],
            ['code' => 'KC-712', 'title' => 'Backlog de monitoramento', 'hours' => 21, 'user' => null, 'is_herdado' => false, 'is_extra' => false],
            ['code' => 'KC-710', 'title' => 'Backlog de notificacoes', 'hours' => 7, 'user' => null, 'is_herdado' => false, 'is_extra' => false],
        ];

        foreach ($seedTasks as $seedTask) {
            $task = Task::query()->firstOrCreate(
                ['code' => $seedTask['code']],
                ['title' => $seedTask['title']]
            );

            $assignedUser = $seedTask['user']
                ? $users->first(fn (User $user): bool => $user->name === $seedTask['user'])
                : null;

            SprintTask::query()->create([
                'sprint_id' => $sprint->id,
                'task_id' => $task->id,
                'user_id' => $assignedUser?->id,
                'hours' => $seedTask['hours'],
                'is_herdado' => $seedTask['is_herdado'],
                'is_extra' => $seedTask['is_extra'],
            ]);
        }
    }
}
