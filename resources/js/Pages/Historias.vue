<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({ historias: Array });
const mostrandoFormulario = ref(false);
const editandoId = ref(null);
const form = useForm({ titulo: '', contenido: '' });

const abrirFormulario = (historia = null) => {
    if (historia) {
        editandoId.value = historia.id;
        form.titulo = historia.titulo;
        form.contenido = historia.contenido;
    } else {
        editandoId.value = null;
        form.reset();
    }
    mostrandoFormulario.value = true;
};

const guardar = () => {
    if (editandoId.value) {
        form.put(`/historias/${editandoId.value}`, { onSuccess: () => { mostrandoFormulario.value = false; form.reset(); } });
    } else {
        form.post('/historias', { onSuccess: () => { mostrandoFormulario.value = false; form.reset(); } });
    }
};

const darLike = (id) => { router.post(`/historias/${id}/like`); };
const eliminar = (id) => { if(confirm('¿Eliminar esta historia?')) router.delete(`/historias/${id}`); };
</script>

<template>
    <MamupLayout title="Historias">
        <div class="bg-[#F4EBF7] rounded-2xl p-6 text-center mb-4">
            <span class="text-4xl">📖</span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">Comunidad MamUp</h2>
            <p class="text-xs text-gray-500">Comparte y conecta con otras mamás</p>
        </div>

        <button @click="abrirFormulario()" class="btn-mamup w-full mb-6">+ Contar mi Historia</button>

        <!-- Modal de Formulario -->
        <div v-if="mostrandoFormulario" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl p-6 w-full max-w-md">
                <h3 class="font-bold text-lg mb-4">{{ editandoId ? 'Editar Historia' : 'Nueva Historia' }}</h3>
                <form @submit.prevent="guardar" class="space-y-3">
                    <input v-model="form.titulo" type="text" placeholder="Título" class="w-full bg-gray-50 rounded-xl p-3 text-sm" required>
                    <textarea v-model="form.contenido" placeholder="Tu experiencia..." class="w-full bg-gray-50 rounded-xl p-3 text-sm" rows="4" required></textarea>
                    <div class="flex gap-2 mt-4">
                        <button type="button" @click="mostrandoFormulario = false" class="flex-1 bg-gray-200 text-gray-700 font-bold py-3 rounded-xl">Cancelar</button>
                        <button type="submit" class="flex-1 bg-[#F28BAB] text-white font-bold py-3 rounded-xl">Publicar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Lista de Historias -->
        <div v-for="historia in historias" :key="historia.id" class="card-mamup">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-purple-200 rounded-full flex items-center justify-center font-bold text-purple-600 uppercase">{{ historia.user.name.charAt(0) }}</div>
                <div>
                    <h4 class="font-bold text-sm text-gray-800">{{ historia.user.name }}</h4>
                    <p class="text-xs text-gray-500">Semana {{ historia.semana }}</p>
                </div>
                <div class="ml-auto flex gap-2">
                    <button @click="abrirFormulario(historia)" class="text-gray-400 hover:text-blue-500">✏️</button>
                    <button @click="eliminar(historia.id)" class="text-gray-400 hover:text-red-500">🗑️</button>
                </div>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">{{ historia.titulo }}</h3>
            <p class="text-sm text-gray-600 leading-relaxed">{{ historia.contenido }}</p>
            <div class="flex justify-between items-center mt-4">
                <button @click="darLike(historia.id)" class="text-xs text-gray-500 flex items-center gap-1 hover:text-pink-500 transition">
                    🤍 {{ historia.me_gusta }} Me gusta
                </button>
            </div>
        </div>
    </MamupLayout>
</template>
