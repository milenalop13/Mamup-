<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { useForm } from '@inertiajs/vue3';

defineProps({ registros: Array });

const form = useForm({
    peso: '',
    estado_animo: 'feliz',
    nivel_energia: 3,
    sintomas: [],
    vasos_agua: 0,
    fecha: new Date().toISOString().split('T')[0]
});

const listaSintomas = [
    { id: 'nauseas', emoji: '🤢', nombre: 'Náuseas' },
    { id: 'cansancio', emoji: '😴', nombre: 'Cansancio' },
    { id: 'patadas', emoji: '🤸‍♀️', nombre: 'Patadas' },
    { id: 'acidez', emoji: '❤️', nombre: 'Acidez' },
    { id: 'calambres', emoji: '🦵', nombre: 'Calambres' },
    { id: 'dolor_cabeza', emoji: '🤕', nombre: 'Dolor cabeza' },
    { id: 'palpitaciones', emoji: '💓', nombre: 'Palpitaciones' },
    { id: 'hinchazon', emoji: '🦶', nombre: 'Hinchazón' },
    { id: 'dificultad_respirar', emoji: '😮‍💨', nombre: 'Dificultad respirar' },
    { id: 'contracciones', emoji: '🌊', nombre: 'Contracciones' },
    { id: 'mayor_orina', emoji: '💧', nombre: 'Mayor orina' },
    { id: 'antojos', emoji: '🍎', nombre: 'Antojos' },
];

const toggleSintoma = (sintoma) => {
    if (form.sintomas.includes(sintoma)) {
        form.sintomas = form.sintomas.filter(s => s !== sintoma);
    } else {
        form.sintomas.push(sintoma);
    }
};

const guardar = () => {
    form.post('/autocuidado', { onSuccess: () => form.reset('peso', 'vasos_agua', 'sintomas') });
};
</script>

<template>
    <MamupLayout title="Autocuidado">
        <div class="bg-[#F4EBF7] rounded-2xl p-4 text-center mb-6">
            <p class="text-xs font-bold text-purple-400 uppercase">Afirmación del día</p>
            <p class="text-sm font-bold text-gray-700 mt-1 italic">"Soy fuerte, soy capaz, soy mamá. 💕"</p>
        </div>

        <div class="card-mamup">
            <form @submit.prevent="guardar" class="space-y-6">
                <div>
                    <label class="font-bold text-gray-800 mb-3 block">¿Cómo te sientes hoy?</label>
                    <div class="flex justify-between px-2">
                        <button type="button" @click="form.estado_animo = 'feliz'" class="text-3xl transition-transform hover:scale-125" :class="form.estado_animo === 'feliz' ? 'scale-125 drop-shadow-md' : 'opacity-50'">😄</button>
                        <button type="button" @click="form.estado_animo = 'bien'" class="text-3xl transition-transform hover:scale-125" :class="form.estado_animo === 'bien' ? 'scale-125 drop-shadow-md' : 'opacity-50'">🙂</button>
                        <button type="button" @click="form.estado_animo = 'regular'" class="text-3xl transition-transform hover:scale-125" :class="form.estado_animo === 'regular' ? 'scale-125 drop-shadow-md' : 'opacity-50'">😐</button>
                        <button type="button" @click="form.estado_animo = 'cansada'" class="text-3xl transition-transform hover:scale-125" :class="form.estado_animo === 'cansada' ? 'scale-125 drop-shadow-md' : 'opacity-50'">😔</button>
                        <button type="button" @click="form.estado_animo = 'mal'" class="text-3xl transition-transform hover:scale-125" :class="form.estado_animo === 'mal' ? 'scale-125 drop-shadow-md' : 'opacity-50'">😢</button>
                    </div>
                </div>

                <div>
                    <label class="font-bold text-gray-800 mb-2 block">Nivel de energía: {{ form.nivel_energia }}/5</label>
                    <div class="flex gap-2">
                        <button v-for="i in 5" :key="i" type="button" @click="form.nivel_energia = i"
                                class="flex-1 h-8 rounded-full transition-colors"
                                :class="form.nivel_energia >= i ? 'bg-[#F28BAB]' : 'bg-gray-200'">
                            <span v-if="form.nivel_energia >= i" class="text-white text-xs">⚡</span>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="font-bold text-gray-800 mb-3 block">Síntomas de hoy</label>
                    <div class="grid grid-cols-3 gap-2">
                        <button v-for="s in listaSintomas" :key="s.id" type="button" @click="toggleSintoma(s.id)"
                                class="flex flex-col items-center justify-center p-2 rounded-xl border transition-colors"
                                :class="form.sintomas.includes(s.id) ? 'bg-[#F28BAB] border-[#F28BAB] text-white' : 'bg-[#FDF2F6] border-pink-100 text-gray-600'">
                            <span class="text-xl mb-1">{{ s.emoji }}</span>
                            <span class="text-[10px] font-semibold text-center leading-tight">{{ s.nombre }}</span>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-mamup w-full mt-4" :disabled="form.processing">Guardar registro del día</button>
            </form>
        </div>
    </MamupLayout>
</template>