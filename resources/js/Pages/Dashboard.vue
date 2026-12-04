<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ref, nextTick } from 'vue';
import axios from 'axios';

defineProps({
    semanaActual: Number,
    nombreBebe: String,
    mensajeGuia: String
});

// Lógica del Chat del Bebé Guía
const chatAbierto = ref(false);
const nuevoMensaje = ref('');
const mensajes = ref([{ role: 'bebe', texto: '¡Hola mamá! ¿En qué te puedo ayudar hoy? 😊' }]);
const chatContainer = ref(null);

const enviarMensaje = async () => {
    if (!nuevoMensaje.value.trim()) return;
    
    // Agregar mensaje del usuario
    mensajes.value.push({ role: 'user', texto: nuevoMensaje.value });
    const textoAEnviar = nuevoMensaje.value;
    nuevoMensaje.value = '';

    // Bajar el scroll
    await nextTick();
    if (chatContainer.value) chatContainer.value.scrollTop = chatContainer.value.scrollHeight;

    try {
        // Llamar al backend
        const response = await axios.post('/bebe-guia', { mensaje: textoAEnviar });
        mensajes.value.push({ role: 'bebe', texto: response.data.respuesta });
    } catch (error) {
        mensajes.value.push({ role: 'bebe', texto: 'Ups, tuve un pequeño problema. Intenta de nuevo.' });
    }
    
    // Bajar el scroll
    await nextTick();
    if (chatContainer.value) chatContainer.value.scrollTop = chatContainer.value.scrollHeight;
};
</script>

<template>
    <MamupLayout title="Inicio">
        <div class="mb-6">
            <!-- CORRECCIÓN AQUÍ: Agregado el v-if para evitar el error de null -->
            <h2 class="text-2xl font-bold text-gray-800" v-if="$page.props.auth?.user">
                Hola, {{ $page.props.auth.user.name }} 👋
            </h2>
            <h2 class="text-2xl font-bold text-gray-800" v-else>
                Hola 👋
            </h2>
            
            <p class="text-gray-500 text-sm" v-if="semanaActual > 0">Semana {{ semanaActual }} de embarazo</p>
            <p class="text-gray-500 text-sm" v-else>¡Configura tu embarazo en tu perfil!</p>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <Link href="/calendario" class="bg-[#F4EBF7] rounded-2xl p-4">
                <span class="text-2xl">📅</span>
                <h3 class="font-bold text-gray-800 mt-2">Calendario</h3>
                <p class="text-xs text-gray-500">Citas y fechas</p>
            </Link>
            <Link href="/notas" class="bg-[#F4EBF7] rounded-2xl p-4">
                <span class="text-2xl">📖</span>
                <h3 class="font-bold text-gray-800 mt-2">Notas</h3>
                <p class="text-xs text-gray-500">Tu diario</p>
            </Link>
            <Link href="/consejos" class="bg-[#FFF8E1] rounded-2xl p-4">
                <span class="text-2xl">💡</span>
                <h3 class="font-bold text-gray-800 mt-2">Consejos</h3>
                <p class="text-xs text-gray-500">Semana a semana</p>
            </Link>
            <Link href="/autocuidado" class="bg-[#E8F5E9] rounded-2xl p-4">
                <span class="text-2xl">🧘‍♀️</span>
                <h3 class="font-bold text-gray-800 mt-2">Autocuidado</h3>
                <p class="text-xs text-gray-500">Bienestar</p>
            </Link>
            <Link href="/bebe" class="bg-[#FDF2F6] rounded-2xl p-4">
                <span class="text-2xl">👶</span>
                <h3 class="font-bold text-gray-800 mt-2">Desarrollo del Bebé</h3>
                <p class="text-xs text-gray-500">Tamaño: {{ nombreBebe }}</p>
            </Link>
            <Link href="/calendario" class="bg-[#E3F2FD] rounded-2xl p-4">
                <span class="text-2xl">🏥</span>
                <h3 class="font-bold text-gray-800 mt-2">Citas Médicas</h3>
                <p class="text-xs text-gray-500">Próximas citas</p>
            </Link>
        </div>

        <div class="grid grid-cols-3 gap-3">
            <Link href="/vacunas" class="bg-white rounded-2xl p-3 flex flex-col items-center shadow-sm">
                <span class="text-xl">💉</span>
                <span class="text-xs font-semibold mt-1 text-gray-600">Vacunas</span>
            </Link>
            <Link href="/historias" class="bg-white rounded-2xl p-3 flex flex-col items-center shadow-sm">
                <span class="text-xl">📖</span>
                <span class="text-xs font-semibold mt-1 text-gray-600">Historias</span>
            </Link>
            <Link href="/posparto" class="bg-white rounded-2xl p-3 flex flex-col items-center shadow-sm">
                <span class="text-xl">🌸</span>
                <span class="text-xs font-semibold mt-1 text-gray-600">Posparto</span>
            </Link>
            <Link href="/faq" class="bg-white rounded-2xl p-3 flex flex-col items-center shadow-sm">
                <span class="text-xl">❓</span>
                <span class="text-xs font-semibold mt-1 text-gray-600">FAQ</span>
            </Link>
            <Link href="/companero" class="bg-white rounded-2xl p-3 flex flex-col items-center shadow-sm">
                <span class="text-xl">👥</span>
                <span class="text-xs font-semibold mt-1 text-gray-600">Compañero</span>
            </Link>
            <Link href="/perfil-embarazo" class="bg-white rounded-2xl p-3 flex flex-col items-center shadow-sm">
                <span class="text-xl">👤</span>
                <span class="text-xs font-semibold mt-1 text-gray-600">Perfil</span>
            </Link>
        </div>

        <!-- Chat del Bebé Guía -->
        <div class="fixed bottom-24 right-4 z-20">
            <!-- Ventana de Chat -->
            <div v-if="chatAbierto" class="bg-white rounded-2xl shadow-xl mb-2 w-72 h-80 flex flex-col overflow-hidden border border-gray-100">
                <div class="bg-[#F4EBF7] p-3 flex justify-between items-center">
                    <span class="font-bold text-[#F28BAB] text-sm">Bebé Guía 👶</span>
                    <button @click="chatAbierto = false" class="text-gray-500 hover:text-red-500">✖</button>
                </div>
                
                <!-- Mensajes -->
                <div class="flex-1 p-3 overflow-y-auto bg-gray-50 flex flex-col gap-2" ref="chatContainer">
                    <div v-for="(msg, index) in mensajes" :key="index" 
                         class="max-w-[80%] p-2 rounded-xl text-sm"
                         :class="msg.role === 'user' ? 'bg-[#F28BAB] text-white self-end rounded-tr-none' : 'bg-white border text-gray-700 self-start rounded-tl-none'">
                        {{ msg.texto }}
                    </div>
                </div>

                <!-- Input -->
                <form @submit.prevent="enviarMensaje" class="p-2 border-t flex gap-2">
                    <input v-model="nuevoMensaje" type="text" placeholder="Escribe aquí..." class="flex-1 text-sm bg-gray-100 rounded-full px-3 py-2 outline-none">
                    <button type="submit" class="bg-[#F28BAB] text-white rounded-full w-8 h-8 flex items-center justify-center">➤</button>
                </form>
            </div>

            <!-- Botón flotante -->
            <div @click="chatAbierto = !chatAbierto" class="w-16 h-16 bg-[#D6BCE8] rounded-full flex items-center justify-center shadow-lg ml-auto cursor-pointer hover:scale-105 transition">
                <span class="text-3xl">👶</span>
            </div>
        </div>
    </MamupLayout>
</template>