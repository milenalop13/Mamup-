<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { ref } from 'vue';

const faqs = [
    { pregunta: '¿Cómo calculo mi semana de embarazo?', respuesta: 'MamUp lo calcula automáticamente basándose en la fecha de tu última menstruación que ingresaste en tu perfil.' },
    { pregunta: '¿Puedo usar la app si mi pareja no está?', respuesta: '¡Claro! El Modo Compañero es opcional. Puedes llevar tu seguimiento sola si lo prefieres.' },
    { pregunta: '¿Las vacunas son obligatorias?', respuesta: 'Siempre debes consultar con tu médico. La app te muestra el esquema recomendado, pero tu doctor es quien decide.' },
    { pregunta: '¿Mis datos están seguros?', respuesta: 'Sí, toda tu información se guarda en tu base de datos privada y no se comparte con nadie.' },
];

const abierto = ref(null);
const toggle = (index) => {
    abierto.value = abierto.value === index ? null : index;
};
</script>

<template>
    <MamupLayout title="Preguntas Frecuentes">
        <div class="bg-[#F4EBF7] rounded-2xl p-6 text-center mb-6">
            <span class="text-4xl">❓</span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">¿Tienes dudas?</h2>
            <p class="text-xs text-gray-500">Aquí resolvemos las más comunes</p>
        </div>

        <div class="space-y-3">
            <div v-for="(faq, index) in faqs" :key="index" class="card-mamup cursor-pointer" @click="toggle(index)">
                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 text-sm">{{ faq.pregunta }}</h3>
                    <span class="text-[#F28BAB] transition-transform" :class="abierto === index ? 'rotate-180' : ''">▼</span>
                </div>
                <p v-if="abierto === index" class="text-sm text-gray-600 mt-3 pt-3 border-t border-gray-100">
                    {{ faq.respuesta }}
                </p>
            </div>
        </div>
    </MamupLayout>
</template>