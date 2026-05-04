<script setup lang="ts">
import type { SprintTaskItem, UserSummary } from '@/types';

const props = defineProps<{
    user: UserSummary;
}>();

const statusType = {
    ok: 'success',
    warning: 'warning',
    overload: 'danger',
} as const;

const renderTask = (task: SprintTaskItem): string =>
    `${task.code} - ${task.hours}h${task.title ? ` (${task.title})` : ''}`;
</script>

<template>
    <el-card shadow="never" class="h-full">
        <template #header>
            <div class="flex items-center justify-between">
                <strong>{{ user.name }}</strong>
                <el-tag :type="statusType[user.status]">{{ user.status }}</el-tag>
            </div>
        </template>

        <div class="space-y-2 text-xs">
            <div>
                <p class="font-semibold">Herdadas</p>
                <ul class="ml-4 list-disc">
                    <li v-for="task in props.user.tasks.herdadas" :key="task.id">
                        {{ renderTask(task) }}
                    </li>
                </ul>
            </div>
            <div>
                <p class="font-semibold">Normais</p>
                <ul class="ml-4 list-disc">
                    <li v-for="task in props.user.tasks.normais" :key="task.id">
                        {{ renderTask(task) }}
                    </li>
                </ul>
            </div>
            <div>
                <p class="font-semibold">Extras</p>
                <ul class="ml-4 list-disc">
                    <li v-for="task in props.user.tasks.extras" :key="task.id">
                        {{ renderTask(task) }}
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-3 border-t pt-3 text-sm">
            <div class="flex justify-between">
                <span>Utilizado</span>
                <strong>{{ user.used_hours }}h</strong>
            </div>
            <div class="flex justify-between">
                <span>Saldo</span>
                <strong>{{ user.balance }}h</strong>
            </div>
        </div>
    </el-card>
</template>
