<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { ref, computed } from 'vue';

const props = defineProps({ consejos: Array, categorias: Array });
const filtro = ref('Todos');

const consejosFiltrados = computed(() => {
    if (filtro.value === 'Todos') return props.consejos;
    return props.consejos.filter(c => c.categoria === filtro.value);
});
</script>

<template>
    <MamupLayout title="Consejos">
        <div class="flex gap-2 overflow-x-auto pb-2 mb-4">
            <button @click="filtro = 'Todos'" :class="filtro === 'Todos' ? 'bg-[#F28BAB] text-white' : 'bg-white text-gray-500 border'" class="tag-pill">Todos</button>
            <button v-for="cat in categorias" :key="cat" @click="filtro = cat" :class="filtro === cat ? 'bg-[#F28BAB] text-white' : 'bg-white text-gray-500 border'" class="tag-pill whitespace-nowrap">
                {{ cat }}
            </button>
        </div>

        <div v-for="consejo in consejosFiltrados" :key="consejo.id" class="card-mamup">
            <div class="flex items-start gap-3">
                <span class="text-3xl">{{ consejo.icono }}</span>
                <div class="flex-1">
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-gray-800">{{ consejo.titulo }}</h3>
                        <span class="tag-pill bg-[#E8D5F2] text-[#9C27B0]">{{ consejo.categoria }}</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">{{ consejo.contenido }}</p>
                    <span class="text-xs text-gray-400 block mt-2">{{ consejo.rango_semanas }}</span>
                </div>
            </div>
        </div>
    </MamupLayout>
</template>