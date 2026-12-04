<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    vacunas: Array,
    aplicadas: Array,
    tipo: String
});

const totalAplicadas = computed(() => props.aplicadas.length);
const totalVacunas = computed(() => props.vacunas.length);

const toggleVacuna = (id) => {
    router.post(`/vacunas/${id}/toggle`);
};
</script>

<template>
    <MamupLayout title="Vacunas">
        <div class="bg-[#F4EBF7] rounded-2xl p-5 mb-4 relative overflow-hidden">
            <p class="text-xs text-purple-500 font-bold mb-1">Esquema de vacunación ({{ tipo === 'madre' ? 'Madre' : 'Bebé' }})</p>
            <h2 class="text-3xl font-bold text-gray-800">{{ totalAplicadas }}/{{ totalVacunas }} aplicadas</h2>
            <div class="w-full bg-white/50 h-2 rounded-full mt-3">
                <div class="bg-[#F28BAB] h-2 rounded-full transition-all duration-500" :style="{ width: (totalAplicadas / totalVacunas * 100) + '%' }"></div>
            </div>
            <div class="absolute bottom-2 right-2 text-4xl">💉</div>
        </div>

        <div class="space-y-3">
            <div v-for="vacuna in vacunas" :key="vacuna.id" class="card-mamup flex items-start justify-between">
                <div class="flex gap-3">
                    <span class="text-2xl">💉</span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="font-bold text-gray-800 text-sm">{{ vacuna.nombre }}</h4>
                            <span class="tag-pill bg-pink-100 text-pink-500">Recomendada</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">{{ vacuna.descripcion }}</p>
                        <div class="flex gap-2 mt-2">
                            <span class="tag-pill bg-gray-100 text-gray-500">{{ vacuna.edad_recomendada }}</span>
                        </div>
                    </div>
                </div>
                <!-- El circulito se vuelve verde si está aplicada -->
                <button 
                    @click="toggleVacuna(vacuna.id)"
                    class="w-8 h-8 rounded-full border-2 mt-1 flex items-center justify-center transition-colors"
                    :class="aplicadas.includes(vacuna.id) ? 'bg-green-500 border-green-500 text-white' : 'border-gray-300'"
                >
                    <span v-if="aplicadas.includes(vacuna.id)">✓</span>
                </button>
            </div>
        </div>
    </MamupLayout>
</template>