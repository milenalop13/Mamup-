<script setup>
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    status: String,
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <Head title="Recuperar Contraseña" />
    <div class="min-h-screen flex flex-col items-center justify-center px-6" style="background-color: var(--mamup-bg);">
        <div class="text-center mb-6">
            <span class="text-5xl">🔑</span>
            <h1 class="text-2xl font-bold text-gray-800 mt-4">Recuperar cuenta</h1>
            <p class="text-sm text-gray-500">Ingresa tu correo para recibir el código</p>
        </div>
        <div class="w-full max-w-md bg-white rounded-3xl shadow-sm border border-pink-50 p-6">
            <div v-if="status" class="mb-4 text-sm font-medium text-green-600">{{ status }}</div>
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="text-sm font-semibold text-gray-700">Correo electrónico</label>
                    <input v-model="form.email" type="email" placeholder="tu@correo.com" class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-3 text-sm" required autofocus>
                    <InputError class="mt-1" :message="form.errors.email" />
                </div>
                <button type="submit" class="btn-mamup w-full py-3 text-sm" :disabled="form.processing">Enviar código de recuperación</button>
            </form>
            <div class="text-center mt-4">
                <Link :href="route('login')" class="text-sm text-[#F28BAB] font-semibold">← Volver al inicio de sesión</Link>
            </div>
        </div>
    </div>
</template>
