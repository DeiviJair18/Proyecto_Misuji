<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { ref, computed } from 'vue'
import { Edit, Trash, Plus, Eye, EyeOff, Search, Users, Mail, Coins, Calendar, Filter } from 'lucide-vue-next'
import { usePage } from '@inertiajs/vue3'
import { Inertia } from '@inertiajs/inertia'

interface User {
  id: number
  name: string
  email: string
  password: string
  mi_coins_balance: number
  created_at: string
}

const page = usePage()
const users = ref<User[]>(page.props.users as User[])

const showModal = ref(false)
const isEdit = ref(false)
const showPassword = ref(false)
const searchQuery = ref('')
const viewMode = ref<'table' | 'cards'>('table')

const form = ref<User>({
  id: 0,
  name: '',
  email: '',
  password: '',
  mi_coins_balance: 0,
  created_at: '',
})

// Filtro de usuarios
const filteredUsers = computed(() => {
  if (!searchQuery.value) return users.value

  const query = searchQuery.value.toLowerCase()
  return users.value.filter((user: User) =>
    user.name.toLowerCase().includes(query) ||
    user.email.toLowerCase().includes(query) ||
    user.id.toString().includes(query)
  )
})

function openCreate() {
  isEdit.value = false
  showModal.value = true
  showPassword.value = false
  form.value = {
    id: 0,
    name: '',
    email: '',
    password: '',
    mi_coins_balance: 0,
    created_at: '',
  }
}

function openEdit(user: User) {
  isEdit.value = true
  showModal.value = false
  setTimeout(() => {
    showModal.value = true
    form.value = { ...user }
    showPassword.value = false
  }, 100)
}

function saveUser() {
  if (isEdit.value) {
    Inertia.put(`/admin/users/${form.value.id}`, {
      name: form.value.name,
      email: form.value.email,
      password: form.value.password,
      mi_coins_balance: form.value.mi_coins_balance,
    }, {
      onSuccess: () => {
        showModal.value = false
      }
    })
  } else {
    // Aquí iría la lógica para crear un usuario nuevo si lo deseas
    showModal.value = false
  }
}

function deleteUser(id: number) {
  users.value = users.value.filter((u: User) => u.id !== id)
}

function formatDate(dateString: string) {
  return new Date(dateString).toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}
</script>

