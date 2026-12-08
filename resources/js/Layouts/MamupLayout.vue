<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    title: String,
});

const page = usePage();

// Definimos los colores de cada tema
const temasColores = {
    rosa: { bg: '#FFF8FA', primary: '#F28BAB', light: '#FDF2F6' },
    morado: { bg: '#FAF5FF', primary: '#A855F7', light: '#F3E8FF' },
    naranja: { bg: '#FFF7ED', primary: '#F97316', light: '#FFEDD5' },
    rojo: { bg: '#FEF2F2', primary: '#EF4444', light: '#FEE2E2' },
    gris: { bg: '#F9FAFB', primary: '#6B7280', light: '#F3F4F6' },
    amarillo: { bg: '#FEFCE8', primary: '#EAB308', light: '#FEF9C3' },
    verde: { bg: '#F0FDF4', primary: '#22C55E', light: '#DCFCE7' },
    azul: { bg: '#EFF6FF', primary: '#3B82F6', light: '#DBEAFE' }
};

// Obtenemos el tema actual del usuario o usamos rosa por defecto
const temaActual = computed(() => {
    const colorGuardado = page.props.auth?.user?.tema_color || 'rosa';
    return temasColores[colorGuardado] || temasColores['rosa'];
});
</script>

<template>
    <div class="min-h-screen pb-24" :style="{ backgroundColor: temaActual.bg }">
        <!-- Header -->
        <header class="flex items-center justify-between px-6 py-4 bg-white/50 backdrop-blur-md sticky top-0 z-10">
            <!-- Botón Volver y Título -->
            <div class="flex items-center gap-3">
                <Link href="/dashboard" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </Link>
                <h1 class="text-xl font-bold text-gray-800">{{ title }}</h1>
            </div>

            <!-- Iconos de la derecha (Solo Campanita y Ajustes) -->
            <div class="flex gap-2 items-center">
                <!-- Campanita de Notificaciones -->
                <Link href="/notificaciones" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm relative">
                    <span class="text-xl">🔔</span>
                    <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-pink-500 rounded-full border-2 border-white"></span>
                </Link>
                
                <!-- Botón de Ajustes (Engranaje) -->
                <Link href="/ajustes" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm">
                    <span class="text-xl">⚙️</span>
                </Link>
            </div>
        </header>

        <!-- Main Content -->
        <main class="px-5 mt-4">
            <slot />
        </main>

        <!-- Bottom Navigation -->
        <nav class="nav-bottom">
            <Link href="/dashboard" class="nav-item" :class="{ active: $page.url === '/dashboard' }">
                <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Inicio</span>
            </Link>
            
            <Link href="/calendario" class="nav-item" :class="{ active: $page.url === '/calendario' }">
                <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Calendario</span>
            </Link>
            
            <Link href="/notas" class="nav-item" :class="{ active: $page.url === '/notas' }">
                <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span>Notas</span>
            </Link>
            
            <Link href="/autocuidado" class="nav-item" :class="{ active: $page.url === '/autocuidado' }">
                <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                <span>Cuidado</span>
            </Link>
            
            <Link href="/bebe" class="nav-item" :class="{ active: $page.url === '/bebe' }">
                <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Bebé</span>
            </Link>
        </nav>

        <!-- Alertas Flash (Mensajes de éxito) -->
        <div v-if="$page.props.flash?.success" class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 bg-green-500 text-white px-6 py-3 rounded-full shadow-lg flex items-center gap-2 animate-bounce">
            <span>✅</span>
            <span class="text-sm font-bold">{{ $page.props.flash.success }}</span>
        </div>
    </div>
</template>