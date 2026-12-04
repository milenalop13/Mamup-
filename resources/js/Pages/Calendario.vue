<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { useForm } from '@inertiajs/vue3';

defineProps({ citas: Array });

const form = useForm({
    titulo: '',
    fecha_cita: '',
    nombre_doctor: '',
    notas: ''
});

const agendarCita = () => {
    form.post('/calendario', {
        onSuccess: () => form.reset(),
    });
};

const eliminarCita = (id) => {
    if (confirm('¿Eliminar esta cita?')) {
        useForm({}).delete(`/calendario/${id}`);
    }
};
</script>

<template>
    <MamupLayout title="Calendario">
        <div class="card-mamup mb-6">
            <h3 class="font-bold text-gray-800 mb-3">Agendar nueva cita</h3>
            <form @submit.prevent="agendarCita" class="space-y-3">
                <input v-model="form.titulo" type="text" placeholder="Motivo de la cita (Ej: Ecografía)" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3" required>
                <input v-model="form.fecha_cita" type="datetime-local" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3" required>
                <input v-model="form.nombre_doctor" type="text" placeholder="Nombre del doctor (Opcional)" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3">
                <textarea v-model="form.notas" placeholder="Notas adicionales (Opcional)" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3" rows="2"></textarea>
                <button type="submit" class="btn-mamup w-full" :disabled="form.processing">Guardar Cita</button>
            </form>
        </div>

        <h3 class="font-bold text-gray-800 mb-3 px-2">Mis Próximas Citas</h3>
        <div v-if="citas.length === 0" class="text-center text-gray-500 mt-4">No tienes citas agendadas.</div>
        <div v-for="cita in citas" :key="cita.id" class="bg-white rounded-2xl p-4 mb-3 shadow-sm border border-pink-50 flex justify-between items-center">
            <div>
                <h4 class="font-bold text-gray-800">{{ cita.titulo }}</h4>
                <p class="text-sm text-gray-500">{{ new Date(cita.fecha_cita).toLocaleString() }}</p>
                <p class="text-xs text-gray-400" v-if="cita.nombre_doctor">Dr(a). {{ cita.nombre_doctor }}</p>
            </div>
            <button @click="eliminarCita(cita.id)" class="text-red-400 p-2 hover:bg-red-50 rounded-full">🗑️</button>
        </div>
    </MamupLayout>
</template>