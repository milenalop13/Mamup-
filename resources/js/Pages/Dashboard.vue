<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    semanaActual: Number,
    nombreBebe: String
});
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
                <p class="text-xs text-gray-500">Semana a semana</p>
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

        <div class="fixed bottom-24 right-4 z-20">
            <div class="bg-white rounded-2xl p-4 shadow-lg mb-2 max-w-[200px] text-sm relative">
                <span class="font-bold text-pink-500 text-xs block mb-1">Bebé Guía</span>
                ¿Ya revisaste tus próximas citas médicas? 🏥
                <div class="absolute -bottom-2 right-6 w-4 h-4 bg-white transform rotate-45"></div>
            </div>
            <div class="w-16 h-16 bg-[#D6BCE8] rounded-full flex items-center justify-center shadow-lg ml-auto cursor-pointer">
                <span class="text-3xl">👶</span>
            </div>
        </div>
    </MamupLayout>
</template>