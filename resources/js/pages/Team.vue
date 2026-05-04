<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import { dashboard, team } from '@/routes';
import { ElMessage, ElMessageBox } from 'element-plus';

type TeamMember = {
    id: number;
    name: string;
    email: string;
    is_active: boolean;
    sprint_tasks_count: number;
};

const props = defineProps<{
    members: TeamMember[];
}>();

const members = ref<TeamMember[]>(props.members);
const loading = ref(false);
const createModalOpen = ref(false);

const form = reactive({
    name: '',
    email: '',
    password: '',
});

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

const resetForm = (): void => {
    form.name = '';
    form.email = '';
    form.password = '';
};

const refreshMembers = async (): Promise<void> => {
    const response = await fetch('/api/team-members', {
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
    });

    if (!response.ok) {
        throw new Error();
    }

    members.value = await response.json();
};

const createMember = async (): Promise<void> => {
    loading.value = true;
    try {
        const response = await fetch('/api/team-members', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
            },
            credentials: 'same-origin',
            body: JSON.stringify(form),
        });

        if (!response.ok) {
            throw new Error();
        }

        await refreshMembers();
        createModalOpen.value = false;
        resetForm();
        ElMessage.success('Responsavel cadastrado com sucesso.');
    } catch {
        ElMessage.error('Nao foi possivel cadastrar o responsavel.');
    } finally {
        loading.value = false;
    }
};

const removeMember = async (member: TeamMember): Promise<void> => {
    try {
        await ElMessageBox.confirm(
            `Remover ${member.name}? Tasks atribuidas serao movidas para backlog.`,
            'Confirmar remocao',
            { type: 'warning' }
        );
    } catch {
        return;
    }

    loading.value = true;
    try {
        const response = await fetch(`/api/team-members/${member.id}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
            },
            credentials: 'same-origin',
            body: JSON.stringify({ move_to_backlog: true }),
        });

        if (!response.ok) {
            throw new Error();
        }

        await refreshMembers();
        ElMessage.success('Responsavel removido com sucesso.');
    } catch {
        ElMessage.error('Nao foi possivel remover o responsavel.');
    } finally {
        loading.value = false;
    }
};

const toggleMemberStatus = async (member: TeamMember): Promise<void> => {
    const nextStatus = !member.is_active;

    if (!nextStatus) {
        try {
            await ElMessageBox.confirm(
                `Desativar ${member.name}? Tasks atribuidas serao movidas para backlog.`,
                'Confirmar desativacao',
                { type: 'warning' }
            );
        } catch {
            return;
        }
    }

    loading.value = true;
    try {
        const response = await fetch(`/api/team-members/${member.id}/status`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
            },
            credentials: 'same-origin',
            body: JSON.stringify({ is_active: nextStatus }),
        });

        if (!response.ok) {
            throw new Error();
        }

        await refreshMembers();
        ElMessage.success(nextStatus ? 'Responsavel ativado.' : 'Responsavel desativado.');
    } catch {
        ElMessage.error('Nao foi possivel atualizar o status do responsavel.');
    } finally {
        loading.value = false;
    }
};

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Equipe', href: team() },
        ],
    },
});
</script>

<template>
    <Head title="Equipe" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <el-card shadow="never">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold">Equipe de Responsaveis</h2>
                    <p class="text-xs text-gray-500">
                        Cadastre ou remova responsaveis da sprint.
                    </p>
                </div>
                <el-button type="primary" @click="createModalOpen = true">
                    Novo Responsavel
                </el-button>
            </div>
        </el-card>

        <el-card shadow="never">
            <el-table :data="members" stripe border>
                <el-table-column prop="name" label="Nome" min-width="220" />
                <el-table-column prop="email" label="Email" min-width="260" />
                <el-table-column label="Status" width="120">
                    <template #default="{ row }">
                        <el-tag :type="row.is_active ? 'success' : 'info'">
                            {{ row.is_active ? 'Ativo' : 'Inativo' }}
                        </el-tag>
                    </template>
                </el-table-column>
                <el-table-column prop="sprint_tasks_count" label="Tasks atribuidas" width="140" />
                <el-table-column label="Acoes" width="260">
                    <template #default="{ row }">
                        <el-button
                            size="small"
                            type="warning"
                            plain
                            :loading="loading"
                            @click="toggleMemberStatus(row)"
                        >
                            {{ row.is_active ? 'Desativar' : 'Ativar' }}
                        </el-button>
                        <el-button
                            size="small"
                            type="danger"
                            :loading="loading"
                            @click="removeMember(row)"
                        >
                            Remover
                        </el-button>
                    </template>
                </el-table-column>
            </el-table>
        </el-card>

        <el-dialog
            v-model="createModalOpen"
            title="Cadastrar responsavel"
            width="520"
            @closed="resetForm"
        >
            <el-form label-position="top">
                <el-form-item label="Nome">
                    <el-input v-model="form.name" />
                </el-form-item>
                <el-form-item label="Email">
                    <el-input v-model="form.email" />
                </el-form-item>
                <el-form-item label="Senha (opcional)">
                    <el-input v-model="form.password" type="password" show-password />
                </el-form-item>
            </el-form>
            <template #footer>
                <el-button @click="createModalOpen = false">Cancelar</el-button>
                <el-button type="primary" :loading="loading" @click="createMember">
                    Cadastrar
                </el-button>
            </template>
        </el-dialog>
    </div>
</template>
