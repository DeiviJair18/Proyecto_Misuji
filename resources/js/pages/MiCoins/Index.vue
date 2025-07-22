<script setup lang="ts">
import { ref } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, useForm, Link } from '@inertiajs/vue3'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Button } from '@/components/ui/button'
import {
  Activity,
  TrendingUp,
  TrendingDown,
  DollarSign,
  PlusCircle,
  User,
  Hash,
  MessageSquare,
  ArrowRightLeft
} from 'lucide-vue-next'
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle
} from '@/components/ui/dialog'
import { Label } from '@/components/ui/label'
import { Input } from '@/components/ui/input'
import { Textarea } from '@/components/ui/textarea'
import {
  Select,
  SelectContent,
  SelectGroup,
  SelectItem,
  SelectLabel,
  SelectTrigger,
  SelectValue
} from '@/components/ui/select'
import InputError from '@/components/InputError.vue'

interface Stats {
  totalTransactions: number
  totalPositive: number
  totalNegative: number
  netBalance: number
}

interface UserData {
  id: number
  name: string
  email: string
}

interface Props {
  stats: Stats
  users: UserData[]
}

const props = defineProps<Props>()

const formatAmount = (amount: number) => {
  return new Intl.NumberFormat('es-PE', {
    style: 'currency',
    currency: 'PEN'
  }).format(amount)
}

const isCreateModalOpen = ref(false)

const form = useForm({
  user_id: null as number | null,
  amount: null as number | null,
  description: '',
  transaction_type: null as string | null
})

const submit = () => {
  form.post(route('admin.micoins.transactions.store'), {
    preserveScroll: true,
    onSuccess: () => {
      isCreateModalOpen.value = false
      form.reset()
    }
  })
}
</script>

