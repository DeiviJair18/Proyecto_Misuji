<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { ArrowLeft, Edit, TrendingUp, TrendingDown } from 'lucide-vue-next';

interface User {
  id: number;
  name: string;
  email: string;
}

interface Transaction {
  id: number;
  user: User;
  amount: number;
  transaction_type: string;
  description: string;
  created_at: string;
  updated_at: string;
}

interface Props {
  transaction: Transaction;
}

const props = defineProps<Props>();

const formatAmount = (amount: number) => {
  return new Intl.NumberFormat('es-PE', {
    style: 'currency',
    currency: 'PEN'
  }).format(amount);
};

const getTransactionTypeLabel = (type: string) => {
  const types: Record<string, string> = {
    'compra': 'Compra',
    'subasta': 'Subasta',
    'descuento': 'Descuento',
    'bonificacion': 'Bonificación',
    'transferencia': 'Transferencia',
    'reembolso': 'Reembolso',
    'otros': 'Otros'
  };
  return types[type] || type;
};

const getAmountColor = (amount: number) => {
  return amount >= 0 ? 'text-green-600' : 'text-red-600';
};

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleString('es-ES', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
};
</script>

<template>
  <Head title="Detalles de Transacción MiCoins" />

  <AppLayout>
    <div class="p-6">
      <div class="flex items-center gap-4 mb-6">
        <Link :href="route('admin.micoins.transactions.index')">
          <Button variant="ghost" size="sm">
            <ArrowLeft class="w-4 h-4 mr-2" />
            Volver
          </Button>
        </Link>
        <div>
          <h1 class="text-3xl font-bold tracking-tight">Detalles de Transacción</h1>
          <p class="text-muted-foreground">
            Información completa de la transacción MiCoins
          </p>
        </div>
        <div class="ml-auto">
          <Link :href="route('admin.micoins.transactions.edit', transaction.id)">
            <Button>
              <Edit class="w-4 h-4 mr-2" />
              Editar
            </Button>
          </Link>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Información Principal -->
        <Card>
          <CardHeader>
            <CardTitle>Información de la Transacción</CardTitle>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-sm font-medium text-muted-foreground">ID de Transacción:</span>
              <span class="font-mono text-sm">#{{ transaction.id }}</span>
            </div>
            
            <div class="flex items-center justify-between">
              <span class="text-sm font-medium text-muted-foreground">Monto:</span>
              <div class="flex items-center gap-2">
                <TrendingUp v-if="transaction.amount >= 0" class="w-4 h-4 text-green-600" />
                <TrendingDown v-else class="w-4 h-4 text-red-600" />
                <span :class="getAmountColor(transaction.amount)" class="font-bold text-lg">
                  {{ formatAmount(transaction.amount) }}
                </span>
              </div>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-sm font-medium text-muted-foreground">Tipo:</span>
              <Badge variant="secondary">
                {{ getTransactionTypeLabel(transaction.transaction_type) }}
              </Badge>
            </div>

            <div v-if="transaction.description" class="space-y-2">
              <span class="text-sm font-medium text-muted-foreground">Descripción:</span>
              <p class="text-sm bg-muted p-3 rounded-md">{{ transaction.description }}</p>
            </div>
          </CardContent>
        </Card>

        <!-- Información del Usuario -->
        <Card>
          <CardHeader>
            <CardTitle>Información del Usuario</CardTitle>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-sm font-medium text-muted-foreground">Nombre:</span>
              <span class="font-medium">{{ transaction.user.name }}</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-sm font-medium text-muted-foreground">Email:</span>
              <span class="font-mono text-sm">{{ transaction.user.email }}</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-sm font-medium text-muted-foreground">ID de Usuario:</span>
              <span class="font-mono text-sm">#{{ transaction.user.id }}</span>
            </div>
          </CardContent>
        </Card>

        <!-- Fechas -->
        <Card class="lg:col-span-2">
          <CardHeader>
            <CardTitle>Información Temporal</CardTitle>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-muted-foreground">Fecha de Creación:</span>
                <span class="text-sm">{{ formatDate(transaction.created_at) }}</span>
              </div>

              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-muted-foreground">Última Actualización:</span>
                <span class="text-sm">{{ formatDate(transaction.updated_at) }}</span>
              </div>
            </div>
          </CardContent>
        </Card>
      </div>
    </div>
  </AppLayout>
</template> 