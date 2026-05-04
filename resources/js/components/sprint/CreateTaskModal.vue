<script setup lang="ts">
import { reactive, watch } from 'vue';
import type { SprintTaskItem, UserOption } from '@/types';

const props = defineProps<{
    modelValue: boolean;
    users: UserOption[];
    submitting?: boolean;
    mode: 'create' | 'edit';
    selectedTask?: SprintTaskItem | null;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: boolean];
    submit: [payload: {
        code: string;
        title: string;
        hours: number;
        user_id: number | null;
        is_herdado: boolean;
        is_extra: boolean;
    }];
}>();

const form = reactive({
    code: '',
    title: '',
    hours: 1,
    user_id: null as number | null,
    is_herdado: false,
    is_extra: false,
});

watch(
    () => [props.modelValue, props.mode, props.selectedTask] as const,
    ([isOpen, mode, selectedTask]) => {
        if (!isOpen) {
            form.code = '';
            form.title = '';
            form.hours = 1;
            form.user_id = null;
            form.is_herdado = false;
            form.is_extra = false;
            return;
        }

        if (mode === 'edit' && selectedTask) {
            form.code = selectedTask.code;
            form.title = selectedTask.title || '';
            form.hours = selectedTask.hours;
            form.user_id = selectedTask.user_id;
            form.is_herdado = selectedTask.is_herdado;
            form.is_extra = selectedTask.is_extra;
        }
    }
);

const onSubmit = (): void => {
    emit('submit', { ...form });
};
</script>

<template>
    <el-dialog
        :model-value="modelValue"
        :title="mode === 'create' ? 'Nova Task' : 'Editar distribuicao da Task'"
        width="540"
        @close="emit('update:modelValue', false)"
    >
        <el-form label-position="top" @submit.prevent="onSubmit">
            <el-form-item label="Codigo KC">
                <el-input
                    v-model="form.code"
                    placeholder="KC-728"
                    :disabled="mode === 'edit'"
                />
            </el-form-item>
            <el-form-item label="Titulo (opcional)">
                <el-input v-model="form.title" :disabled="mode === 'edit'" />
            </el-form-item>
            <el-form-item label="Horas">
                <el-input-number v-model="form.hours" :min="1" />
            </el-form-item>
            <el-form-item label="Responsavel">
                <el-select v-model="form.user_id" clearable placeholder="Backlog">
                    <el-option
                        v-for="user in users"
                        :key="user.id"
                        :label="user.name"
                        :value="user.id"
                    />
                </el-select>
            </el-form-item>
            <el-form-item>
                <el-checkbox v-model="form.is_herdado">Herdado</el-checkbox>
                <el-checkbox v-model="form.is_extra">Extra</el-checkbox>
            </el-form-item>
        </el-form>
        <template #footer>
            <el-button @click="emit('update:modelValue', false)">Cancelar</el-button>
            <el-button type="primary" :loading="submitting" @click="onSubmit">
                {{ mode === 'create' ? 'Criar e distribuir' : 'Salvar alteracoes' }}
            </el-button>
        </template>
    </el-dialog>
</template>
