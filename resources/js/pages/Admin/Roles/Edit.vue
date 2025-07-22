<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ArrowLeft, Shield, Save } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';

const props = defineProps<{ role: { id: number; name: string } }>();

const form = useForm({
    name: props.role.name,
});

const submit = () => {
    form.put(route('admin.roles.update', props.role.id));
};
</script>

<template>
    <Head title="Editar Rol" />
    <AppLayout>
        <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 p-6">
            <div class="max-w-2xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="p-2 bg-blue-600 rounded-lg">
                            <Shield class="w-6 h-6 text-white" />
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900">Editar Rol</h1>
                    </div>
                    <p class="text-gray-600">Modifica la información del rol</p>
                </div>

                <!-- Form Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-8">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nombre del Rol
                                </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200"
                                    placeholder="Ej: editor, moderador, supervisor, etc."
                                    required
                                />
                                <div v-if="form.errors.name" class="mt-2 text-red-600 text-sm flex items-center gap-1">
                                    <span class="w-1 h-1 bg-red-600 rounded-full"></span>
                                    {{ form.errors.name }}
                                </div>
                                <p class="mt-2 text-sm text-gray-500">
                                    El nombre del rol debe ser único y descriptivo
                                </p>
                            </div>

                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <div class="flex items-start gap-3">
                                    <div class="p-1 bg-blue-100 rounded">
                                        <Shield class="w-4 h-4 text-blue-600" />
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-blue-900 mb-1">Información del Rol</h4>
                                        <p class="text-sm text-blue-700">
                                            Los cambios en el nombre del rol se reflejarán en todos los usuarios que tengan este rol asignado.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-4 pt-4">
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 transition-colors duration-200 shadow-sm"
                                >
                                    <Save class="w-4 h-4" />
                                    {{ form.processing ? 'Actualizando...' : 'Actualizar Rol' }}
                                </button>
                                <Link
                                    :href="route('admin.roles.index')"
                                    class="inline-flex items-center gap-2 px-6 py-3 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200"
                                >
                                    <ArrowLeft class="w-4 h-4" />
                                    Cancelar
                                </Link>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
