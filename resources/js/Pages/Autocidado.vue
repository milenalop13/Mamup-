<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { useForm } from '@inertiajs/vue3';

defineProps({ registros: Array });

const form = useForm({
    peso: '',
    estado_animo: 'feliz',
    vasos_agua: 0,
    fecha: new Date().toISOString().split('T')[0]
});

const guardar = () => {
    form.post('/autocuidado', { onSuccess: () => form.reset('peso', 'vasos_agua') });
};
</script>

<template>
    <MamupLayout title="Autocuidado">
        <div class="bg-[#E8F5E9] rounded-2xl p-5 mb-6 text-center">
            <span class="text-4xl">🧘‍♀️</span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">Tu Bienestar</h2>
            <p class="text-xs text-gray-500">Registra cómo te sientes hoy</p>
        </div>

        <div class="card-mamup mb-6">
            <form @submit.prevent="guardar" class="space-y-4">
                <div>
                    <label class="text-sm font-bold text-gray-700">Peso (kg)</label>
                    <input v-model="form.peso" type="number" step="0.1" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3">
                </div>
                <div>
                    <label class="text-sm font-bold text-gray-700 block mb-2">¿Cómo te sientes?</label>
                    <select v-model="form.estado_animo" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3">
                        <option value="feliz">😊 Feliz</option>
                        <option value="cansada">😴 Cansada</option>
                        <option value="ansiosa">😰 Ansiosa</option>
                        <option value="energetica">⚡ Con energía</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-bold text-gray-700">Vasos de agua hoy</label>
                    <input v-model="form.vasos_agua" type="number" min="0" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3">
                </div>
                <button type="submit" class="btn-mamup w-full" :disabled="form.processing">Guardar Registro</button>
            </form>
        </div>

        <h3 class="font-bold text-gray-800 mb-3 px-2">Historial Reciente</h3>
        <div v-for="reg in registros" :key="reg.id" class="card-mamup flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-800 font-bold">{{ new Date(reg.fecha).toLocaleDateString() }}</p>
                <p class="text-xs text-gray-500">Peso: {{ reg.peso ?? '--' }}kg | Agua: {{ reg.vasos_agua }} vasos</p>
            </div>
            <span class="text-2xl">
                {{ reg.estado_animo === 'feliz' ? '😊' : reg.estado_animo === 'cansada' ? '😴' : reg.estado_animo === 'ansiosa' ? '😰' : '⚡' }}
            </span>
        </div>
    </MamupLayout>
</template>