<template>
  <Head title="MiCoins Dashboard" />

  <AppLayout>
    <div class="p-6">
      <div class="flex justify-between items-center mb-6">
        <div>
          <h1 class="text-3xl font-bold tracking-tight">MiCoins Dashboard</h1>
          <p class="text-muted-foreground">Sistema de gestión de monedas virtuales MiCoins</p>
        </div>
        <div class="flex gap-2">
          <Link :href="route('admin.micoins.transactions.statistics')">
            <Button variant="outline">
              <TrendingUp class="w-4 h-4 mr-2" />
              Estadísticas
            </Button>
          </Link>
          <Button @click="isCreateModalOpen = true">
            <PlusCircle class="w-4 h-4 mr-2" />
            Nueva Transacción
          </Button>
        </div>
      </div>

      <!-- Tarjetas de Resumen -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Total Transacciones</CardTitle>
            <Activity class="h-4 w-4 text-muted-foreground" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold">{{ stats.totalTransactions }}</div>
            <p class="text-xs text-muted-foreground">Transacciones registradas</p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Total Positivo</CardTitle>
            <TrendingUp class="h-4 w-4 text-green-600" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold text-green-600">
              {{ formatAmount(stats.totalPositive) }}
            </div>
            <p class="text-xs text-muted-foreground">MiCoins ganados</p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Total Negativo</CardTitle>
            <TrendingDown class="h-4 w-4 text-red-600" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold text-red-600">
              {{ formatAmount(stats.totalNegative) }}
            </div>
            <p class="text-xs text-muted-foreground">MiCoins gastados</p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Balance Neto</CardTitle>
            <DollarSign class="h-4 w-4 text-muted-foreground" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold text-green-600">
              {{ formatAmount(stats.netBalance) }}
            </div>
            <p class="text-xs text-muted-foreground">Balance general</p>
          </CardContent>
        </Card>
      </div>

      <!-- Acciones Rápidas -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <Card>
          <CardHeader>
            <CardTitle>Gestión de Transacciones</CardTitle>
          </CardHeader>
          <CardContent class="space-y-4">
            <p class="text-sm text-muted-foreground">
              Administra todas las transacciones de MiCoins de los usuarios
            </p>
            <div class="grid grid-cols-2 gap-4">
              <Link :href="route('admin.micoins.transactions.index')">
                <Button variant="outline" class="w-full"> Ver Transacciones </Button>
              </Link>
              <Button class="w-full bg-black text-white hover:bg-black/90" @click="isCreateModalOpen = true">
                <PlusCircle class="w-4 h-4 mr-2" />
                Nueva Transacción
              </Button>
            </div>
          </CardContent>
        </Card>

        <Card>
          <CardHeader>
            <CardTitle>Análisis y Reportes</CardTitle>
          </CardHeader>
          <CardContent class="space-y-4">
            <p class="text-sm text-muted-foreground">
              Visualiza estadísticas y reportes detallados de las transacciones
            </p>
            <div class="flex gap-2">
              <Link :href="route('admin.micoins.transactions.statistics')">
                <Button variant="outline" class="w-full"> Ver Estadísticas </Button>
              </Link>
            </div>
          </CardContent>
        </Card>
      </div>
    </div>

    <!-- Modal de Creación -->
    <Dialog :open="isCreateModalOpen" @update:open="isCreateModalOpen = $event">
      <DialogContent class="sm:max-w-md bg-white dark:bg-gray-900 rounded-lg">
        <DialogHeader>
          <DialogTitle class="text-2xl font-bold text-gray-800 dark:text-gray-100">
            Nueva Transacción
          </DialogTitle>
          <DialogDescription class="text-gray-600 dark:text-gray-400">
            Añade o resta MiCoins a un usuario. Los cambios se reflejarán inmediatamente.
          </DialogDescription>
        </DialogHeader>

        <form @submit.prevent="submit" class="py-4 space-y-6">
          <div class="space-y-2">
            <Label for="user" class="font-semibold text-gray-700 dark:text-gray-300">Usuario</Label>
            <div class="relative">
              <User class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
              <Select :model-value="form.user_id?.toString()" @update:model-value="form.user_id = $event ? Number($event) : null">
                <SelectTrigger class="w-full pl-10 bg-gray-50 dark:bg-gray-800 border-gray-300 dark:border-gray-700 focus:ring-primary-500 focus:border-primary-500">
                  <SelectValue placeholder="Seleccionar usuario..." />
                </SelectTrigger>
                <SelectContent class="bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-700 text-gray-800 dark:text-gray-200">
                  <SelectGroup>
                    <SelectLabel>Usuarios</SelectLabel>
                    <SelectItem v-for="user in users" :key="user.id" :value="user.id.toString()">
                      {{ user.name }} ({{ user.email }})
                    </SelectItem>
                  </SelectGroup>
                </SelectContent>
              </Select>
            </div>
            <InputError :message="form.errors.user_id" class="mt-2" />
          </div>

          <div class="space-y-2">
            <Label for="transaction_type" class="font-semibold text-gray-700 dark:text-gray-300">Tipo de Transacción</Label>
            <div class="relative">
              <ArrowRightLeft class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
              <Select :model-value="form.transaction_type ?? undefined" @update:model-value="form.transaction_type = $event">
                <SelectTrigger class="w-full pl-10 bg-gray-50 dark:bg-gray-800 border-gray-300 dark:border-gray-700 focus:ring-primary-500 focus:border-primary-500">
                  <SelectValue placeholder="Seleccionar tipo..." />
                </SelectTrigger>
                <SelectContent class="bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-700 text-gray-800 dark:text-gray-200">
                  <SelectGroup>
                    <SelectLabel>Tipos</SelectLabel>
                    <SelectItem value="Bonificacion">Bonificación</SelectItem>
                    <SelectItem value="Canje">Canje</SelectItem>
                    <SelectItem value="Ajuste">Ajuste</SelectItem>
                  </SelectGroup>
                </SelectContent>
              </Select>
            </div>
            <InputError :message="form.errors.transaction_type" class="mt-2" />
          </div>

          <div class="space-y-2">
            <Label for="amount" class="font-semibold text-gray-700 dark:text-gray-300">Monto</Label>
            <div class="relative">
              <Hash class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
              <Input
                id="amount"
                :model-value="form.amount ?? undefined"
                @update:model-value="form.amount = $event ? Number($event) : null"
                type="number"
                placeholder="Ej: 100 (añadir) o -50 (restar)"
                class="w-full pl-10 bg-gray-50 dark:bg-gray-800 border-gray-300 dark:border-gray-700 focus:ring-primary-500 focus:border-primary-500"
              />
            </div>
            <InputError :message="form.errors.amount" class="mt-2" />
          </div>

          <div class="space-y-2">
            <Label for="description" class="font-semibold text-gray-700 dark:text-gray-300">Descripción</Label>
            <div class="relative">
              <MessageSquare class="absolute left-3 top-3 w-5 h-5 text-gray-400" />
              <Textarea
                id="description"
                v-model="form.description"
                placeholder="Ej: Bonificación por evento, canje de producto..."
                class="w-full pl-10 pt-2 bg-gray-50 dark:bg-gray-800 border-gray-300 dark:border-gray-700 focus:ring-primary-500 focus:border-primary-500"
                rows="3"
              />
            </div>
            <InputError :message="form.errors.description" class="mt-2" />
          </div>
        </form>

        <DialogFooter>
          <Button type="button" variant="outline" @click="isCreateModalOpen = false">
            Cancelar
          </Button>
          <Button type="submit" @click="submit" :disabled="form.processing">
            <span v-if="form.processing">Creando...</span>
            <span v-else>Crear Transacción</span>
          </Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  </AppLayout>
</template>

<style scoped>
/* Ocultar flechas en input[type=number] para navegadores Webkit (Chrome, Safari) */
input[type='number']::-webkit-inner-spin-button,
input[type='number']::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Ocultar flechas en input[type=number] para Firefox */
input[type='number'] {
  -moz-appearance: textfield;
}
</style>

