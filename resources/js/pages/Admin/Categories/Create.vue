<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ArrowLeft, Tag, Save } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';

const form = useForm({
    name: '',
});

const submit = () => {
    form.post(route('admin.categories.store'));
};
</script>

<template>
    <Head title="Crear Categoría" />
    <AppLayout>
        <div class="min-h-screen bg-gradient-to-br from-green-50 to-emerald-100 p-6">
            <div class="max-w-2xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="p-2 bg-green-600 rounded-lg">
                            <Tag class="w-6 h-6 text-white" />
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900">Crear Nueva Categoría</h1>
                    </div>
                    <p class="text-gray-600">Define una nueva categoría para organizar los productos</p>
                </div>

                <!-- Form Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-8">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nombre de la Categoría
                                </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors duration-200"
                                    placeholder="Ej: Figuras de Anime, Coleccionables, etc."
                                    required
                                />
                                <div v-if="form.errors.name" class="mt-2 text-red-600 text-sm flex items-center gap-1">
                                    <span class="w-1 h-1 bg-red-600 rounded-full"></span>
                                    {{ form.errors.name }}
                                </div>
                                <p class="mt-2 text-sm text-gray-500">
                                    El nombre de la categoría debe ser único y descriptivo
                                </p>
                            </div>

                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-start gap-3">
                                    <div class="p-1 bg-green-100 rounded">
                                        <Tag class="w-4 h-4 text-green-600" />
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-green-900 mb-1">Información de la Categoría</h4>
                                        <p class="text-sm text-green-700">
                                            Las categorías ayudan a organizar y clasificar los productos de manera lógica.
                                            Después de crear la categoría, podrás asignarla a los productos.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                                <Link
                                    :href="route('admin.categories.index')"
                                    class="inline-flex items-center gap-2 px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors duration-200"
                                >
                                    <ArrowLeft class="w-4 h-4" />
                                    Volver
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center gap-2 px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 disabled:opacity-50"
                                >
                                    <Save class="w-4 h-4" />
                                    {{ form.processing ? 'Creando...' : 'Crear Categoría' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template> 