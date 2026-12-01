<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
</script>

<template>
    <MamupLayout title="Modo Compañero">
        <div class="bg-[#F4EBF7] rounded-2xl p-6 text-center mb-6">
            <span class="text-4xl">👫</span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">Modo Compañero</h2>
            <p class="text-xs text-gray-500">Acompaña a tu pareja en este hermoso viaje</p>
        </div>

        <div class="card-mamup mb-6">
            <h3 class="font-bold text-gray-800 mb-4">¿Cómo te conectas?</h3>
            <div class="space-y-4">
                <div class="flex gap-3">
                    <span class="w-6 h-6 bg-blue-400 text-white text-xs font-bold rounded flex items-center justify-center shrink-0">1</span>
                    <p class="text-sm text-gray-600">Tu pareja va a su perfil en MamUp</p>
                </div>
                <div class="flex gap-3">
                    <span class="w-6 h-6 bg-blue-400 text-white text-xs font-bold rounded flex items-center justify-center shrink-0">2</span>
                    <p class="text-sm text-gray-600">Copia el código de compañero/a de su perfil</p>
                </div>
                <div class="flex gap-3">
                    <span class="w-6 h-6 bg-blue-400 text-white text-xs font-bold rounded flex items-center justify-center shrink-0">3</span>
                    <p class="text-sm text-gray-600">Ingresa el código aquí para conectarte</p>
                </div>
            </div>
        </div>

        <div class="card-mamup">
            <label class="font-bold text-gray-800 text-sm block mb-2">Ingresa el código</label>
            <input type="text" placeholder="Ej: ABC123" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3 text-center text-lg font-bold text-gray-600 placeholder-gray-400 focus:ring-2 focus:ring-pink-300">
        </div>
    </MamupLayout>
</template>