<script setup lang="ts">
import type { SprintTaskItem } from '@/types';

const emit = defineEmits<{
    edit: [task: SprintTaskItem];
    remove: [id: number];
}>();

defineProps<{
    tasks: SprintTaskItem[];
}>();
</script>

<template>
    <el-table :data="tasks" stripe border>
        <el-table-column prop="code" label="Task (KC-xxx)" min-width="120" />
        <el-table-column prop="title" label="Titulo" min-width="220" />
        <el-table-column prop="hours" label="Horas" width="90" />
        <el-table-column label="Responsavel" min-width="150">
            <template #default="{ row }">
                {{ row.user_name || 'Backlog' }}
            </template>
        </el-table-column>
        <el-table-column label="Tipo" width="120">
            <template #default="{ row }">
                <el-tag v-if="row.is_herdado" type="warning">Herdado</el-tag>
                <el-tag v-else-if="row.is_extra" type="success">Extra</el-tag>
                <el-tag v-else>Normal</el-tag>
            </template>
        </el-table-column>
        <el-table-column label="Acoes" width="170">
            <template #default="{ row }">
                <div class="flex gap-2">
                    <el-button size="small" type="primary" plain @click="emit('edit', row)">
                        Editar
                    </el-button>
                    <el-button size="small" type="danger" @click="emit('remove', row.id)">Excluir</el-button>
                </div>
            </template>
        </el-table-column>
    </el-table>
</template>
