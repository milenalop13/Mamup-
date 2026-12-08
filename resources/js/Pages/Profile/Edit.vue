<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});
</script>

<template>
    <Head title="Perfil" />

    <MamupLayout title="Configurar Perfil">
        <div class="space-y-6 pb-10">
            <!-- Tarjeta de Información y Foto -->
            <div class="card-mamup">
                <UpdateProfileInformationForm
                    :must-verify-email="mustVerifyEmail"
                    :status="status"
                />
            </div>

            <!-- Tarjeta de Contraseña -->
            <div class="card-mamup">
                <UpdatePasswordForm />
            </div>
        </div>
    </MamupLayout>
</template>