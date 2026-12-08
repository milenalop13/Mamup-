<script setup>
defineProps({
    show: Boolean,
    title: { type: String, default: '¿Estás segura?' },
    message: { type: String, default: 'Esta acción no se puede deshacer.' },
    confirmText: { type: String, default: 'Sí, continuar' },
    cancelText: { type: String, default: 'Cancelar' },
});

const emit = defineEmits(['close', 'confirm']);
</script>

<template>
    <!-- Usamos v-if directo en el contenedor principal -->
    <div v-if="show" class="fixed inset-0 z-[999] flex items-center justify-center p-4">
        
        <!-- Fondo oscuro (clic para cerrar) -->
        <div class="absolute inset-0 bg-black/50" @click="emit('close')"></div>

        <!-- Tarjeta Modal -->
        <div class="bg-white rounded-3xl p-6 w-full max-w-sm text-center shadow-2xl relative z-10">
            <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
                ⚠️
            </div>
            
            <h3 class="text-xl font-bold text-gray-800">{{ title }}</h3>
            <p class="text-sm text-gray-500 mt-2">{{ message }}</p>

            <div class="flex gap-3 mt-8">
                <button 
                    @click="emit('close')" 
                    class="flex-1 bg-gray-100 text-gray-600 font-bold py-3 rounded-xl"
                >
                    {{ cancelText }}
                </button>
                <button 
                    @click="emit('confirm')" 
                    class="flex-1 bg-[#F28BAB] text-white font-bold py-3 rounded-xl shadow-md"
                >
                    {{ confirmText }}
                </button>
            </div>
        </div>
    </div>
</template>