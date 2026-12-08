<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { useForm, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import dayjs from 'dayjs';
import 'dayjs/locale/es';

dayjs.locale('es');

const props = defineProps({
    citas: Array,
});

const hoy = dayjs();
const fechaActual = ref(dayjs());
const fechaSeleccionada = ref(dayjs());

// Generar la cuadrícula del mes
const diasDelMes = computed(() => {
    const inicioMes = fechaActual.value.startOf('month');
    const finMes = fechaActual.value.endOf('month');
    const dias = [];
    
    let diaInicio = inicioMes.day();
    if (diaInicio === 0) diaInicio = 7;
    for (let i = 1; i < diaInicio; i++) {
        dias.push(null);
    }
    
    for (let i = 1; i <= finMes.date(); i++) {
        dias.push(inicioMes.date(i));
    }
    return dias;
});

const cambiarMes = (direccion) => {
    fechaActual.value = fechaActual.value.add(direccion, 'month');
};

const citasDelDia = computed(() => {
    return props.citas.filter(cita => dayjs(cita.fecha_cita).isSame(fechaSeleccionada.value, 'day'));
});

const seleccionarDia = (dia) => {
    if (dia) {
        fechaSeleccionada.value = dia;
    }
};

// --- Lógica para Citas ---
const mostrarFormularioCita = ref(false);
const formCita = useForm({ titulo: '', fecha_cita: '', nombre_doctor: '', notas: '' });

const abrirFormularioCita = () => {
    formCita.fecha_cita = fechaSeleccionada.value.format('YYYY-MM-DDTHH:mm');
    mostrarFormularioCita.value = true;
};

const guardarCita = () => {
    formCita.post('/calendario', { onSuccess: () => { mostrarFormularioCita.value = false; formCita.reset(); } });
};

// --- Lógica para Notas ---
const mostrarFormularioNota = ref(false);
const formNota = useForm({ titulo: '', contenido: '' });

const abrirFormularioNota = () => {
    mostrarFormularioNota.value = true;
};

const guardarNota = () => {
    formNota.post('/notas', { onSuccess: () => { mostrarFormularioNota.value = false; formNota.reset(); } });
};
</script>

<template>
    <MamupLayout title="Calendario">
        <!-- Calendario -->
        <div class="bg-white rounded-3xl p-4 shadow-sm mb-6">
            <!-- Cabecera del Mes -->
            <div class="flex justify-between items-center mb-4 px-2">
                <button @click="cambiarMes(-1)" class="w-8 h-8 bg-pink-50 rounded-full flex items-center justify-center text-[#F28BAB]">←</button>
                <h2 class="font-bold text-gray-800 capitalize">{{ fechaActual.format('MMMM YYYY') }}</h2>
                <button @click="cambiarMes(1)" class="w-8 h-8 bg-pink-50 rounded-full flex items-center justify-center text-[#F28BAB]">→</button>
            </div>

            <!-- Días de la semana -->
            <div class="grid grid-cols-7 gap-1 text-center mb-2">
                <span v-for="dia in ['L', 'M', 'X', 'J', 'V', 'S', 'D']" :key="dia" class="text-xs text-gray-400 font-bold">{{ dia }}</span>
            </div>

            <!-- Cuadrícula de días -->
            <div class="grid grid-cols-7 gap-1 text-center">
                <div v-for="(dia, index) in diasDelMes" :key="index" class="py-2">
                    <button 
                        v-if="dia" 
                        @click="seleccionarDia(dia)"
                        class="w-8 h-8 rounded-full flex items-center justify-center text-sm transition-all"
                        :class="[
                            dayjs(dia).isSame(fechaSeleccionada, 'day') ? 'bg-[#F28BAB] text-white font-bold shadow-md' : 'text-gray-700 hover:bg-pink-50',
                            dayjs(dia).isSame(hoy, 'day') && !dayjs(dia).isSame(fechaSeleccionada, 'day') ? 'border border-[#F28BAB] text-[#F28BAB]' : ''
                        ]"
                    >
                        {{ dayjs(dia).date() }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Sección del día seleccionado -->
        <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
            <h3 class="font-bold text-lg text-gray-800 capitalize">{{ fechaSeleccionada.format('D [de] MMMM') }}</h3>
            <div class="flex gap-2">
                <button @click="abrirFormularioNota" class="bg-white text-[#F28BAB] border border-[#F28BAB] text-xs font-bold px-4 py-2 rounded-full shadow-sm">
                    + Añadir Nota
                </button>
                <button @click="abrirFormularioCita" class="bg-[#F28BAB] text-white text-xs font-bold px-4 py-2 rounded-full shadow-sm">
                    + Añadir Cita
                </button>
            </div>
        </div>

        <!-- Citas del día -->
        <div v-if="citasDelDia.length === 0" class="bg-white rounded-3xl p-8 text-center shadow-sm">
            <span class="text-5xl block mb-2">📅</span>
            <p class="text-sm text-gray-500">No hay citas este día</p>
        </div>

        <div v-else class="space-y-3">
            <div v-for="cita in citasDelDia" :key="cita.id" class="bg-white rounded-2xl p-4 shadow-sm border-l-4 border-[#F28BAB]">
                <h4 class="font-bold text-gray-800">{{ cita.titulo }}</h4>
                <p class="text-xs text-gray-500">{{ dayjs(cita.fecha_cita).format('HH:mm A') }}</p>
                <p class="text-xs text-gray-400" v-if="cita.nombre_doctor">Dr(a). {{ cita.nombre_doctor }}</p>
            </div>
        </div>

        <!-- MODAL: Formulario Cita -->
        <div v-if="mostrarFormularioCita" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl p-6 w-full max-w-md">
                <h3 class="font-bold text-lg mb-4">Nueva Cita</h3>
                <form @submit.prevent="guardarCita" class="space-y-3">
                    <input v-model="formCita.titulo" type="text" placeholder="Motivo (Ej: Ecografía)" class="w-full bg-gray-50 rounded-xl p-3 text-sm" required>
                    <input v-model="formCita.fecha_cita" type="datetime-local" class="w-full bg-gray-50 rounded-xl p-3 text-sm" required>
                    <input v-model="formCita.nombre_doctor" type="text" placeholder="Nombre del doctor (Opcional)" class="w-full bg-gray-50 rounded-xl p-3 text-sm">
                    <textarea v-model="formCita.notas" placeholder="Notas adicionales" class="w-full bg-gray-50 rounded-xl p-3 text-sm" rows="2"></textarea>
                    <div class="flex gap-2 mt-4">
                        <button type="button" @click="mostrarFormularioCita = false" class="flex-1 bg-gray-200 text-gray-700 font-bold py-3 rounded-xl">Cancelar</button>
                        <button type="submit" class="flex-1 bg-[#F28BAB] text-white font-bold py-3 rounded-xl">Guardar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL: Formulario Nota -->
        <div v-if="mostrarFormularioNota" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl p-6 w-full max-w-md">
                <h3 class="font-bold text-lg mb-4">Nueva Nota Rápida</h3>
                <form @submit.prevent="guardarNota" class="space-y-3">
                    <input v-model="formNota.titulo" type="text" placeholder="Título de la nota" class="w-full bg-gray-50 rounded-xl p-3 text-sm" required>
                    <textarea v-model="formNota.contenido" placeholder="¿Qué sientes hoy?" class="w-full bg-gray-50 rounded-xl p-3 text-sm" rows="4" required></textarea>
                    <div class="flex gap-2 mt-4">
                        <button type="button" @click="mostrarFormularioNota = false" class="flex-1 bg-gray-200 text-gray-700 font-bold py-3 rounded-xl">Cancelar</button>
                        <button type="submit" class="flex-1 bg-[#F28BAB] text-white font-bold py-3 rounded-xl">Guardar Nota</button>
                    </div>
                </form>
            </div>
        </div>
    </MamupLayout>
</template>