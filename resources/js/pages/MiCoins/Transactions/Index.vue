<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow
} from '@/components/ui/table'
// import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { ArrowLeft } from 'lucide-vue-next'

interface Transaction {
  id: number
  amount: number
  transaction_type: string
  description: string
  created_at: string
  user: {
    name: string
    email: string
  } | null
}

interface PaginatedTransactions {
  data: Transaction[]
  links: {
    first: string
    last: string
    prev: string | null
    next: string | null
  }
  meta: {
    current_page: number
    from: number
    last_page: number
    path: string
    per_page: number
    to: number
    total: number
  }
}

interface Props {
  transactions: PaginatedTransactions
}

defineProps<Props>()

const formatDate = (dateString: string) => {
  const date = new Date(dateString)
  return new Intl.DateTimeFormat('es-ES', {
    dateStyle: 'long',
    timeStyle: 'short'
  }).format(date)
}

const formatAmount = (amount: number) => {
  return new Intl.NumberFormat('es-PE', {
    style: 'currency',
    currency: 'PEN'
  }).format(amount)
}
</script>

<template>
  <Head title="Historial de Transacciones" />

  <AppLayout>
    <div class="p-6">
      <div class="flex items-center gap-4 mb-6">
        <Link :href="route('admin.micoins.index')">
          <Button variant="outline">
            <ArrowLeft class="w-4 h-4 mr-2" />
            Regresar
          </Button>
        </Link>
        <h1 class="text-2xl font-semibold">Historial de Transacciones de MiCoins</h1>
      </div>
      <Card>
        <CardContent class="pt-6">
          <Table>
            <TableHeader>
              <TableRow>
                <TableHead>Usuario</TableHead>
                <TableHead>Tipo</TableHead>
                <TableHead class="text-right">Monto</TableHead>
                <TableHead>Descripción</TableHead>
                <TableHead>Fecha</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              <TableRow v-if="transactions.data.length === 0">
                <TableCell :colspan="5" class="text-center py-10 text-muted-foreground">
                  No hay transacciones registradas.
                </TableCell>
              </TableRow>
              <TableRow v-else v-for="tx in transactions.data" :key="tx.id">
                <TableCell>
                  <div v-if="tx.user" class="font-medium">{{ tx.user.name }}</div>
                  <div v-if="tx.user" class="text-sm text-muted-foreground">{{ tx.user.email }}</div>
                  <div v-else class="text-sm text-muted-foreground italic">Usuario no encontrado</div>
                </TableCell>
                <TableCell>
                  <!-- <Badge variant="outline">{{ tx.transaction_type }}</Badge> -->
                  <span>{{ tx.transaction_type }}</span>
                </TableCell>
                <TableCell
                  :class="[
                    'text-right font-medium',
                    tx.amount > 0 ? 'text-green-600' : 'text-red-600'
                  ]"
                >
                  {{ tx.amount > 0 ? '+' : '' }}{{ formatAmount(tx.amount) }}
                </TableCell>
                <TableCell>{{ tx.description }}</TableCell>
                <TableCell>{{ formatDate(tx.created_at) }}</TableCell>
              </TableRow>
            </TableBody>
          </Table>
        </CardContent>
      </Card>

      <!-- Paginación -->
      <div v-if="transactions && transactions.meta && transactions.data.length > 0" class="flex justify-center items-center space-x-4 mt-6">
        <Button as="a" :href="transactions.links.prev" :disabled="!transactions.links.prev" variant="outline">
          Anterior
        </Button>
        <span class="text-sm text-gray-500">
          Página {{ transactions.meta.current_page }} de {{ transactions.meta.last_page }}
        </span>
        <Button as="a" :href="transactions.links.next" :disabled="!transactions.links.next" variant="outline">
          Siguiente
        </Button>
      </div>
    </div>
  </AppLayout>
</template> 