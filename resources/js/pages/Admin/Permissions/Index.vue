<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Key, Plus, Edit, Trash2, Shield } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';

defineProps<{ permissions: Array<{ id: number; name: string }> }>();
</script>

<template>
    <Head title="Permisos" />
    <AppLayout>
        <div class="min-h-screen bg-gradient-to-br from-purple-50 to-pink-100 p-6">
            <div class="max-w-7xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="p-2 bg-purple-600 rounded-lg">
                            <Key class="w-6 h-6 text-white" />
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900">Gestión de Permisos</h1>
                    </div>
                    <p class="text-gray-600">Administra los permisos del sistema y sus asignaciones</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center">
                            <div class="p-2 bg-purple-100 rounded-lg">
                                <Key class="w-5 h-5 text-purple-600" />
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Permisos</p>
                                <p class="text-2xl font-bold text-gray-900">{{ permissions.length }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center">
                            <div class="p-2 bg-green-100 rounded-lg">
                                <Shield class="w-5 h-5 text-green-600" />
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Permisos Activos</p>
                                <p class="text-2xl font-bold text-gray-900">{{ permissions.length }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <Key class="w-5 h-5 text-blue-600" />
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Asignados a Roles</p>
                                <p class="text-2xl font-bold text-gray-900">-</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <input
                                type="text"
                                placeholder="Buscar permisos..."
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                            />
                            <Key class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" />
                        </div>
                    </div>
                    <Link
                        :href="route('admin.permissions.create')"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors duration-200 shadow-sm"
                    >
                        <Plus class="w-4 h-4" />
                        Nuevo Permiso
                    </Link>
                </div>

                <!-- Permissions Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="permission in permissions"
                        :key="permission.id"
                        class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200 overflow-hidden"
                    >
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-purple-100 rounded-lg">
                                        <Key class="w-5 h-5 text-purple-600" />
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">{{ permission.name }}</h3>
                                        <p class="text-sm text-gray-500">ID: {{ permission.id }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <Link
                                        :href="route('admin.permissions.edit', permission.id)"
                                        class="p-2 text-purple-600 hover:bg-purple-50 rounded-lg transition-colors duration-200"
                                        title="Editar permiso"
                                    >
                                        <Edit class="w-4 h-4" />
                                    </Link>
                                    <form :action="route('admin.permissions.destroy', permission.id)" method="post" style="display:inline">
                                        <input type="hidden" name="_method" value="delete" />
                                        <button
                                            type="submit"
                                            class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200"
                                            title="Eliminar permiso"
                                            onclick="return confirm('¿Estás seguro de que quieres eliminar este permiso?')"
                                        >
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-500">Estado:</span>
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                        Activo
                                    </span>
                                </div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-500">Asignado a:</span>
                                    <span class="text-gray-900 font-medium">0 roles</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-if="permissions.length === 0" class="text-center py-12">
                    <div class="p-4 bg-gray-100 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <Key class="w-8 h-8 text-gray-400" />
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No hay permisos creados</h3>
                    <p class="text-gray-500 mb-6">Comienza creando tu primer permiso del sistema</p>
                    <Link
                        :href="route('admin.permissions.create')"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors duration-200"
                    >
                        <Plus class="w-4 h-4" />
                        Crear Primer Permiso
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
