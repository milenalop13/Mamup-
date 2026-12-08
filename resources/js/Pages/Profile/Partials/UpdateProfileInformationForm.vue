<script setup>
import InputError from '@/Components/InputError.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});

const user = usePage().props.auth.user;

const form = useForm({
    name: user.name,
    email: user.email,
    foto_perfil: null,
});
</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-bold text-gray-800">
                Información del Perfil
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Actualiza la información de tu cuenta y tu foto de perfil.
            </p>
        </header>

        <!-- IMPORTANTE: forceFormData: true es para subir la imagen -->
        <form
            @submit.prevent="form.patch(route('profile.update'), { preserveScroll: true, forceFormData: true })"
            class="mt-6 space-y-4"
        >
            <div>
                <label class="text-sm font-bold text-gray-700">Nombre</label>
                <input
                    v-model="form.name"
                    type="text"
                    class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-3 text-sm focus:ring-2 focus:ring-pink-300"
                    required
                />
                <InputError class="mt-1" :message="form.errors.name" />
            </div>

            <div>
                <label class="text-sm font-bold text-gray-700">Correo Electrónico</label>
                <input
                    v-model="form.email"
                    type="email"
                    class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-3 text-sm focus:ring-2 focus:ring-pink-300"
                    required
                />
                <InputError class="mt-1" :message="form.errors.email" />
            </div>

            <!-- Foto de Perfil -->
            <div>
                <label class="text-sm font-bold text-gray-700">Foto de Perfil</label>
                <input
                    type="file"
                    @input="form.foto_perfil = $event.target.files[0]"
                    class="mt-1 block w-full text-sm text-gray-500
                           file:mr-4 file:py-2 file:px-4
                           file:rounded-full file:border-0
                           file:text-sm file:font-semibold
                           file:bg-pink-50 file:text-pink-700
                           hover:file:bg-pink-100"
                />
                <InputError class="mt-1" :message="form.errors.foto_perfil" />
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="btn-mamup w-full" :disabled="form.processing">
                    Guardar Cambios
                </button>
            </div>

            <Transition
                enter-active-class="transition ease-in-out"
                enter-from-class="opacity-0"
                leave-active-class="transition ease-in-out"
                leave-to-class="opacity-0"
            >
                <p v-if="form.recentlySuccessful" class="text-sm text-green-600 text-center font-bold">
                    ✅ Guardado correctamente.
                </p>
            </Transition>
        </form>
    </section>
</template>