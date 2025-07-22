<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { ArrowLeft, TrendingUp, TrendingDown, DollarSign, Users, Activity } from 'lucide-vue-next';

interface MonthlyTransaction {
  month: number;
  year: number;
  count: number;
  total: number;
}

interface TransactionByType {
  transaction_type: string;
  count: number;
  total: number;
}

interface Props {
  totalTransactions: number;
  totalPositive: number;
  totalNegative: number;
  netBalance: number;
  transactionsByType: TransactionByType[];
  monthlyTransactions: MonthlyTransaction[];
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

const getMonthName = (month: number) => {
  const months = [
    'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
  ];
  return months[month - 1];
};
</script>

<template>
  <Head title="Estadísticas de Transacciones MiCoins" />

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
          <h1 class="text-3xl font-bold tracking-tight">Estadísticas de Transacciones</h1>
          <p class="text-muted-foreground">
            Resumen y análisis de las transacciones MiCoins
          </p>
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
            <div class="text-2xl font-bold">{{ totalTransactions }}</div>
            <p class="text-xs text-muted-foreground">
              Transacciones registradas
            </p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Total Positivo</CardTitle>
            <TrendingUp class="h-4 w-4 text-green-600" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold text-green-600">{{ formatAmount(totalPositive) }}</div>
            <p class="text-xs text-muted-foreground">
              MiCoins ganados
            </p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Total Negativo</CardTitle>
            <TrendingDown class="h-4 w-4 text-red-600" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold text-red-600">{{ formatAmount(totalNegative) }}</div>
            <p class="text-xs text-muted-foreground">
              MiCoins gastados
            </p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Balance Neto</CardTitle>
            <DollarSign class="h-4 w-4 text-muted-foreground" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold" :class="netBalance >= 0 ? 'text-green-600' : 'text-red-600'">
              {{ formatAmount(netBalance) }}
            </div>
            <p class="text-xs text-muted-foreground">
              Balance general
            </p>
          </CardContent>
        </Card>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Transacciones por Tipo -->
        <Card>
          <CardHeader>
            <CardTitle>Transacciones por Tipo</CardTitle>
          </CardHeader>
          <CardContent>
            <div class="space-y-4">
              <div
                v-for="type in transactionsByType"
                :key="type.transaction_type"
                class="flex items-center justify-between p-3 bg-muted rounded-lg"
              >
                <div class="flex items-center gap-3">
                  <Badge variant="secondary">
                    {{ getTransactionTypeLabel(type.transaction_type) }}
                  </Badge>
                  <span class="text-sm text-muted-foreground">
                    {{ type.count }} transacciones
                  </span>
                </div>
                <span class="font-medium" :class="type.total >= 0 ? 'text-green-600' : 'text-red-600'">
                  {{ formatAmount(type.total) }}
                </span>
              </div>
            </div>
          </CardContent>
        </Card>

        <!-- Transacciones Mensuales -->
        <Card>
          <CardHeader>
            <CardTitle>Transacciones Mensuales (Últimos 6 meses)</CardTitle>
          </CardHeader>
          <CardContent>
            <div class="space-y-4">
              <div
                v-for="month in monthlyTransactions"
                :key="`${month.year}-${month.month}`"
                class="flex items-center justify-between p-3 bg-muted rounded-lg"
              >
                <div class="flex items-center gap-3">
                  <span class="font-medium">
                    {{ getMonthName(month.month) }} {{ month.year }}
                  </span>
                  <span class="text-sm text-muted-foreground">
                    {{ month.count }} transacciones
                  </span>
                </div>
                <span class="font-medium" :class="month.total >= 0 ? 'text-green-600' : 'text-red-600'">
                  {{ formatAmount(month.total) }}
                </span>
              </div>
            </div>
          </CardContent>
        </Card>
      </div>
    </div>
  </AppLayout>
</template> 