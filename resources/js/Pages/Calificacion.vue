<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const form = useForm({ estrellas: 0, observacion: '' });
const hover = ref(0);

const calificar = (num) => { form.estrellas = num; };
const guardar = () => { form.post('/calificanos', { onSuccess: () => form.reset() }); };
</script>

<template>
    <MamupLayout title="Califícanos">
        <div class="bg-[#F4EBF7] rounded-2xl p-6 text-center mb-6">
            <span class="text-5xl">⭐</span>
            <h2 class="text-xl font-bold text-gray-800 mt-3">¿Te gusta MamUp?</h2>
            <p class="text-xs text-gray-500">Tu opinión nos ayuda a mejorar</p>
        </div>

        <div class="card-mamup text-center">
            <div class="flex justify-center gap-2 mb-4">
                <button v-for="i in 5" :key="i" 
                        @mouseover="hover = i" @mouseleave="hover = 0" @click="calificar(i)"
                        class="text-4xl transition-transform hover:scale-110"
                        :class="(hover || form.estrellas) >= i ? 'text-yellow-400' : 'text-gray-300'">
                    ⭐
                </button>
            </div>
            <p class="text-sm text-gray-600 font-bold mb-4">{{ form.estrellas }} estrellas</p>

            <textarea v-model="form.observacion" placeholder="Cuéntanos qué podemos mejorar (Opcional)" class="w-full bg-[#FDF2F6] rounded-xl p-3 text-sm mb-4" rows="3"></textarea>
            
            <button @click="guardar" class="btn-mamup w-full" :disabled="form.estrellas === 0">Enviar Calificación</button>
        </div>
    </MamupLayout>
</template>