<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
</script>

<template>
    <MamupLayout title="Historias">
        <div class="bg-[#F4EBF7] rounded-2xl p-6 text-center mb-4">
            <span class="text-4xl">📖</span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">Comunidad MamUp</h2>
            <p class="text-xs text-gray-500">Comparte y conecta con otras mamás</p>
        </div>

        <button class="btn-mamup w-full mb-6">+ Contar mi Historia</button>

        <div class="card-mamup">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-purple-200 rounded-full flex items-center justify-center font-bold text-purple-600">C</div>
                <div>
                    <h4 class="font-bold text-sm text-gray-800">Camila P.</h4>
                    <p class="text-xs text-gray-500">Semana 32</p>
                </div>
                <span class="ml-auto text-xs text-gray-400">17 jun</span>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">El bebé guía fue mi mejor amigo</h3>
            <p class="text-sm text-gray-600 leading-relaxed">Soy nueva en MamUp y estaba perdida, pero con Bebé Guía fui descubriendo todas las funciones...</p>
            <div class="flex justify-between items-center mt-4">
                <button class="text-xs text-gray-400 flex items-center gap-1">🤍 18 Me gusta</button>
                <button class="text-xs text-[#F28BAB] font-semibold">Leer más →</button>
            </div>
        </div>
    </MamupLayout>
</template>