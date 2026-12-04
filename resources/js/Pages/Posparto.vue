<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { ref } from 'vue';

const props = defineProps({ consejos: Object });
const abierto = ref(null);

const toggle = (categoria) => {
    abierto.value = abierto.value === categoria ? null : categoria;
};
</script>

<template>
    <MamupLayout title="Posparto">
        <div class="bg-[#F4EBF7] rounded-2xl p-6 text-center mb-6">
            <span class="text-4xl">🌸</span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">Guía Posparto</h2>
            <p class="text-xs text-gray-500">Todo lo que necesitas saber para este nuevo capítulo</p>
        </div>

        <div class="space-y-3">
            <div v-for="(items, categoria) in consejos" :key="categoria">
                <!-- Botón del Acordeón -->
                <div @click="toggle(categoria)" class="bg-[#E8F5E9] rounded-2xl p-4 flex justify-between items-center cursor-pointer mb-2">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">{{ items[0].icono }}</span>
                        <div>
                            <h4 class="font-bold text-gray-800">{{ categoria }}</h4>
                            <p class="text-xs text-green-600">{{ items.length }} temas</p>
                        </div>
                    </div>
                    <span class="text-green-600 transition-transform" :class="abierto === categoria ? 'rotate-180' : ''">▼</span>
                </div>
                
                <!-- Contenido desplegable -->
                <div v-if="abierto === categoria" class="space-y-2 mb-4 pl-2">
                    <div v-for="item in items" :key="item.id" class="card-mamup">
                        <h5 class="font-bold text-sm text-gray-800">{{ item.titulo }}</h5>
                        <p class="text-xs text-gray-600 mt-1">{{ item.contenido }}</p>
                    </div>
                </div>
            </div>
        </div>
    </MamupLayout>
</template>