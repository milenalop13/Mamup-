<script setup>
import InputError from '@/Components/InputError.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value.focus();
            }
        },
    });
};
</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-bold text-gray-800">
                Cambiar Contraseña
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Asegúrate de usar una contraseña larga y segura.
            </p>
        </header>

        <form @submit.prevent="updatePassword" class="mt-6 space-y-4">
            <!-- Contraseña Actual -->
            <div>
                <label class="text-sm font-bold text-gray-700">Contraseña Actual</label>
                <input
                    ref="currentPasswordInput"
                    v-model="form.current_password"
                    type="password"
                    class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-3 text-sm focus:ring-2 focus:ring-pink-300"
                    autocomplete="current-password"
                />
                <InputError :message="form.errors.current_password" class="mt-1" />
            </div>

            <!-- Nueva Contraseña -->
            <div>
                <label class="text-sm font-bold text-gray-700">Nueva Contraseña</label>
                <input
                    ref="passwordInput"
                    v-model="form.password"
                    type="password"
                    class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-3 text-sm focus:ring-2 focus:ring-pink-300"
                    autocomplete="new-password"
                />
                <InputError :message="form.errors.password" class="mt-1" />
            </div>

            <!-- Confirmar Contraseña -->
            <div>
                <label class="text-sm font-bold text-gray-700">Confirmar Nueva Contraseña</label>
                <input
                    v-model="form.password_confirmation"
                    type="password"
                    class="w-full mt-1 bg-[#FDF2F6] border-none rounded-xl p-3 text-sm focus:ring-2 focus:ring-pink-300"
                    autocomplete="new-password"
                />
                <InputError :message="form.errors.password_confirmation" class="mt-1" />
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="btn-mamup w-full" :disabled="form.processing">
                    Guardar Nueva Contraseña
                </button>
            </div>

            <Transition
                enter-active-class="transition ease-in-out"
                enter-from-class="opacity-0"
                leave-active-class="transition ease-in-out"
                leave-to-class="opacity-0"
            >
                <p v-if="form.recentlySuccessful" class="text-sm text-green-600 text-center font-bold">
                    ✅ Contraseña actualizada correctamente.
                </p>
            </Transition>
        </form>
    </section>
</template>
