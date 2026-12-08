<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import ModalConfirmacion from '@/Components/ModalConfirmacion.vue'; // Importamos el modal
import { useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({ 
    notas: Array,
    auth_user_id: Number 
});

const filtro = ref('todas');
const mostrandoFormulario = ref(false);
const editandoId = ref(null);

// --- LÓGICA DEL MODAL DE ELIMINAR ---
const modalAbierto = ref(false);
const notaAEliminar = ref(null);

const confirmarEliminar = (id) => {
    notaAEliminar.value = id;
    modalAbierto.value = true;
};

const eliminarNota = () => {
    useForm({}).delete(`/notas/${notaAEliminar.value}`, {
        onSuccess: () => {
            modalAbierto.value = false;
            notaAEliminar.value = null;
        }
    });
};
// ------------------------------------

const notasFiltradas = computed(() => {
    if (filtro.value === 'todas') return props.notas;
    if (filtro.value === 'personal') return props.notas.filter(n => n.user_id === props.auth_user_id && !n.compartida);
    if (filtro.value === 'compartidas') return props.notas.filter(n => n.compartida);
    return [];
});

const form = useForm({ titulo: '', contenido: '', compartida: false });

const abrirFormulario = (nota = null) => {
    if (nota) {
        editandoId.value = nota.id;
        form.titulo = nota.titulo;
        form.contenido = nota.contenido;
        form.compartida = nota.compartida;
    } else {
        editandoId.value = null;
        form.reset();
    }
    mostrandoFormulario.value = true;
};

const guardarNota = () => {
    if (editandoId.value) {
        form.put(`/notas/${editandoId.value}`, {
            onSuccess: () => { form.reset(); mostrandoFormulario.value = false; editandoId.value = null; },
        });
    } else {
        form.post('/notas', {
            onSuccess: () => { form.reset(); mostrandoFormulario.value = false; },
        });
    }
};
</script>

<template>
    <MamupLayout title="Notas">
        <!-- Filtros -->
        <div class="flex gap-2 mb-4">
            <button @click="filtro = 'todas'" :class="filtro === 'todas' ? 'bg-[#F28BAB] text-white' : 'bg-white text-gray-500 border'" class="tag-pill flex-1 py-2 text-xs">📝 Todas</button>
            <button @click="filtro = 'personal'" :class="filtro === 'personal' ? 'bg-[#F28BAB] text-white' : 'bg-white text-gray-500 border'" class="tag-pill flex-1 py-2 text-xs">🔒 Personal</button>
            <button @click="filtro = 'compartidas'" :class="filtro === 'compartidas' ? 'bg-[#F28BAB] text-white' : 'bg-white text-gray-500 border'" class="tag-pill flex-1 py-2 text-xs">👥 Compartidas</button>
        </div>

        <button @click="mostrandoFormulario ? mostrandoFormulario = false : abrirFormulario()" class="btn-mamup w-full mb-6">
            {{ mostrandoFormulario ? 'Cancelar' : '+ Nueva Nota' }}
        </button>

        <!-- Formulario -->
        <div v-if="mostrandoFormulario" class="card-mamup mb-6">
            <form @submit.prevent="guardarNota" class="space-y-3">
                <input v-model="form.titulo" type="text" placeholder="Título de la nota" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3 text-sm" required>
                <textarea v-model="form.contenido" placeholder="¿Qué sientes hoy?" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3 text-sm" rows="4" required></textarea>
                
                <div class="flex items-center gap-2 pt-2 pb-2">
                    <input type="checkbox" v-model="form.compartida" id="compartida" class="w-4 h-4 accent-[#F28BAB]">
                    <label for="compartida" class="text-sm font-semibold text-gray-600">Compartir con mi compañero/a</label>
                </div>

                <button type="submit" class="btn-mamup w-full" :disabled="form.processing">
                    {{ editandoId ? 'Actualizar Nota' : 'Guardar Nota' }}
                </button>
            </form>
        </div>

        <!-- Estado Vacío -->
        <div v-if="notasFiltradas.length === 0" class="bg-white rounded-3xl p-10 text-center shadow-sm">
            <div class="w-20 h-20 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                <span class="text-4xl text-purple-600">📖</span>
            </div>
            <h3 class="font-bold text-gray-800 text-lg">Sin notas aún</h3>
            <p class="text-sm text-gray-500 mt-1">¡Empieza a escribir tu diario del embarazo!</p>
        </div>

        <!-- Lista de Notas -->
        <div v-else class="space-y-4">
            <div v-for="nota in notasFiltradas" :key="nota.id" class="card-mamup relative">
                <div class="flex justify-between items-start mb-2">
                    <div class="flex items-center gap-2">
                        <h4 class="font-bold text-gray-800">{{ nota.titulo }}</h4>
                        <span v-if="nota.compartida" class="text-[10px] bg-pink-100 text-pink-600 font-bold px-2 py-0.5 rounded-full">👥 Compartida</span>
                        <span v-if="nota.user_id !== auth_user_id" class="text-[10px] bg-blue-100 text-blue-600 font-bold px-2 py-0.5 rounded-full">De tu pareja</span>
                    </div>
                    
                    <div class="flex gap-1" v-if="nota.user_id === auth_user_id">
                        <button @click="abrirFormulario(nota)" class="text-gray-400 text-sm hover:text-blue-500 p-1">✏️</button>
                        <!-- Aquí llamamos a confirmarEliminar en lugar del confirm() -->
                        <button @click="confirmarEliminar(nota.id)" class="text-gray-400 text-sm hover:text-red-500 p-1">🗑️</button>
                    </div>
                </div>
                <p class="text-sm text-gray-600 line-clamp-3">{{ nota.contenido }}</p>
                <span class="text-xs text-gray-400 block mt-3">{{ new Date(nota.created_at).toLocaleDateString() }}</span>
            </div>
        </div>

        <!-- AQUÍ ESTÁ EL MODAL -->
        <ModalConfirmacion 
            :show="modalAbierto" 
            title="¿Eliminar esta nota?"
            message="Esta acción borrará tu nota permanentemente."
            @close="modalAbierto = false"
            @confirm="eliminarNota"
        />

    </MamupLayout>
</template>