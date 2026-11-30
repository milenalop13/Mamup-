<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
</script>

<template>
    <MamupLayout title="Consejos">
        <div class="flex gap-2 overflow-x-auto pb-2 mb-4">
            <button class="tag-pill bg-[#F28BAB] text-white">Todos</button>
            <button class="tag-pill bg-white text-gray-500 border">🥗 Nutrición</button>
            <button class="tag-pill bg-white text-gray-500 border">🏃‍♀️ Ejercicio</button>
            <button class="tag-pill bg-white text-gray-500 border">🧘‍♀️ Bienestar</button>
            <button class="tag-pill bg-white text-gray-500 border">📚 Parto</button>
        </div>

        <div class="card-mamup">
            <div class="flex items-start gap-3">
                <span class="text-3xl">😴</span>
                <div class="flex-1">
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-gray-800">Dormir bien en el 3er trimestre</h3>
                        <span class="tag-pill bg-[#E8D5F2] text-[#9C27B0]">🧘 Bienestar</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">Usa almohadas de embarazo para apoyar la barriga. Duerme sobre el lado izquierdo...</p>
                    <span class="text-xs text-gray-400 block mt-2">Sem 28-40</span>
                </div>
            </div>
        </div>
    </MamupLayout>
</template>