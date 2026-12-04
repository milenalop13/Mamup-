<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';

defineProps({
    semana: Number,
    datos: Object,
    nombreBebe: String
});
</script>

<template>
    <MamupLayout title="Desarrollo del Bebé">
        <div class="bg-[#FDF2F6] rounded-3xl p-8 text-center mb-6 shadow-sm border border-pink-100">
            <div class="text-6xl mb-4">👶</div>
            <h2 class="text-2xl font-bold text-gray-800">{{ nombreBebe }}</h2>
            <p class="text-[#F28BAB] font-bold text-lg mt-1">Semana {{ semana }}</p>
        </div>

        <div class="space-y-4">
            <div class="card-mamup flex items-center gap-4">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-2xl">📏</div>
                <div>
                    <p class="text-sm text-gray-500 font-semibold">Tamaño aproximado</p>
                    <p class="text-lg font-bold text-gray-800">{{ datos.tamano }}</p>
                </div>
            </div>
            <div class="card-mamup flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-2xl">⚖️</div>
                <div>
                    <p class="text-sm text-gray-500 font-semibold">Peso aproximado</p>
                    <p class="text-lg font-bold text-gray-800">{{ datos.peso }}</p>
                </div>
            </div>
            <div class="card-mamup flex items-center gap-4">
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center text-2xl">💡</div>
                <div>
                    <p class="text-sm text-gray-500 font-semibold">¿Sabías que...?</p>
                    <p class="text-sm text-gray-800">{{ datos.dato_curioso }}</p>
                </div>
            </div>
        </div>
    </MamupLayout>
</template>