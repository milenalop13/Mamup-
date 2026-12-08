<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({ 
    notificaciones: Array,
    notificaciones_activas: Boolean
});

const filtro = ref('todas');

const noLeidas = computed(() => props.notificaciones.filter(n => !n.leida).length);

const notificacionesFiltradas = computed(() => {
    if (filtro.value === 'todas') return props.notificaciones;
    return props.notificaciones.filter(n => n.tipo === filtro.value);
});

const toggleNotificaciones = () => { router.post('/notificaciones/toggle'); };
const marcarTodasLeidas = () => { router.post('/notificaciones/leer-todas'); };
const marcarLeida = (id) => { router.patch(`/notificaciones/${id}/leer`); };
const eliminar = (id) => { if(confirm('¿Eliminar notificación?')) router.delete(`/notificaciones/${id}`); };
</script>

<template>
    <MamupLayout title="Notificaciones">
        <!-- Banner -->
        <div class="bg-[#F4EBF7] rounded-2xl p-4 mb-4 flex justify-between items-center">
            <div>
                <span class="text-xs font-bold text-purple-400 uppercase">Tienes</span>
                <h2 class="text-2xl font-bold text-[#F28BAB]">{{ noLeidas }} nuevas</h2>
                <p class="text-xs text-gray-500">notificaciones sin leer</p>
            </div>
            <div class="text-4xl">🔔</div>
        </div>

        <!-- Switch de activar/desactivar -->
        <div class="flex items-center justify-between bg-white p-4 rounded-2xl shadow-sm border border-pink-50 mb-4">
            <span class="text-sm font-bold text-gray-700">Activar recordatorios</span>
            <button @click="toggleNotificaciones" 
                    class="w-12 h-6 rounded-full transition-colors relative"
                    :class="notificaciones_activas ? 'bg-[#F28BAB]' : 'bg-gray-300'">
                <span class="absolute top-1 left-1 w-4 h-4 bg-white rounded-full transition-transform"
                      :class="notificaciones_activas ? 'translate-x-6' : 'translate-x-0'"></span>
            </button>
        </div>

        <!-- Marcar todas como leídas -->
        <div class="text-right mb-4">
            <button @click="marcarTodasLeidas" class="text-xs text-[#F28BAB] font-semibold hover:underline">Marcar todas como leídas</button>
        </div>

        <!-- Filtros -->
        <div class="flex gap-2 overflow-x-auto pb-2 mb-4">
            <button @click="filtro = 'todas'" :class="filtro === 'todas' ? 'bg-[#F28BAB] text-white' : 'bg-white text-gray-500 border'" class="tag-pill whitespace-nowrap">🔥 Todas</button>
            <button @click="filtro = 'cita'" :class="filtro === 'cita' ? 'bg-[#F28BAB] text-white' : 'bg-white text-gray-500 border'" class="tag-pill whitespace-nowrap">📅 Citas</button>
            <button @click="filtro = 'bienestar'" :class="filtro === 'bienestar' ? 'bg-[#F28BAB] text-white' : 'bg-white text-gray-500 border'" class="tag-pill whitespace-nowrap">💊 Bienestar</button>
            <button @click="filtro = 'consejo'" :class="filtro === 'consejo' ? 'bg-[#F28BAB] text-white' : 'bg-white text-gray-500 border'" class="tag-pill whitespace-nowrap">💡 Consejos</button>
        </div>

        <!-- Lista -->
        <div v-if="notificacionesFiltradas.length === 0" class="text-center text-gray-500 mt-6">No tienes notificaciones en esta categoría.</div>

        <div v-for="noti in notificacionesFiltradas" :key="noti.id" 
             class="rounded-2xl p-4 mb-3 border flex justify-between items-start transition-all"
             :class="noti.leida ? 'bg-gray-50 border-gray-100 opacity-60' : 'bg-[#E8F5E9] border-green-100'">
            <div class="flex gap-3">
                <span class="text-2xl">
                    {{ noti.tipo === 'cita' ? '📅' : noti.tipo === 'bienestar' ? '💊' : '💡' }}
                </span>
                <div>
                    <span class="text-[10px] font-bold uppercase" :class="noti.leida ? 'text-gray-400' : 'text-green-600'">{{ noti.tipo }}</span>
                    <h4 class="font-bold text-gray-800 text-sm">{{ noti.titulo }}</h4>
                    <p class="text-xs text-gray-500">{{ noti.mensaje }}</p>
                </div>
            </div>
            <div class="flex flex-col gap-2 text-gray-400">
                <button @click="eliminar(noti.id)" class="hover:text-red-500">🗑️</button>
                <button v-if="!noti.leida" @click="marcarLeida(noti.id)" class="hover:text-green-500">✓</button>
            </div>
        </div>
    </MamupLayout>
</template>