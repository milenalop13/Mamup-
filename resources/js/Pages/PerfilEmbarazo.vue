<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    embarazo: Object,
    semanaActual: Number
});

const form = useForm({
    nombre_bebe: props.embarazo?.nombre_bebe || '',
    fecha_ultima_menstruacion: props.embarazo?.fecha_ultima_menstruacion || '',
    fecha_probable_parto: props.embarazo?.fecha_probable_parto || '',
    genero_bebe: props.embarazo?.genero_bebe || 'sorpresa',
});

const submit = () => {
    form.post('/perfil-embarazo');
};
</script>

<template>
    <MamupLayout title="Mi Embarazo">
        <div class="bg-[#F4EBF7] rounded-2xl p-5 mb-6 text-center">
            <h2 class="text-xl font-bold text-gray-800">Información del Embarazo</h2>
            <p class="text-sm text-gray-500">Actualiza tus datos para un mejor seguimiento</p>
            <p v-if="semanaActual > 0" class="text-[#F28BAB] font-bold mt-2">Actualmente en la semana {{ semanaActual }}</p>
        </div>

        <div class="card-mamup">
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="text-sm font-bold text-gray-700">Tu nombre</label>
                    <input type="text" :value="$page.props.auth.user.name" class="w-full bg-gray-100 border-none rounded-xl p-3" disabled>
                </div>
                <div>
                    <label class="text-sm font-bold text-gray-700">Nombre del bebé</label>
                    <input v-model="form.nombre_bebe" type="text" placeholder="O deja en sorpresa 👶" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3">
                </div>
                <div>
                    <label class="text-sm font-bold text-gray-700">Fecha de última menstruación</label>
                    <input v-model="form.fecha_ultima_menstruacion" type="date" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3">
                </div>
                <div>
                    <label class="text-sm font-bold text-gray-700">Fecha probable de parto</label>
                    <input v-model="form.fecha_probable_parto" type="date" class="w-full bg-[#FDF2F6] border-none rounded-xl p-3">
                </div>
                <div>
                    <label class="text-sm font-bold text-gray-700 block mb-2">Género del bebé</label>
                    <div class="flex gap-2">
                        <button type="button" @click="form.genero_bebe = 'niña'" :class="form.genero_bebe === 'niña' ? 'bg-[#F28BAB] text-white' : 'bg-gray-100 text-gray-600'" class="flex-1 py-2 rounded-xl font-bold transition">👧 Niña</button>
                        <button type="button" @click="form.genero_bebe = 'niño'" :class="form.genero_bebe === 'niño' ? 'bg-[#F28BAB] text-white' : 'bg-gray-100 text-gray-600'" class="flex-1 py-2 rounded-xl font-bold transition">👦 Niño</button>
                        <button type="button" @click="form.genero_bebe = 'sorpresa'" :class="form.genero_bebe === 'sorpresa' ? 'bg-[#F28BAB] text-white' : 'bg-gray-100 text-gray-600'" class="flex-1 py-2 rounded-xl font-bold transition">🎁 Sorpresa</button>
                    </div>
                </div>
                
                <div v-if="embarazo?.codigo_companero" class="mt-4 p-3 bg-blue-50 rounded-xl">
                    <p class="text-xs text-blue-600 font-bold text-center">Tu código de compañero es:</p>
                    <p class="text-lg text-center font-mono font-bold text-blue-800">{{ embarazo.codigo_companero }}</p>
                </div>

                <button type="submit" class="btn-mamup w-full mt-4" :disabled="form.processing">Guardar Cambios</button>
            </form>
        </div>
    </MamupLayout>
</template>