<template>
  <AppLayout>
    <div class="p-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div class="flex items-center gap-3">
          <div class="p-2 bg-blue-100 rounded-lg">
            <Users class="w-6 h-6 text-blue-600" />
          </div>
          <div>
            <h1 class="text-2xl font-bold">Gestión de Usuarios</h1>
            <p class="text-gray-500 text-sm">{{ filteredUsers.length }} usuarios encontrados</p>
          </div>
        </div>
        <button
          class="flex items-center gap-2 bg-primary text-primary-foreground px-4 py-2 rounded-lg hover:bg-primary/90 transition shadow-lg"
          @click="openCreate"
        >
          <Plus class="w-4 h-4" /> Nuevo Usuario
        </button>
      </div>

      <!-- Filtros y controles -->
      <div class="bg-white rounded-xl border p-4 mb-6 shadow-sm">
        <div class="flex flex-col sm:flex-row gap-4 items-center">
          <!-- Búsqueda -->
          <div class="relative flex-1 max-w-md">
            <Search class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4" />
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Buscar usuarios..."
              class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
          </div>

          <!-- Botones de vista -->
          <div class="flex gap-2">
            <button
              @click="viewMode = 'table'"
              class="flex items-center gap-2 px-3 py-2 rounded-lg transition"
              :class="viewMode === 'table' ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
              </svg>
              Tabla
            </button>
            <button
              @click="viewMode = 'cards'"
              class="flex items-center gap-2 px-3 py-2 rounded-lg transition"
              :class="viewMode === 'cards' ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
              </svg>
              Tarjetas
            </button>
          </div>
        </div>
      </div>

      <!-- Vista de tabla -->
      <div v-if="viewMode === 'table'" class="bg-white rounded-xl border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50">
              <tr>
                <th class="text-left py-4 px-6 font-semibold text-gray-700">ID</th>
                <th class="text-left py-4 px-6 font-semibold text-gray-700">Usuario</th>
                <th class="text-left py-4 px-6 font-semibold text-gray-700">Email</th>
                <th class="text-left py-4 px-6 font-semibold text-gray-700">MiCoins</th>
                <th class="text-left py-4 px-6 font-semibold text-gray-700">Fecha</th>
                <th class="text-left py-4 px-6 font-semibold text-gray-700">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="user in filteredUsers" :key="user.id" class="border-b hover:bg-gray-50 transition">
                <td class="py-4 px-6">
                  <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-sm font-medium">#{{ user.id }}</span>
                </td>
                <td class="py-4 px-6">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                      <Users class="w-5 h-5 text-blue-600" />
                    </div>
                    <div>
                      <div class="font-semibold">{{ user.name }}</div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-6">
                  <div class="flex items-center gap-2">
                    <Mail class="w-4 h-4 text-gray-400" />
                    <span class="text-gray-600">{{ user.email }}</span>
                  </div>
                </td>
                <td class="py-4 px-6">
                  <div class="flex items-center gap-2">
                    <Coins class="w-4 h-4 text-yellow-500" />
                    <span class="font-semibold text-yellow-600">{{ user.mi_coins_balance }}</span>
                  </div>
                </td>
                <td class="py-4 px-6">
                  <div class="flex items-center gap-2">
                    <Calendar class="w-4 h-4 text-gray-400" />
                    <span class="text-gray-600">{{ formatDate(user.created_at) }}</span>
                  </div>
                </td>
                <td class="py-4 px-6">
                  <div class="flex space-x-2">
                    <button
                      class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition"
                      @click="openEdit(user)"
                      title="Editar usuario"
                    >
                      <Edit class="w-4 h-4" />
                    </button>
                    <button
                      class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition"
                      @click="deleteUser(user.id)"
                      title="Eliminar usuario"
                    >
                      <Trash class="w-4 h-4" />
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="filteredUsers.length === 0">
                <td colspan="6" class="text-center py-12 text-gray-500">
                  <div class="flex flex-col items-center gap-2">
                    <Users class="w-12 h-12 text-gray-300" />
                    <span class="text-lg">No se encontraron usuarios</span>
                    <span class="text-sm">{{ searchQuery ? 'Intenta con otros términos de búsqueda' : 'No hay usuarios registrados' }}</span>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Vista de tarjetas -->
      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <div
          v-for="user in filteredUsers"
          :key="user.id"
          class="bg-white rounded-xl border p-6 shadow-sm hover:shadow-md transition"
        >
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
              <Users class="w-6 h-6 text-blue-600" />
            </div>
            <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs font-medium">#{{ user.id }}</span>
          </div>

          <h3 class="font-semibold text-lg mb-2">{{ user.name }}</h3>

          <div class="space-y-3 mb-4">
            <div class="flex items-center gap-2 text-gray-600">
              <Mail class="w-4 h-4" />
              <span class="text-sm">{{ user.email }}</span>
            </div>
            <div class="flex items-center gap-2">
              <Coins class="w-4 h-4 text-yellow-500" />
              <span class="font-semibold text-yellow-600">{{ user.mi_coins_balance }} MiCoins</span>
            </div>
            <div class="flex items-center gap-2 text-gray-600">
              <Calendar class="w-4 h-4" />
              <span class="text-sm">{{ formatDate(user.created_at) }}</span>
            </div>
          </div>

          <div class="flex gap-2">
            <button
              class="flex-1 flex items-center justify-center gap-2 bg-blue-100 text-blue-600 py-2 rounded-lg hover:bg-blue-200 transition"
              @click="openEdit(user)"
            >
              <Edit class="w-4 h-4" />
              Editar
            </button>
            <button
              class="flex-1 flex items-center justify-center gap-2 bg-red-100 text-red-600 py-2 rounded-lg hover:bg-red-200 transition"
              @click="deleteUser(user.id)"
            >
              <Trash class="w-4 h-4" />
              Eliminar
            </button>
          </div>
        </div>

        <div v-if="filteredUsers.length === 0" class="col-span-full text-center py-12 text-gray-500">
          <div class="flex flex-col items-center gap-2">
            <Users class="w-12 h-12 text-gray-300" />
            <span class="text-lg">No se encontraron usuarios</span>
            <span class="text-sm">{{ searchQuery ? 'Intenta con otros términos de búsqueda' : 'No hay usuarios registrados' }}</span>
          </div>
        </div>
      </div>

      <!-- Modal -->
      <div
        v-if="showModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
      >
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-6 relative">
          <div class="flex items-center gap-3 mb-6">
            <div class="p-2 bg-blue-100 rounded-lg">
              <Users class="w-5 h-5 text-blue-600" />
            </div>
            <h2 class="text-xl font-bold">
              {{ isEdit ? 'Editar Usuario' : 'Nuevo Usuario' }}
            </h2>
          </div>

          <form @submit.prevent="saveUser" class="space-y-4">
            <div>
              <label class="block text-sm font-medium mb-2">Nombre completo</label>
              <input
                v-model="form.name"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                required
                placeholder="Ingresa el nombre completo"
              />
            </div>
            <div>
              <label class="block text-sm font-medium mb-2">Email</label>
              <input
                v-model="form.email"
                type="email"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                required
                placeholder="correo@ejemplo.com"
              />
            </div>
            <div>
              <label class="block text-sm font-medium mb-2">Contraseña</label>
              <div class="relative">
                <input
                  v-model="form.password"
                  :type="showPassword ? 'text' : 'password'"
                  class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  required
                  placeholder="********"
                />
                <button
                  type="button"
                  class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                  @click="showPassword = !showPassword"
                >
                  <Eye v-if="!showPassword" class="w-4 h-4" />
                  <EyeOff v-else class="w-4 h-4" />
                </button>
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium mb-2">Saldo MiCoins</label>
              <div class="relative">
                <Coins class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4" />
                <input
                  v-model.number="form.mi_coins_balance"
                  type="number"
                  min="0"
                  class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  required
                  placeholder="0"
                />
              </div>
            </div>

            <div class="flex justify-end gap-3 pt-4">
              <button
                type="button"
                class="px-4 py-2 text-gray-600 hover:text-gray-800 transition"
                @click="showModal = false"
              >
                Cancelar
              </button>
              <button
                type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
              >
                {{ isEdit ? 'Actualizar' : 'Crear' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AppLayout>
</template>