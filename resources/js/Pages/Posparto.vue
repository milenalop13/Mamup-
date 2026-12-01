<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
</script>

<template>
    <MamupLayout title="Posparto">
        <div class="bg-[#F4EBF7] rounded-2xl p-6 text-center mb-6">
            <span class="text-4xl">🌸</span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">Guía Posparto</h2>
            <p class="text-xs text-gray-500">Todo lo que necesitas saber para este nuevo capítulo</p>
        </div>

        <div class="space-y-3">
            <div class="bg-[#E8F5E9] rounded-2xl p-4 flex justify-between items-center cursor-pointer">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">🌿</span>
                    <div>
                        <h4 class="font-bold text-gray-800">Recuperación Física</h4>
                        <p class="text-xs text-green-600">4 temas</p>
                    </div>
                </div>
                <span class="text-green-600">▼</span>
            </div>
            <div class="card-mamup flex justify-between items-center">
                <span class="text-sm font-semibold text-gray-700">Descanso y cicatrización</span>
                <span class="text-gray-400">▼</span>
            </div>
            <div class="card-mamup flex justify-between items-center">
                <span class="text-sm font-semibold text-gray-700">Hemorragia posparto (loquios)</span>
                <span class="text-gray-400">▼</span>
            </div>
        </div>
    </MamupLayout>
</template>