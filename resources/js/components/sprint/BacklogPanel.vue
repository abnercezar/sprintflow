<script setup lang="ts">
import type { SprintTaskItem } from '@/types';

defineProps<{
    tasks: SprintTaskItem[];
}>();
</script>

<template>
    <el-card shadow="never">
        <template #header>
            <strong>Backlog / Nao atribuidas</strong>
        </template>

        <el-empty v-if="tasks.length === 0" description="Sem tarefas no backlog" />

        <el-scrollbar v-else max-height="320px">
            <div class="space-y-2">
                <el-card v-for="task in tasks" :key="task.id" body-style="padding: 10px;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-semibold">{{ task.code }}</p>
                            <p class="text-xs text-gray-500">{{ task.title || 'Sem titulo' }}</p>
                        </div>
                        <el-tag>{{ task.hours }}h</el-tag>
                    </div>
                </el-card>
            </div>
        </el-scrollbar>
    </el-card>
</template>
