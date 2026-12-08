<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';

defineProps({
    semana: Number,
    trimestre: String,
    datos: Object,
    progreso1: Number,
    progreso2: Number,
    progreso3: Number,
    nombreBebe: String
});
</script>

<template>
    <MamupLayout title="Mi Bebé">
        <!-- Cabecera de Semana -->
        <div class="bg-white rounded-3xl p-4 text-center shadow-sm mb-6">
            <p class="text-xs text-gray-400 font-bold uppercase">{{ trimestre }}</p>
            <h1 class="text-3xl font-bold text-[#F28BAB] mt-1">Semana {{ semana }}</h1>
        </div>

        <!-- Tarjeta principal de la Fruta -->
        <div class="bg-[#F4EBF7] rounded-3xl p-6 text-center mb-6">
            <div class="text-7xl mb-4">{{ datos.emoji }}</div>
            <h2 class="font-bold text-gray-800 text-lg">Tu bebé es como...</h2>
            <p class="text-2xl font-bold text-[#F28BAB] mb-2">Un(a) {{ datos.fruta }}</p>
            <p class="text-sm text-gray-500">Tamaño aproximado: {{ datos.tamano }}</p>
        </div>

        <!-- Hito de la semana -->
        <div class="card-mamup flex items-start gap-4">
            <span class="text-3xl">🎯</span>
            <div>
                <h4 class="font-bold text-gray-800">Hito de la semana {{ semana }}</h4>
                <p class="text-sm text-gray-600 mt-1">{{ datos.hito }}</p>
            </div>
        </div>

        <!-- Cambios en tu cuerpo -->
        <div class="card-mamup flex items-start gap-4">
            <span class="text-3xl">🤰</span>
            <div>
                <h4 class="font-bold text-gray-800">Cambios en tu cuerpo</h4>
                <p class="text-sm text-gray-600 mt-1">{{ datos.cuerpo }}</p>
            </div>
        </div>

        <!-- Consejo para esta semana -->
        <div class="card-mamup bg-[#FFF8E1] border-none flex items-start gap-4">
            <span class="text-3xl">💡</span>
            <div>
                <h4 class="font-bold text-gray-800">Consejo para esta semana</h4>
                <p class="text-sm text-gray-600 mt-1">{{ datos.consejo }}</p>
            </div>
        </div>

        <!-- Progreso por trimestres -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-pink-50 mt-6 mb-10">
            <h3 class="font-bold text-gray-800 mb-4">Progreso por trimestres</h3>
            
            <!-- 1er Trimestre -->
            <div class="mb-4">
                <div class="flex justify-between text-xs font-bold mb-1">
                    <span class="text-[#F28BAB]">1er Trimestre</span>
                    <span class="text-gray-400">Sem 1-13</span>
                </div>
                <div class="w-full bg-pink-100 h-3 rounded-full overflow-hidden">
                    <div class="bg-[#F28BAB] h-3 rounded-full transition-all duration-1000" :style="{ width: progreso1 + '%' }"></div>
                </div>
            </div>

            <!-- 2do Trimestre -->
            <div class="mb-4">
                <div class="flex justify-between text-xs font-bold mb-1">
                    <span class="text-[#F28BAB]">2do Trimestre</span>
                    <span class="text-gray-400">Sem 14-26</span>
                </div>
                <div class="w-full bg-pink-100 h-3 rounded-full overflow-hidden">
                    <div class="bg-[#F28BAB] h-3 rounded-full transition-all duration-1000" :style="{ width: progreso2 + '%' }"></div>
                </div>
            </div>

            <!-- 3er Trimestre -->
            <div>
                <div class="flex justify-between text-xs font-bold mb-1">
                    <span class="text-[#F28BAB]">3er Trimestre</span>
                    <span class="text-gray-400">Sem 27-40</span>
                </div>
                <div class="w-full bg-pink-100 h-3 rounded-full overflow-hidden">
                    <div class="bg-[#F28BAB] h-3 rounded-full transition-all duration-1000" :style="{ width: progreso3 + '%' }"></div>
                </div>
            </div>
        </div>

    </MamupLayout>
</template>