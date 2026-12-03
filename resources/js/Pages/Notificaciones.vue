<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ notificaciones: Array });

const noLeidas = computed(() => props.notificaciones.filter(n => !n.leida).length);

const marcarLeida = (id) => { router.patch(`/notificaciones/${id}/leer`); };
const eliminar = (id) => { if(confirm('¿Eliminar notificación?')) router.delete(`/notificaciones/${id}`); };
</script>

<template>
    <MamupLayout title="Notificaciones">
        <div class="bg-[#F4EBF7] rounded-2xl p-4 mb-4 flex justify-between items-center">
            <div>
                <span class="text-xs font-bold text-purple-400 uppercase">Tienes</span>
                <h2 class="text-2xl font-bold text-[#F28BAB]">{{ noLeidas }} nuevas</h2>
                <p class="text-xs text-gray-500">notificaciones sin leer</p>
            </div>
            <div class="text-4xl">🔔</div>
        </div>

        <div v-if="notificaciones.length === 0" class="text-center text-gray-500 mt-6">No tienes notificaciones por ahora.</div>

        <div v-for="noti in notificaciones" :key="noti.id" 
             class="rounded-2xl p-4 mb-3 border flex justify-between items-start transition-all"
             :class="noti.leida ? 'bg-gray-50 border-gray-100 opacity-60' : 'bg-[#E8F5E9] border-green-100'">
            <div class="flex gap-3">
                <span class="text-2xl">💊</span>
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