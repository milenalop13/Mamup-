<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    historias: Array,
    semanaActual: Number
});

const mostrandoFormulario = ref(false);

const form = useForm({
    titulo: '',
    contenido: '',
    semana: props.semanaActual
});

const publicar = () => {
    form.post('/historias', {
        onSuccess: () => {
            form.reset();
            mostrandoFormulario.value = false;
        }
    });
};
</script>

<template>
    <MamupLayout title="Historias">
        <div class="bg-[#F4EBF7] rounded-2xl p-6 text-center mb-4">
            <span class="text-4xl">📖</span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">Comunidad MamUp</h2>
            <p class="text-xs text-gray-500">Comparte y conecta con otras mamás</p>
        </div>

        <button @click="mostrandoFormulario = !mostrandoFormulario" class="btn-mamup w-full mb-6">
            {{ mostrandoFormulario ? 'Cancelar' : '+ Contar mi Historia' }}
        </button>

        <!-- Formulario para crear -->
        <div v-if="mostrandoFormulario" class="card-mamup mb-6">
            <form @submit.prevent="publicar" class="space-y-3">
                <input v-model="form.titulo" type="text" placeholder="Título de tu historia" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3" required>
                <textarea v-model="form.contenido" placeholder="Escribe tu experiencia..." class="w-full bg-[#FDF2F6] border-none rounded-xl p-3" rows="4" required></textarea>
                <button type="submit" class="btn-mamup w-full" :disabled="form.processing">Publicar Historia</button>
            </form>
        </div>

        <!-- Lista de Historias -->
        <div v-for="historia in historias" :key="historia.id" class="card-mamup">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-purple-200 rounded-full flex items-center justify-center font-bold text-purple-600 uppercase">
                    {{ historia.user.name.charAt(0) }}
                </div>
                <div>
                    <h4 class="font-bold text-sm text-gray-800">{{ historia.user.name }}</h4>
                    <p class="text-xs text-gray-500">Semana {{ historia.semana }}</p>
                </div>
                <span class="ml-auto text-xs text-gray-400">{{ new Date(historia.created_at).toLocaleDateString() }}</span>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">{{ historia.titulo }}</h3>
            <p class="text-sm text-gray-600 leading-relaxed">{{ historia.contenido }}</p>
            <div class="flex justify-between items-center mt-4">
                <button class="text-xs text-gray-400 flex items-center gap-1">🤍 {{ historia.me_gusta }} Me gusta</button>
            </div>
        </div>
        
        <div v-if="historias.length === 0" class="text-center text-gray-500 mt-6">Aún no hay historias. ¡Sé la primera en contar la tuya!</div>
    </MamupLayout>
</template>