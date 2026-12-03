<script setup>
import MamupLayout from '@/Layouts/MamupLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    semanaActual: Number,
    nombreBebe: String,
    mensajeGuia: String
});
</script>
        <div class="fixed bottom-24 right-4 z-20">
            <div class="bg-white rounded-2xl p-4 shadow-lg mb-2 max-w-[200px] text-sm relative">
                <span class="font-bold text-pink-500 text-xs block mb-1">Bebé Guía</span>
                {{ mensajeGuia }}
                <div class="absolute -bottom-2 right-6 w-4 h-4 bg-white transform rotate-45"></div>
            </div>
            <div class="w-16 h-16 bg-[#D6BCE8] rounded-full flex items-center justify-center shadow-lg ml-auto cursor-pointer">
                <span class="text-3xl">👶</span>
            </div>
        </div>