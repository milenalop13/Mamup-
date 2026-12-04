<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({ codigo: String });

const form = useForm({ codigo: '' });
const vincular = () => { form.post('/companero'); };
</script>

<template>
    <MamupLayout title="Modo Compañero">
        <div class="bg-[#F4EBF7] rounded-2xl p-6 text-center mb-6">
            <span class="text-4xl">👫</span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">Modo Compañero</h2>
            <p class="text-xs text-gray-500">Acompaña a tu pareja en este hermoso viaje</p>
        </div>

        <div v-if="codigo" class="card-mamup text-center mb-6">
            <p class="text-sm font-bold text-gray-600 mb-2">Tu código para compartir es:</p>
            <div class="bg-blue-50 text-blue-600 font-mono text-2xl font-bold py-3 rounded-xl">{{ codigo }}</div>
            <p class="text-xs text-gray-400 mt-2">Pásale este código a tu pareja para que se conecte.</p>
        </div>

        <div class="card-mamup mb-6">
            <h3 class="font-bold text-gray-800 mb-4">¿Cómo te conectas?</h3>
            <p class="text-sm text-gray-600 mb-4">Si eres el compañero/a, ingresa el código que te dio la mamá.</p>
            <form @submit.prevent="vincular">
                <input v-model="form.codigo" type="text" placeholder="Ej: ABC123" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3 text-center text-lg font-bold text-gray-600 placeholder-gray-400 mb-4" required>
                <p v-if="form.errors.codigo" class="text-red-500 text-xs text-center mb-2">{{ form.errors.codigo }}</p>
                <button type="submit" class="btn-mamup w-full" :disabled="form.processing">Conectarme</button>
            </form>
        </div>
    </MamupLayout>
</template>