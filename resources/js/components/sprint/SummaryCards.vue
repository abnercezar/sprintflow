<script setup lang="ts">
import type { SprintMetrics } from '@/types';

defineProps<{
    metrics: SprintMetrics;
}>();
</script>

<template>
    <el-row :gutter="12">
        <el-col :span="6">
            <el-card shadow="hover">
                <div class="text-xs text-gray-500">Total de Horas</div>
                <div class="text-2xl font-semibold">{{ metrics.total_hours }}</div>
            </el-card>
        </el-col>
        <el-col :span="6">
            <el-card shadow="hover">
                <div class="text-xs text-gray-500">Distribuidas</div>
                <div class="text-2xl font-semibold">{{ metrics.distributed_hours }}</div>
            </el-card>
        </el-col>
        <el-col :span="6">
            <el-card shadow="hover">
                <div class="text-xs text-gray-500">Disponiveis</div>
                <div class="text-2xl font-semibold">{{ metrics.available_hours }}</div>
            </el-card>
        </el-col>
        <el-col :span="6">
            <el-card shadow="hover">
                <div class="text-xs text-gray-500">Pendentes</div>
                <div class="text-2xl font-semibold">{{ metrics.pending_hours }}</div>
            </el-card>
        </el-col>
    </el-row>
</template>
