<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Users, Plus, Edit, Trash2, Shield } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';

const props = defineProps<{ roles: Array<{ id: number; name: string; users_count: number }>, usersWithRoles: number }>();
</script>

<template>
    <Head title="Roles" />
    <AppLayout>
        <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 p-6">
            <div class="max-w-7xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="p-2 bg-blue-600 rounded-lg">
                            <Shield class="w-6 h-6 text-white" />
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900">Gestión de Roles</h1>
                    </div>
                    <p class="text-gray-600">Administra los roles del sistema y sus permisos</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center">
                            <div class="p-2 bg-green-100 rounded-lg">
                                <Users class="w-5 h-5 text-green-600" />
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Roles</p>
                                <p class="text-2xl font-bold text-gray-900">{{ props.roles.length }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <Shield class="w-5 h-5 text-blue-600" />
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Roles Activos</p>
                                <p class="text-2xl font-bold text-gray-900">{{ props.roles.length }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center">
                            <div class="p-2 bg-purple-100 rounded-lg">
                                <Users class="w-5 h-5 text-purple-600" />
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Usuarios con Roles</p>
                                <p class="text-2xl font-bold text-gray-900">{{ props.usersWithRoles }}</p>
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
                                placeholder="Buscar roles..."
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            />
                            <Users class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" />
                        </div>
                    </div>
                    <Link
                        :href="route('admin.roles.create')"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 shadow-sm"
                    >
                        <Plus class="w-4 h-4" />
                        Nuevo Rol
                    </Link>
                </div>

                <!-- Roles Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="role in props.roles"
                        :key="role.id"
                        class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200 overflow-hidden"
                    >
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-blue-100 rounded-lg">
                                        <Shield class="w-5 h-5 text-blue-600" />
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">{{ role.name }}</h3>
                                        <p class="text-sm text-gray-500">ID: {{ role.id }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <Link
                                        :href="route('admin.roles.edit', role.id)"
                                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200"
                                        title="Editar rol"
                                    >
                                        <Edit class="w-4 h-4" />
                                    </Link>
                                    <form :action="route('admin.roles.destroy', role.id)" method="post" style="display:inline">
                                        <input type="hidden" name="_method" value="delete" />
                                        <button
                                            type="submit"
                                            class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200"
                                            title="Eliminar rol"
                                            onclick="return confirm('¿Estás seguro de que quieres eliminar este rol?')"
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
                                    <span class="text-gray-500">Usuarios asignados:</span>
                                    <span class="text-gray-900 font-medium">{{ role.users_count }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-if="props.roles.length === 0" class="text-center py-12">
                    <div class="p-4 bg-gray-100 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <Users class="w-8 h-8 text-gray-400" />
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No hay roles creados</h3>
                    <p class="text-gray-500 mb-6">Comienza creando tu primer rol del sistema</p>
                    <Link
                        :href="route('admin.roles.create')"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200"
                    >
                        <Plus class="w-4 h-4" />
                        Crear Primer Rol
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
