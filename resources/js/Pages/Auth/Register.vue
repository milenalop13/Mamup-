<script setup>
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    apellido: '',
    email: '',
    telefono: '',
    password: '',
    password_confirmation: '',
    fecha_nacimiento: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Crear Cuenta" />
    <div class="min-h-screen flex flex-col items-center justify-center py-8 px-6" style="background-color: var(--mamup-bg);">
        <div class="text-center mb-6">
            <span class="text-5xl">🌸</span>
            <h1 class="text-2xl font-bold text-gray-800 mt-2">Crea tu cuenta</h1>
            <p class="text-sm text-gray-500">Únete a MamUp y acompaña tu embarazo</p>
        </div>

        <div class="w-full max-w-md bg-white rounded-3xl shadow-sm border border-pink-50 p-6">
            <a href="/auth/google/redirect" class="flex items-center justify-center gap-3 w-full border border-gray-200 rounded-xl py-3 mb-4 hover:bg-gray-50 transition">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5" alt="Google">
                <span class="text-sm font-semibold text-gray-700">Continuar con Google</span>
            </a>
            
            <div class="flex items-center gap-2 mb-4">
                <div class="flex-1 h-px bg-gray-200"></div><span class="text-xs text-gray-400">o</span><div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <form @submit.prevent="submit" class="space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-gray-600">Nombre</label>
                        <input v-model="form.name" type="text" placeholder="Tu nombre" class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-2.5 text-sm" required>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-600">Apellido</label>
                        <input v-model="form.apellido" type="text" placeholder="Tu apellido" class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600">Correo electrónico</label>
                    <input v-model="form.email" type="email" placeholder="tu@correo.com" class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-2.5 text-sm" required>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600">Teléfono</label>
                    <input v-model="form.telefono" type="text" placeholder="+57 300 000 0000" class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-2.5 text-sm">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600">Contraseña</label>
                    <input v-model="form.password" type="password" placeholder="........" class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-2.5 text-sm" required>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600">Confirmar contraseña</label>
                    <input v-model="form.password_confirmation" type="password" placeholder="........" class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-2.5 text-sm" required>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600">Fecha de nacimiento</label>
                    <input v-model="form.fecha_nacimiento" type="date" class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-2.5 text-sm">
                </div>
                
                <InputError :message="form.errors.email" />
                <InputError :message="form.errors.password" />
                
                <button type="submit" class="btn-mamup w-full py-3 text-sm mt-2" :disabled="form.processing">Crear cuenta</button>
            </form>
        </div>
        <p class="mt-6 text-sm text-gray-500">¿Ya tienes cuenta? <Link :href="route('login')" class="text-[#F28BAB] font-bold">Inicia sesión</Link></p>
    </div>
</template>