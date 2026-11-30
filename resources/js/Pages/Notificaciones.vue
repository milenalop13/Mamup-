<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
</script>

<template>
    <MamupLayout title="Notificaciones">
        <div class="bg-[#F4EBF7] rounded-2xl p-4 mb-4 flex justify-between items-center">
            <div>
                <span class="text-xs font-bold text-purple-400 uppercase">Tienes</span>
                <h2 class="text-2xl font-bold text-[#F28BAB]">2 nuevas</h2>
                <p class="text-xs text-gray-500">notificaciones sin leer</p>
            </div>
            <div class="text-4xl">🔔</div>
        </div>
        <div class="text-right mb-4">
            <button class="text-xs text-[#F28BAB] font-semibold">Marcar todas como leídas</button>
        </div>

        <div class="flex gap-2 overflow-x-auto pb-2 mb-4">
            <button class="tag-pill bg-[#F28BAB] text-white">🔥 Todas</button>
            <button class="tag-pill bg-white text-gray-500 border">📅 Citas</button>
            <button class="tag-pill bg-white text-gray-500 border">💊 Bienestar</button>
        </div>

        <div class="bg-[#E8F5E9] rounded-2xl p-4 mb-3 border border-green-100 flex justify-between items-start">
            <div class="flex gap-3">
                <span class="text-2xl">💊</span>
                <div>
                    <span class="text-[10px] font-bold text-green-600 uppercase">Recordatorio</span>
                    <h4 class="font-bold text-gray-800 text-sm">¿Tomaste tus vitaminas hoy?</h4>
                    <p class="text-xs text-gray-500">Las vitaminas prenatales son esenciales cada día.</p>
                </div>
            </div>
            <div class="flex flex-col gap-2 text-gray-400">
                <button>🗑️</button>
                <button>✓</button>
            </div>
        </div>
    </MamupLayout>
</template>