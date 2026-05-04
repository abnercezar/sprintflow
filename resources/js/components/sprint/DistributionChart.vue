<script setup lang="ts">
import { computed } from 'vue';
import type { SprintMetrics } from '@/types';

const props = defineProps<{
    metrics: SprintMetrics;
}>();

const safeTotal = computed(() => Math.max(1, props.metrics.total_hours));

const distributedPct = computed(() =>
    Math.round((props.metrics.distributed_hours / safeTotal.value) * 100)
);

const pendingPct = computed(() =>
    Math.round((props.metrics.pending_hours / safeTotal.value) * 100)
);

const availablePct = computed(() =>
    Math.max(0, 100 - distributedPct.value)
);

const chartStyle = computed(() => {
    const green = Math.min(distributedPct.value, 100);
    const yellow = Math.min(green + pendingPct.value, 100);

    return {
        background: `conic-gradient(#22c55e 0% ${green}%, #facc15 ${green}% ${yellow}%, #ef4444 ${yellow}% 100%)`,
    };
});
</script>

<template>
    <el-card shadow="never">
        <template #header>
            <strong>Distribuicao Geral</strong>
        </template>

        <div class="flex flex-col items-center gap-4">
            <div class="relative h-40 w-40 rounded-full" :style="chartStyle">
                <div
                    class="absolute inset-5 flex items-center justify-center rounded-full bg-white text-xs font-semibold dark:bg-gray-900"
                >
                    {{ safeTotal }}h
                </div>
            </div>

            <div class="w-full space-y-1 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-green-600">Distribuidas</span>
                    <span>{{ metrics.distributed_hours }}h ({{ distributedPct }}%)</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-yellow-600">Disponiveis</span>
                    <span>{{ metrics.available_hours }}h ({{ availablePct }}%)</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-red-600">Pendentes</span>
                    <span>{{ metrics.pending_hours }}h ({{ pendingPct }}%)</span>
                </div>
            </div>
        </div>
    </el-card>
</template>
