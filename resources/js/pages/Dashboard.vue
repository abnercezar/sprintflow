<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import BacklogPanel from '@/components/sprint/BacklogPanel.vue';
import CreateTaskModal from '@/components/sprint/CreateTaskModal.vue';
import DistributionChart from '@/components/sprint/DistributionChart.vue';
import SummaryCards from '@/components/sprint/SummaryCards.vue';
import TaskTable from '@/components/sprint/TaskTable.vue';
import UserCard from '@/components/sprint/UserCard.vue';
import { dashboard } from '@/routes';
import type {
    SprintData,
    SprintMetrics,
    SprintTaskItem,
    UserOption,
} from '@/types';
import { ElMessage } from 'element-plus';

const props = defineProps<{
    sprint: SprintData | null;
    metrics: SprintMetrics | null;
    tasks: SprintTaskItem[];
    users: UserOption[];
}>();

const createModalOpen = ref(false);
const loading = ref(false);
const modalMode = ref<'create' | 'edit'>('create');
const selectedTask = ref<SprintTaskItem | null>(null);
const tableTasks = ref<SprintTaskItem[]>(props.tasks);
const metricsState = ref<SprintMetrics | null>(props.metrics);

const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute('content');

/** Exibe data ISO ou Y-m-d como dd/mm/aaaa (legível para humanos). */
const formatSprintDate = (value: string): string => {
    if (!value) {
        return '';
    }
    const datePart = value.includes('T') ? (value.split('T')[0] ?? value) : value;
    const parts = datePart.split('-').map(Number);
    if (parts.length !== 3 || parts.some((n) => Number.isNaN(n))) {
        return value;
    }
    const [year, month, day] = parts;
    const d = String(day).padStart(2, '0');
    const m = String(month).padStart(2, '0');

    return `${d}/${m}/${year}`;
};

const sprintPeriod = computed(() => {
    if (!props.sprint) {
        return '-';
    }

    return `${formatSprintDate(props.sprint.start_date)} a ${formatSprintDate(props.sprint.end_date)}`;
});

const refreshSprint = async (): Promise<void> => {
    if (!props.sprint) {
        return;
    }

    const response = await fetch(`/api/sprints/${props.sprint.id}`, {
        headers: {
            Accept: 'application/json',
        },
        credentials: 'same-origin',
    });
    const data = await response.json();

    tableTasks.value = data.sprint_tasks;
    metricsState.value = data.metrics;
};

const createSprintTask = async (payload: {
    code: string;
    title: string;
    hours: number;
    user_id: number | null;
    is_herdado: boolean;
    is_extra: boolean;
}): Promise<void> => {
    if (!props.sprint) {
        return;
    }

    loading.value = true;
    try {
        const taskResponse = await fetch('/api/tasks', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                code: payload.code,
                title: payload.title || null,
            }),
        });

        if (!taskResponse.ok) {
            throw new Error('Falha ao criar task base.');
        }

        const task = await taskResponse.json();

        const sprintTaskResponse = await fetch('/api/sprint-tasks', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                sprint_id: props.sprint.id,
                task_id: task.id,
                user_id: payload.user_id,
                hours: payload.hours,
                is_herdado: payload.is_herdado,
                is_extra: payload.is_extra,
            }),
        });

        if (!sprintTaskResponse.ok) {
            throw new Error('Falha ao distribuir task na sprint.');
        }

        await refreshSprint();
        createModalOpen.value = false;
        ElMessage.success('Task criada com sucesso.');
    } catch {
        ElMessage.error('Nao foi possivel salvar a task.');
    } finally {
        loading.value = false;
    }
};

const updateSprintTask = async (payload: {
    code: string;
    title: string;
    hours: number;
    user_id: number | null;
    is_herdado: boolean;
    is_extra: boolean;
}): Promise<void> => {
    if (!selectedTask.value) {
        return;
    }

    loading.value = true;
    try {
        const response = await fetch(`/api/sprint-tasks/${selectedTask.value.id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                user_id: payload.user_id,
                hours: payload.hours,
                is_herdado: payload.is_herdado,
                is_extra: payload.is_extra,
            }),
        });

        if (!response.ok) {
            throw new Error();
        }

        await refreshSprint();
        createModalOpen.value = false;
        selectedTask.value = null;
        ElMessage.success('Task atualizada com sucesso.');
    } catch {
        ElMessage.error('Nao foi possivel atualizar a task.');
    } finally {
        loading.value = false;
    }
};

const submitTask = async (payload: {
    code: string;
    title: string;
    hours: number;
    user_id: number | null;
    is_herdado: boolean;
    is_extra: boolean;
}): Promise<void> => {
    if (modalMode.value === 'edit') {
        await updateSprintTask(payload);
        return;
    }

    await createSprintTask(payload);
};

const openCreateModal = (): void => {
    modalMode.value = 'create';
    selectedTask.value = null;
    createModalOpen.value = true;
};

const openEditModal = (task: SprintTaskItem): void => {
    modalMode.value = 'edit';
    selectedTask.value = task;
    createModalOpen.value = true;
};

const removeTask = async (id: number): Promise<void> => {
    loading.value = true;
    try {
        const response = await fetch(`/api/sprint-tasks/${id}`, {
            method: 'DELETE',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
            },
            credentials: 'same-origin',
        });

        if (!response.ok) {
            throw new Error();
        }

        await refreshSprint();
        ElMessage.success('Task removida com sucesso.');
    } catch {
        ElMessage.error('Nao foi possivel remover a task.');
    } finally {
        loading.value = false;
    }
};

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <el-empty
            v-if="!sprint || !metricsState"
            description="Sem sprint cadastrada. Use a API para criar uma sprint."
        />

        <template v-else>
            <el-card shadow="never">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs text-gray-500">Sprint atual</p>
                        <h2 class="text-2xl font-bold">{{ sprint.name }}</h2>
                        <p class="text-sm text-gray-500">
                            {{ sprintPeriod }} - {{ sprint.total_hours }} horas totais
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Use "Nova Task" para criar e distribuir. Use "Editar" na tabela para redistribuir.
                        </p>
                    </div>
                    <el-button type="primary" @click="openCreateModal">
                        Nova Task
                    </el-button>
                </div>
            </el-card>

            <SummaryCards :metrics="metricsState" />

            <el-row :gutter="12">
                <el-col :span="18">
                    <el-card shadow="never">
                        <template #header>
                            <strong>Visao por desenvolvedor</strong>
                        </template>
                        <el-row :gutter="12">
                            <el-col
                                v-for="user in metricsState.users"
                                :key="user.id"
                                :span="8"
                                class="mb-3"
                            >
                                <UserCard :user="user" />
                            </el-col>
                        </el-row>
                    </el-card>
                </el-col>
                <el-col :span="6">
                    <DistributionChart :metrics="metricsState" class="mb-3" />
                    <BacklogPanel :tasks="metricsState.backlog" />
                </el-col>
            </el-row>

            <el-card shadow="never">
                <template #header>
                    <strong>Todas as Tasks da Sprint (edicao pela coluna Acoes)</strong>
                </template>
                <TaskTable :tasks="tableTasks" @remove="removeTask" @edit="openEditModal" />
            </el-card>
        </template>

        <CreateTaskModal
            v-model="createModalOpen"
            :users="users"
            :mode="modalMode"
            :selected-task="selectedTask"
            :submitting="loading"
            @submit="submitTask"
        />
    </div>
</template>
