<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ArrowLeft, Tag, Save } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';

const form = useForm({
    name: '',
});

const submit = () => {
    form.post(route('admin.tags.store'));
};
</script>

<template>
    <Head title="Crear Etiqueta" />
    <AppLayout>
        <div class="min-h-screen bg-gradient-to-br from-orange-50 to-red-100 p-6">
            <div class="max-w-2xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="p-2 bg-orange-600 rounded-lg">
                            <Tag class="w-6 h-6 text-white" />
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900">Crear Nueva Etiqueta</h1>
                    </div>
                    <p class="text-gray-600">Define una nueva etiqueta para clasificar los productos</p>
                </div>

                <!-- Form Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-8">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nombre de la Etiqueta
                                </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors duration-200"
                                    placeholder="Ej: Anime, Manga, Limitado, etc."
                                    required
                                />
                                <div v-if="form.errors.name" class="mt-2 text-red-600 text-sm flex items-center gap-1">
                                    <span class="w-1 h-1 bg-red-600 rounded-full"></span>
                                    {{ form.errors.name }}
                                </div>
                                <p class="mt-2 text-sm text-gray-500">
                                    El nombre de la etiqueta debe ser único y descriptivo
                                </p>
                            </div>

                            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                                <div class="flex items-start gap-3">
                                    <div class="p-1 bg-orange-100 rounded">
                                        <Tag class="w-4 h-4 text-orange-600" />
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-orange-900 mb-1">Información de la Etiqueta</h4>
                                        <p class="text-sm text-orange-700">
                                            Las etiquetas permiten clasificar y filtrar productos de manera más específica.
                                            Un producto puede tener múltiples etiquetas.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                                <Link
                                    :href="route('admin.tags.index')"
                                    class="inline-flex items-center gap-2 px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors duration-200"
                                >
                                    <ArrowLeft class="w-4 h-4" />
                                    Volver
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center gap-2 px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors duration-200 disabled:opacity-50"
                                >
                                    <Save class="w-4 h-4" />
                                    {{ form.processing ? 'Creando...' : 'Crear Etiqueta' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template> 