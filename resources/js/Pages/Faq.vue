<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { ref, computed } from 'vue';

const props = defineProps({ faqs: Array, categorias: Array });
const filtro = ref('Todas');
const busqueda = ref('');
const abierto = ref(null);

const faqsFiltradas = computed(() => {
    let resultado = props.faqs;
    if (filtro.value !== 'Todas') resultado = resultado.filter(f => f.categoria === filtro.value);
    if (busqueda.value) resultado = resultado.filter(f => f.pregunta.toLowerCase().includes(busqueda.value.toLowerCase()));
    return resultado;
});

const toggle = (id) => { abierto.value = abierto.value === id ? null : id; };
</script>

<template>
    <MamupLayout title="Preguntas Frecuentes">
        <!-- Buscador -->
        <div class="relative mb-4">
            <input v-model="busqueda" type="text" placeholder="Buscar preguntas..." class="w-full bg-white rounded-2xl p-4 pl-12 text-sm shadow-sm border-none focus:ring-2 focus:ring-pink-300">
            <span class="absolute left-4 top-4 text-gray-400">🔍</span>
        </div>

        <!-- Filtros -->
        <div class="flex gap-2 overflow-x-auto pb-2 mb-4">
            <button @click="filtro = 'Todas'" :class="filtro === 'Todas' ? 'bg-[#F28BAB] text-white' : 'bg-white text-gray-500 border'" class="tag-pill whitespace-nowrap">Todas</button>
            <button v-for="cat in categorias" :key="cat" @click="filtro = cat" :class="filtro === cat ? 'bg-[#F28BAB] text-white' : 'bg-white text-gray-500 border'" class="tag-pill whitespace-nowrap">
                {{ cat === 'Salud' ? '🏥' : cat === 'Nutrición' ? '🥗' : cat === 'Ejercicio' ? '🏃‍♀️' : '👶' }} {{ cat }}
            </button>
        </div>

        <!-- Lista -->
        <div v-if="faqsFiltradas.length === 0" class="text-center text-gray-500 mt-6">No hay preguntas en esta categoría.</div>
        <div v-for="faq in faqsFiltradas" :key="faq.id" class="card-mamup cursor-pointer" @click="toggle(faq.id)">
            <div class="flex justify-between items-center">
                <h3 class="font-bold text-gray-800 text-sm">{{ faq.pregunta }}</h3>
                <span class="text-[#F28BAB] transition-transform" :class="abierto === faq.id ? 'rotate-180' : ''">▼</span>
            </div>
            <p v-if="abierto === faq.id" class="text-sm text-gray-600 mt-3 pt-3 border-t border-gray-100">{{ faq.respuesta }}</p>
        </div>
    </MamupLayout>
</template>