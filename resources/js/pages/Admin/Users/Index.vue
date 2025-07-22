<script setup lang="ts">
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { Users, Shield, Edit, X, Check } from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';

const props = defineProps<{ users: Array<{ id: number; name: string; email: string; roles: Array<{ id: number; name: string }> }>, roles: Array<{ id: number; name: string }> }>();

const showModal = ref(false);
const selectedUser = ref(null);
const selectedRoles = ref<number[]>([]);
const form = useForm({ roles: [] });

function openModal(user: any) {
    selectedUser.value = user;
    selectedRoles.value = user.roles.map((r: any) => r.id);
    form.roles = [...selectedRoles.value];
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    selectedUser.value = null;
    selectedRoles.value = [];
    form.reset();
}

function submitRoles() {
    if (!selectedUser.value) return;
    form.put(route('admin.users.sync-roles', selectedUser.value.id), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
    });
}
</script>

<template>
    <Head title="Usuarios" />
    <AppLayout>
        <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 p-6">
            <div class="max-w-7xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="p-2 bg-blue-600 rounded-lg">
                            <Users class="w-6 h-6 text-white" />
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900">Gestión de Usuarios</h1>
                    </div>
                    <p class="text-gray-600">Administra los usuarios y sus roles en el sistema</p>
                </div>

                <!-- Tabla de usuarios -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left py-3 px-4">ID</th>
                                    <th class="text-left py-3 px-4">Nombre</th>
                                    <th class="text-left py-3 px-4">Email</th>
                                    <th class="text-left py-3 px-4">Roles</th>
                                    <th class="text-left py-3 px-4">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="user in props.users" :key="user.id" class="border-b hover:bg-blue-50/40">
                                    <td class="py-3 px-4 font-mono text-xs">{{ user.id }}</td>
                                    <td class="py-3 px-4">{{ user.name }}</td>
                                    <td class="py-3 px-4">{{ user.email }}</td>
                                    <td class="py-3 px-4">
                                        <div class="flex flex-wrap gap-2">
                                            <span v-for="role in user.roles" :key="role.id" class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium flex items-center gap-1">
                                                <Shield class="w-3 h-3" /> {{ role.name }}
                                            </span>
                                            <span v-if="user.roles.length === 0" class="text-gray-400 text-xs">Sin rol</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <button @click="openModal(user)" class="inline-flex items-center gap-1 px-3 py-1 text-blue-600 hover:bg-blue-50 rounded-lg text-sm">
                                            <Edit class="w-4 h-4" /> Gestionar roles
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-if="props.users.length === 0" class="text-center py-12">
                    <div class="p-4 bg-gray-100 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <Users class="w-8 h-8 text-gray-400" />
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No hay usuarios registrados</h3>
                    <p class="text-gray-500 mb-6">Cuando se registren usuarios aparecerán aquí</p>
                </div>
            </div>

            <!-- Modal de gestión de roles -->
            <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
                <div class="bg-white rounded-xl shadow-lg max-w-md w-full p-8 relative">
                    <button @click="closeModal" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                        <X class="w-6 h-6" />
                    </button>
                    <h2 class="text-2xl font-bold mb-2 text-gray-900 flex items-center gap-2">
                        <Users class="w-6 h-6 text-blue-600" />
                        Roles de {{ selectedUser?.name }}
                    </h2>
                    <p class="text-gray-500 mb-4">Asigna o quita roles al usuario</p>
                    <form @submit.prevent="submitRoles" class="space-y-4">
                        <div v-for="role in props.roles" :key="role.id" class="flex items-center gap-3">
                            <input
                                type="checkbox"
                                :id="'role-' + role.id"
                                :value="role.id"
                                v-model="form.roles"
                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                            />
                            <label :for="'role-' + role.id" class="text-gray-800">{{ role.name }}</label>
                        </div>
                        <div v-if="form.errors.roles" class="text-red-600 text-sm">{{ form.errors.roles }}</div>
                        <button type="submit" :disabled="form.processing" class="mt-4 w-full flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            <Check class="w-4 h-4" />
                            {{ form.processing ? 'Guardando...' : 'Guardar cambios' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
