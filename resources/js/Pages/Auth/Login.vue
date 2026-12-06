<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Iniciar Sesión" />
    <div class="min-h-screen flex flex-col items-center justify-center px-6" style="background-color: var(--mamup-bg);">
        <div class="text-center mb-8">
            <span class="text-5xl">🌸</span>
            <h1 class="text-2xl font-bold text-gray-800 mt-4">¡Bienvenida de vuelta!</h1>
            <p class="text-sm text-gray-500">Inicia sesión en tu cuenta</p>
        </div>

        <div class="w-full max-w-md bg-white rounded-3xl shadow-sm border border-pink-50 p-6">
            <!-- Botones Sociales -->
            <a href="/auth/google/redirect" class="flex items-center justify-center gap-3 w-full border border-gray-200 rounded-xl py-3 mb-3 hover:bg-gray-50 transition">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5" alt="Google">
                <span class="text-sm font-semibold text-gray-700">Continuar con Google</span>
            </a>
    

            <div class="flex items-center gap-2 mb-4">
                <div class="flex-1 h-px bg-gray-200"></div>
                <span class="text-xs text-gray-400">o</span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="text-sm font-semibold text-gray-700">Correo electrónico</label>
                    <input v-model="form.email" type="email" placeholder="tu@correo.com" class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-3 text-sm focus:ring-2 focus:ring-pink-300" required autofocus>
                    <InputError class="mt-1" :message="form.errors.email" />
                </div>
                <div>
                    <div class="flex justify-between items-center">
                        <label class="text-sm font-semibold text-gray-700">Contraseña</label>
                        <Link v-if="canResetPassword" :href="route('password.request')" class="text-xs text-[#F28BAB] font-semibold hover:underline">¿Olvidaste tu contraseña?</Link>
                    </div>
                    <input v-model="form.password" type="password" placeholder="........" class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-3 text-sm focus:ring-2 focus:ring-pink-300" required>
                    <InputError class="mt-1" :message="form.errors.password" />
                </div>
                <label class="flex items-center gap-2 text-sm text-gray-500">
                    <Checkbox v-model:checked="form.remember" name="remember" />
                    Recordarme
                </label>
                <button type="submit" class="btn-mamup w-full py-3 text-sm" :disabled="form.processing">Iniciar sesión</button>
            </form>
        </div>
        <p class="mt-6 text-sm text-gray-500">¿No tienes cuenta? <Link :href="route('register')" class="text-[#F28BAB] font-bold">Regístrate aquí</Link></p>
    </div>
</template>
