<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { router } from '@inertiajs/vue3';

const idiomas = [
    { codigo: 'es', nombre: 'Español', bandera: '🇪🇸' },
    { codigo: 'en', nombre: 'English', bandera: '🇺🇸' },
    { codigo: 'fr', nombre: 'Français', bandera: '🇫🇷' },
    { codigo: 'pt', nombre: 'Português', bandera: '🇧🇷' },
    { codigo: 'it', nombre: 'Italiano', bandera: '🇮🇹' },
];

const cambiarIdioma = (codigo) => {
    router.get(`/idioma/${codigo}`);
};
</script>

<template>
    <MamupLayout title="Idioma">
        <div class="card-mamup p-0 overflow-hidden divide-y divide-gray-100">
            <button v-for="idioma in idiomas" :key="idioma.codigo" @click="cambiarIdioma(idioma.codigo)" class="w-full flex items-center justify-between p-4 hover:bg-gray-50 text-left">
                <span class="text-lg">{{ idioma.bandera }} {{ idioma.nombre }}</span>
                <span v-if="$page.props.locale === idioma.codigo" class="text-[#F28BAB]">✓</span>
            </button>
        </div>
    </MamupLayout>
</template>