<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
</script>

<template>
    <MamupLayout title="Vacunas">
        <div class="bg-[#F4EBF7] rounded-2xl p-5 mb-4 relative overflow-hidden">
            <p class="text-xs text-purple-500 font-bold mb-1">Tu esquema de vacunación</p>
            <h2 class="text-3xl font-bold text-gray-800">0/5 aplicadas</h2>
            <div class="w-full bg-white/50 h-2 rounded-full mt-3">
                <div class="bg-[#F28BAB] h-2 rounded-full w-0"></div>
            </div>
            <div class="absolute bottom-2 right-2 text-4xl">💉</div>
        </div>

        <div class="bg-[#FFF8E1] text-yellow-800 text-xs rounded-xl p-3 mb-4 flex gap-2 border border-yellow-200">
            <span>⚠️</span>
            <p>Importante: Siempre consulta con tu médico antes de aplicarte cualquier vacuna durante el embarazo.</p>
        </div>

        <div class="space-y-3">
            <div class="card-mamup flex items-start justify-between">
                <div class="flex gap-3">
                    <span class="text-2xl">💉</span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="font-bold text-gray-800 text-sm">Toxoide Tetánico-Diftérico (Td)</h4>
                            <span class="tag-pill bg-pink-100 text-pink-500">Recomendada</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Protege contra el tétanos y la difteria...</p>
                        <div class="flex gap-2 mt-2">
                            <span class="tag-pill bg-purple-100 text-purple-500">3er trimestre</span>
                            <span class="tag-pill bg-gray-100 text-gray-500">Semanas 27-36</span>
                        </div>
                    </div>
                </div>
                <button class="w-6 h-6 rounded-full border-2 border-gray-300 mt-1"></button>
            </div>
        </div>
    </MamupLayout>
</template>