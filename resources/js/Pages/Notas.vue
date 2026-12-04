<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { useForm } from '@inertiajs/vue3';

defineProps({ notas: Array });

const form = useForm({
    titulo: '',
    contenido: ''
});

const guardarNota = () => {
    form.post('/notas', {
        onSuccess: () => form.reset(),
    });
};

const eliminarNota = (id) => {
    if (confirm('¿Eliminar esta nota?')) {
        useForm({}).delete(`/notas/${id}`);
    }
};
</script>

<template>
    <MamupLayout title="Mi Diario">
        <div class="card-mamup mb-6">
            <h3 class="font-bold text-gray-800 mb-3">Escribir nueva nota</h3>
            <form @submit.prevent="guardarNota" class="space-y-3">
                <input v-model="form.titulo" type="text" placeholder="Título de la nota" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3" required>
                <textarea v-model="form.contenido" placeholder="¿Qué sientes hoy?" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3" rows="4" required></textarea>
                <button type="submit" class="btn-mamup w-full" :disabled="form.processing">Guardar Nota</button>
            </form>
        </div>

        <div v-for="nota in notas" :key="nota.id" class="card-mamup">
            <div class="flex justify-between items-start mb-2">
                <h4 class="font-bold text-gray-800">{{ nota.titulo }}</h4>
                <button @click="eliminarNota(nota.id)" class="text-red-400 text-sm">🗑️</button>
            </div>
            <p class="text-sm text-gray-600">{{ nota.contenido }}</p>
            <span class="text-xs text-gray-400 block mt-2">{{ new Date(nota.created_at).toLocaleDateString() }}</span>
        </div>
    </MamupLayout>
</template>