<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    user: Object
});

// Inicializamos el formulario con el tema actual del usuario
const form = useForm({
    tema_color: props.user?.tema_color || 'rosa'
});

const temas = [
    { id: 'coneja', emoji: '🐰', nombre: 'Conejita', color: 'rosa', colores: ['bg-pink-200', 'bg-pink-300', 'bg-pink-400'], bloqueado: false },
    { id: 'gatita', emoji: '🐱', nombre: 'Gatita', color: 'morado', colores: ['bg-purple-200', 'bg-purple-300', 'bg-purple-400'], bloqueado: false },
    { id: 'osito', emoji: '🐻', nombre: 'Osito', color: 'naranja', colores: ['bg-orange-200', 'bg-orange-300', 'bg-orange-400'], bloqueado: false },
    { id: 'zorro', emoji: '🦊', nombre: 'Zorrita', color: 'rojo', colores: ['bg-orange-300', 'bg-red-300', 'bg-pink-300'], bloqueado: false },
    { id: 'panda', emoji: '🐼', nombre: 'Panda', color: 'gris', colores: ['bg-gray-300', 'bg-purple-300', 'bg-purple-400'], bloqueado: false },
    { id: 'koala', emoji: '🐨', nombre: 'Koala', color: 'verde', colores: ['bg-gray-300', 'bg-green-300', 'bg-green-400'], bloqueado: true },
    { id: 'hamster', emoji: '🐹', nombre: 'Hámster', color: 'amarillo', colores: ['bg-yellow-200', 'bg-yellow-300', 'bg-yellow-400'], bloqueado: false },
    { id: 'perrito', emoji: '🐶', nombre: 'Perrito', color: 'azul', colores: ['bg-blue-200', 'bg-blue-300', 'bg-blue-400'], bloqueado: true },
];

// Cambia el color seleccionado
const seleccionarTema = (tema) => {
    if (tema.bloqueado) return alert('Este tema se desbloqueará pronto.');
    form.tema_color = tema.color;
};

// Guarda el tema en la base de datos
const guardarTema = () => {
    form.post(route('ajustes.temas.guardar'), {
        preserveScroll: true,
        onSuccess: () => {
            // Opcional: recargar la página para que se aplique el color
            window.location.reload(); 
        }
    });
};
</script>

<template>
    <MamupLayout title="Tema">
        <div v-if="$page.props.auth?.user" class="pb-10">
            
            <!-- Cuadrícula de Animalitos -->
            <div class="grid grid-cols-3 gap-3 mb-8">
                <div v-for="tema in temas" :key="tema.id" 
                     @click="seleccionarTema(tema)"
                     class="bg-white rounded-2xl p-3 flex flex-col items-center shadow-sm border-2 cursor-pointer relative transition-all hover:scale-105"
                     :class="[
                         tema.bloqueado ? 'opacity-50' : '', 
                         form.tema_color === tema.color ? 'border-[#F28BAB] shadow-md' : 'border-transparent'
                     ]">
                    
                    <span class="text-4xl mb-2">{{ tema.emoji }}</span>
                    
                    <div class="flex gap-1 mb-2">
                        <span v-for="(color, index) in tema.colores" :key="index" class="w-2.5 h-2.5 rounded-full" :class="color"></span>
                    </div>
                    
                    <span class="text-xs font-bold text-gray-600">{{ tema.nombre }}</span>
                    
                    <!-- Check si está seleccionado, o candado si está bloqueado -->
                    <span v-if="form.tema_color === tema.color" class="absolute top-2 right-2 text-[#F28BAB] text-sm">✓</span>
                    <span v-else-if="tema.bloqueado" class="absolute top-2 right-2 text-gray-400 text-sm">🔒</span>
                </div>
            </div>

            <!-- Botón de Guardar (Fijo en la parte inferior) -->
            <!-- Reemplaza el div del botón de guardar por este -->
        <div class="fixed bottom-24 left-0 right-0 px-6 z-20">
            <button 
                type="submit" 
                class="w-full text-white font-bold py-4 rounded-2xl shadow-lg transition flex justify-center items-center gap-2"
                :style="{ backgroundColor: $page.props.auth?.user?.tema_color === 'morado' ? '#A855F7' : $page.props.auth?.user?.tema_color === 'naranja' ? '#F97316' : '#F28BAB' }"
                :disabled="form.processing"
                >
                <span class="text-xl">💾</span> Guardar cambios de tema
            </button>
        </div>

        </div>
    </MamupLayout>
</template>