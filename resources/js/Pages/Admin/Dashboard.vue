<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
defineProps({ totalConsejos: Number, totalVacunas: Number });
</script>

<template>
    <MamupLayout title="Panel de Admin">
        <div class="bg-red-50 border border-red-200 rounded-2xl p-4 mb-6">
            <h2 class="text-red-600 font-bold">👑 Modo Administrador</h2>
            <p class="text-xs text-red-500">Solo tú puedes ver esto.</p>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="card-mamup text-center">
                <span class="text-3xl block mb-2">💡</span>
                <p class="text-2xl font-bold">{{ totalConsejos }}</p>
                <p class="text-xs text-gray-500">Consejos</p>
            </div>
            <div class="card-mamup text-center">
                <span class="text-3xl block mb-2">💉</span>
                <p class="text-2xl font-bold">{{ totalVacunas }}</p>
                <p class="text-xs text-gray-500">Vacunas</p>
            </div>
        </div>
    </MamupLayout>
</template>