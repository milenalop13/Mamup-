<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({ user: Object });

const mostrarDesactivar = ref(false);
const mostrarEliminar = ref(false);
const passwordEliminar = ref('');

const cerrarSesion = () => { router.post(route('logout')); };
const desactivarCuenta = () => { router.post(route('cuenta.desactivar')); };
const eliminarCuenta = () => {
    router.delete(route('cuenta.eliminar'), {
        data: { password: passwordEliminar.value },
        onFinish: () => { mostrarEliminar.value = false; passwordEliminar.value = ''; }
    });
};

const compartirApp = () => {
    if (navigator.share) {
        navigator.share({ title: 'MamUp', text: '¡Acompáñame!', url: window.location.origin });
    } else {
        navigator.clipboard.writeText(window.location.origin);
        alert('¡Enlace copiado!');
    }
};
</script>

<template>
    <MamupLayout title="Ajustes">
        <!-- Perfil -->
        <div class="card-mamup flex flex-col items-center text-center">
            <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center text-4xl mb-3 shadow-inner relative">
                <img 
                    v-if="user.foto_perfil" 
                    :src="`/storage/${user.foto_perfil}`" 
                    class="w-full h-full object-cover rounded-full" 
                    alt="Perfil"
                >
                <span v-else>
                    {{ user.avatar === 'coneja' ? '🐰' : user.avatar === 'gatita' ? '🐱' : '🐻' }}
                </span>
                <Link href="/profile" class="absolute -bottom-1 -right-1 bg-[#F28BAB] text-white w-7 h-7 rounded-full flex items-center justify-center text-xs border-2 border-white z-10 shadow-sm">
                    📷
                </Link>
            </div>
            
            <h2 class="text-xl font-bold text-gray-800">{{ user.name }} {{ user.apellido }}</h2>
            <p class="text-xs text-gray-500 mb-4">{{ user.email }}</p>
            <Link href="/perfil-embarazo" class="btn-mamup w-full py-2 text-sm">Configurar perfil</Link>
        </div>

        <!-- Personalizar -->
        <h3 class="text-xs font-bold text-gray-400 uppercase mt-6 mb-2 px-2">Personalizar</h3>
        <div class="card-mamup p-0 overflow-hidden divide-y divide-gray-100">
            <Link href="/ajustes/temas" class="flex items-center justify-between p-4 hover:bg-gray-50">
                <div class="flex items-center gap-3"><span class="text-xl bg-purple-50 p-2 rounded-lg">🎨</span><span class="font-semibold text-gray-700">Tema</span></div>
                <span class="text-sm text-gray-400 capitalize">{{ user.tema_color }} ></span>
            </Link>
            <Link href="/autocuidado" class="flex items-center justify-between p-4 hover:bg-gray-50">
                <div class="flex items-center gap-3"><span class="text-xl bg-pink-50 p-2 rounded-lg">😊</span><span class="font-semibold text-gray-700">Síntomas y estado de ánimo</span></div>
                <span class="text-gray-400">></span>
            </Link>
            <Link href="/companero" class="flex items-center justify-between p-4 hover:bg-gray-50">
                <div class="flex items-center gap-3"><span class="text-xl bg-red-50 p-2 rounded-lg">🤝</span><span class="font-semibold text-gray-700">Modo compañero/a</span></div>
                <span class="text-gray-400">></span>
            </Link>
        </div>

        <!-- Recordatorios -->
        <h3 class="text-xs font-bold text-gray-400 uppercase mt-6 mb-2 px-2">Recordatorios</h3>
        <div class="card-mamup p-0 overflow-hidden divide-y divide-gray-100">
            <Link href="/notificaciones" class="flex items-center justify-between p-4 hover:bg-gray-50">
                <div class="flex items-center gap-3"><span class="text-xl bg-orange-50 p-2 rounded-lg">🔔</span><span class="font-semibold text-gray-700">Notificaciones</span></div>
                <span class="text-xs text-gray-400">Citas y vacunas ></span>
            </Link>
            <Link href="/calendario" class="flex items-center justify-between p-4 hover:bg-gray-50">
                <div class="flex items-center gap-3"><span class="text-xl bg-blue-50 p-2 rounded-lg">📅</span><span class="font-semibold text-gray-700">Citas médicas</span></div>
                <span class="text-gray-400">></span>
            </Link>
            <Link href="/vacunas" class="flex items-center justify-between p-4 hover:bg-gray-50">
                <div class="flex items-center gap-3"><span class="text-xl bg-green-50 p-2 rounded-lg">💉</span><span class="font-semibold text-gray-700">Vacunas</span></div>
                <span class="text-gray-400">></span>
            </Link>
        </div>

        <!-- Cuenta y Datos -->
        <h3 class="text-xs font-bold text-gray-400 uppercase mt-6 mb-2 px-2">Cuenta y datos</h3>
        <div class="card-mamup p-0 overflow-hidden divide-y divide-gray-100">
            <!-- Contraseña -->
            <Link href="/profile" class="flex items-center justify-between p-4 hover:bg-gray-50">
                <div class="flex items-center gap-3"><span class="text-xl bg-indigo-50 p-2 rounded-lg">🔒</span><span class="font-semibold text-gray-700">Contraseña</span></div>
                <span class="text-gray-400">></span>
            </Link>
            <!-- Privacidad -->
            <Link href="/privacidad" class="flex items-center justify-between p-4 hover:bg-gray-50">
                <div class="flex items-center gap-3"><span class="text-xl bg-purple-50 p-2 rounded-lg">🛡️</span><span class="font-semibold text-gray-700">Privacidad</span></div>
                <span class="text-gray-400">></span>
            </Link>
            <!-- Compartir -->
            <button @click="compartirApp" class="w-full flex items-center justify-between p-4 hover:bg-gray-50 text-left">
                <div class="flex items-center gap-3"><span class="text-xl bg-pink-50 p-2 rounded-lg">🔗</span><span class="font-semibold text-gray-700">Compartir con mis amigos</span></div>
            </button>
        </div>

        <!-- General -->
        <h3 class="text-xs font-bold text-gray-400 uppercase mt-6 mb-2 px-2">General</h3>
        <div class="card-mamup p-0 overflow-hidden divide-y divide-gray-100">
            <Link href="/idiomas" class="flex items-center justify-between p-4 hover:bg-gray-50">
                <div class="flex items-center gap-3">
                    <span class="text-xl bg-blue-50 p-2 rounded-lg">🌐</span>
                    <span class="font-semibold text-gray-700">Idioma</span>
                </div>
                <span class="text-sm text-gray-400 capitalize">
                    {{ 
                        $page.props.locale === 'es' ? 'Español' : 
                        $page.props.locale === 'en' ? 'English' : 
                        $page.props.locale === 'fr' ? 'Français' : 
                        $page.props.locale === 'pt' ? 'Português' : 
                        $page.props.locale === 'it' ? 'Italiano' : 'Español'
                    }} > 
                </span>
            </Link>
            <Link href="/calendario" class="flex items-center justify-between p-4 hover:bg-gray-50">
                <div class="flex items-center gap-3"><span class="text-xl bg-green-50 p-2 rounded-lg">📆</span><span class="font-semibold text-gray-700">Calendario</span></div>
                <span class="text-gray-400">></span>
            </Link>
            <Link href="/historias" class="flex items-center justify-between p-4 hover:bg-gray-50">
                <div class="flex items-center gap-3"><span class="text-xl bg-purple-50 p-2 rounded-lg">📖</span><span class="font-semibold text-gray-700">Historias de la comunidad</span></div>
                <span class="text-gray-400">></span>
            </Link>
        </div>

                <!-- Solo visible para Administradores -->
        <div v-if="user.rol === 'admin'" class="mt-6">
            <h3 class="text-xs font-bold text-red-500 uppercase mb-2 px-2">Administración</h3>
            <div class="card-mamup p-0 overflow-hidden bg-red-50 border border-red-100">
                <Link href="/admin" class="flex items-center justify-between p-4 hover:bg-red-100 transition">
                    <div class="flex items-center gap-3">
                        <span class="text-xl bg-red-100 p-2 rounded-lg">👑</span>
                        <span class="font-bold text-red-600">Panel de Administrador</span>
                    </div>
                    <span class="text-red-400">></span>
                </Link>
            </div>
        </div>
        
        <!-- Soporte -->
        <h3 class="text-xs font-bold text-gray-400 uppercase mt-6 mb-2 px-2">Soporte</h3>
        <div class="card-mamup p-0 overflow-hidden divide-y divide-gray-100">
            <Link href="/faq" class="flex items-center justify-between p-4 hover:bg-gray-50">
                <div class="flex items-center gap-3"><span class="text-xl bg-yellow-50 p-2 rounded-lg">❓</span><span class="font-semibold text-gray-700">Preguntas frecuentes</span></div>
                <span class="text-gray-400">></span>
            </Link>
            <Link href="/calificanos" class="flex items-center justify-between p-4 hover:bg-gray-50">
                <div class="flex items-center gap-3"><span class="text-xl bg-yellow-50 p-2 rounded-lg">⭐</span><span class="font-semibold text-gray-700">Califícanos</span></div>
                <span class="text-gray-400">></span>
            </Link>
        </div>

        <!-- Botones de Cuenta -->
        <div class="mt-8 mb-10 flex flex-col gap-3">
            <button @click="cerrarSesion" class="w-full bg-white text-gray-700 font-bold p-4 rounded-2xl flex items-center justify-center gap-2 border border-gray-200 hover:bg-gray-50 transition shadow-sm">
                <span class="text-xl">🚪</span> Cerrar sesión
            </button>
            <button @click="mostrarDesactivar = true" class="w-full bg-orange-50 text-orange-600 font-bold p-4 rounded-2xl flex items-center justify-center gap-2 hover:bg-orange-100 transition shadow-sm">
                <span class="text-xl">⏸️</span> Desactivar mi cuenta por un tiempo
            </button>
            <button @click="mostrarEliminar = true" class="w-full bg-red-50 text-red-600 font-bold p-4 rounded-2xl flex items-center justify-center gap-2 hover:bg-red-100 transition shadow-sm">
                <span class="text-xl">🗑️</span> Eliminar mi cuenta permanentemente
            </button>
        </div>

        <!-- MODAL Desactivar -->
        <div v-if="mostrarDesactivar" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl p-6 w-full max-w-sm text-center">
                <span class="text-5xl">⏸️</span>
                <h3 class="text-xl font-bold text-gray-800 mt-3">¿Desactivar cuenta?</h3>
                <p class="text-sm text-gray-500 mt-2">Tus datos se guardarán y podrás volver cuando quieras.</p>
                <div class="flex gap-3 mt-6">
                    <button @click="mostrarDesactivar = false" class="flex-1 bg-gray-100 text-gray-600 font-bold py-3 rounded-xl">Cancelar</button>
                    <button @click="desactivarCuenta" class="flex-1 bg-orange-500 text-white font-bold py-3 rounded-xl">Desactivar</button>
                </div>
            </div>
        </div>

        <!-- MODAL Eliminar -->
        <div v-if="mostrarEliminar" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl p-6 w-full max-w-sm text-center">
                <span class="text-5xl">🗑️</span>
                <h3 class="text-xl font-bold text-gray-800 mt-3">¿Eliminar cuenta?</h3>
                <p class="text-sm text-gray-500 mt-2">Esta acción es permanente. Se borrarán todas tus citas, notas e historias.</p>
                <input v-model="passwordEliminar" type="password" placeholder="Ingresa tu contraseña" class="w-full mt-3 bg-gray-100 border-none rounded-xl p-3 text-sm">
                <div class="flex gap-3 mt-4">
                    <button @click="mostrarEliminar = false" class="flex-1 bg-gray-100 text-gray-600 font-bold py-3 rounded-xl">Cancelar</button>
                    <button @click="eliminarCuenta" class="flex-1 bg-red-500 text-white font-bold py-3 rounded-xl" :disabled="!passwordEliminar">Eliminar</button>
                </div>
            </div>
        </div>
    </MamupLayout>
</template>