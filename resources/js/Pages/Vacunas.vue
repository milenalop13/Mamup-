<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    vacunas: Array,
    aplicadas: Array,
    tipo: String
});

const totalAplicadas = computed(() => props.aplicadas.length);
const totalVacunas = computed(() => props.vacunas.length);

const toggleVacuna = (id) => { router.post(`/vacunas/${id}/toggle`); };

// Formulario
const mostrarFormulario = ref(false);
const editandoId = ref(null);
const form = useForm({ nombre: '', edad_recomendada: '', descripcion: '', tipo: props.tipo });

const abrirFormulario = (vacuna = null) => {
    if (vacuna) {
        editandoId.value = vacuna.id;
        form.nombre = vacuna.nombre;
        form.edad_recomendada = vacuna.edad_recomendada;
        form.descripcion = vacuna.descripcion;
    } else {
        editandoId.value = null;
        form.reset();
    }
    mostrarFormulario.value = true;
};

const guardar = () => {
    if (editandoId.value) {
        form.put(`/vacunas/${editandoId.value}`, { onSuccess: () => { mostrarFormulario.value = false; form.reset(); } });
    } else {
        form.post('/vacunas', { onSuccess: () => { mostrarFormulario.value = false; form.reset(); } });
    }
};

const eliminar = (id) => { if(confirm('¿Eliminar esta vacuna?')) useForm({}).delete(`/vacunas/${id}`); };
</script>

<template>
    <MamupLayout title="Vacunas">
        <div class="bg-[#F4EBF7] rounded-2xl p-5 mb-4 relative overflow-hidden">
            <p class="text-xs text-purple-500 font-bold mb-1">Esquema de vacunación ({{ tipo === 'madre' ? 'Madre' : 'Bebé' }})</p>
            <h2 class="text-3xl font-bold text-gray-800">{{ totalAplicadas }}/{{ totalVacunas }} aplicadas</h2>
            <div class="w-full bg-white/50 h-2 rounded-full mt-3">
                <div class="bg-[#F28BAB] h-2 rounded-full transition-all duration-500" :style="{ width: (totalAplicadas / totalVacunas * 100) + '%' }"></div>
            </div>
            <div class="absolute bottom-2 right-2 text-4xl">💉</div>
        </div>

        <div class="bg-[#FFF8E1] text-yellow-800 text-xs rounded-xl p-3 mb-4 flex gap-2 border border-yellow-200">
            <span>⚠️</span>
            <p>Importante: Siempre consulta con tu médico antes de aplicarte cualquier vacuna.</p>
        </div>

        <button @click="abrirFormulario()" class="btn-mamup w-full mb-4 py-2 text-sm">+ Agregar Vacuna</button>

        <!-- Modal de Formulario -->
        <div v-if="mostrarFormulario" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl p-6 w-full max-w-md">
                <h3 class="font-bold text-lg mb-4">{{ editandoId ? 'Editar Vacuna' : 'Agregar Nueva Vacuna' }}</h3>
                <form @submit.prevent="guardar" class="space-y-3">
                    <input v-model="form.nombre" type="text" placeholder="Nombre de la vacuna" class="w-full bg-gray-50 rounded-xl p-3 text-sm" required>
                    <input v-model="form.edad_recomendada" type="text" placeholder="Edad recomendada (Ej: 2 meses)" class="w-full bg-gray-50 rounded-xl p-3 text-sm" required>
                    <textarea v-model="form.descripcion" placeholder="Descripción de la vacuna" class="w-full bg-gray-50 rounded-xl p-3 text-sm" rows="2"></textarea>
                    <div class="flex gap-2 mt-4">
                        <button type="button" @click="mostrarFormulario = false" class="flex-1 bg-gray-200 text-gray-700 font-bold py-3 rounded-xl">Cancelar</button>
                        <button type="submit" class="flex-1 bg-[#F28BAB] text-white font-bold py-3 rounded-xl">Guardar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Lista de Vacunas -->
        <div class="space-y-3">
            <div v-for="vacuna in vacunas" :key="vacuna.id" class="card-mamup flex items-start justify-between">
                <div class="flex gap-3">
                    <span class="text-2xl">💉</span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="font-bold text-gray-800 text-sm">{{ vacuna.nombre }}</h4>
                            <span class="tag-pill bg-pink-100 text-pink-500">Recomendada</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">{{ vacuna.descripcion }}</p>
                        <div class="flex gap-2 mt-2">
                            <span class="tag-pill bg-gray-100 text-gray-500">{{ vacuna.edad_recomendada }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-2 items-center">
                    <!-- Botón de aplicar vacuna -->
                    <button @click="toggleVacuna(vacuna.id)"
                        class="w-8 h-8 rounded-full border-2 flex items-center justify-center transition-colors"
                        :class="aplicadas.includes(vacuna.id) ? 'bg-green-500 border-green-500 text-white' : 'border-gray-300'">
                        <span v-if="aplicadas.includes(vacuna.id)">✓</span>
                    </button>
                    
                      <!-- Editar y Eliminar (Ahora más grandes) -->
                    <div class="flex gap-2 mt-1">
                        <button @click="abrirFormulario(vacuna)" class="text-lg hover:scale-110 transition-transform">✏️</button>
                        <button @click="eliminar(vacuna.id)" class="text-lg hover:scale-110 transition-transform">🗑️</button>
                    </div>
                </div>
            </div>
        </div>
    </MamupLayout>
</template>