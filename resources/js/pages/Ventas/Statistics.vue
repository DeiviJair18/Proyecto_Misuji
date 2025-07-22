<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { ArrowLeft, TrendingUp, DollarSign, Award, Calendar } from 'lucide-vue-next';
import { formatCurrency } from '@/lib/utils';

interface MonthlySale {
  month: number;
  year: number;
  count: number;
  revenue: number;
}

interface Props {
  totalSales: number;
  totalRevenue: number;
  totalPointsEarned: number;
  monthlySales: MonthlySale[];
}

const props = defineProps<Props>();

const monthNames = [
  'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
  'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
];

function formatMonth(month: number, year: number) {
  return `${monthNames[month - 1]} ${year}`;
}

function goBack() {
  router.visit(route('admin.ventas.index'));
}

const bestMonth = computed(() => {
    if (props.monthlySales.length === 0) return null;
    // Find the month with the highest revenue
    return props.monthlySales.reduce((prev, current) => (prev.revenue > current.revenue) ? prev : current);
});
</script>

<template>
  <AppLayout>
    <div class="p-6">
      <div class="flex items-center gap-4 mb-6">
        <button @click="goBack" class="flex items-center gap-2 text-muted-foreground hover:text-foreground transition">
          <ArrowLeft class="w-4 h-4" />
          Volver
        </button>
        <h1 class="text-2xl font-bold">Estadísticas de Ventas</h1>
      </div>

      <div class="max-w-4xl mx-auto">
        <!-- Tarjetas de resumen -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <div class="bg-card rounded-lg border p-6 flex items-center gap-4">
            <div class="p-3 bg-primary/10 rounded-full">
              <TrendingUp class="w-6 h-6 text-primary" />
            </div>
            <div>
              <p class="text-sm text-muted-foreground">Total de Ventas</p>
              <p class="text-2xl font-bold">{{ totalSales }}</p>
            </div>
          </div>

          <div class="bg-card rounded-lg border p-6 flex items-center gap-4">
            <div class="p-3 bg-green-500/10 rounded-full">
              <DollarSign class="w-6 h-6 text-green-500" />
            </div>
            <div>
              <p class="text-sm text-muted-foreground">Ingresos Totales</p>
              <p class="text-2xl font-bold">{{ formatCurrency(totalRevenue || 0) }}</p>
            </div>
          </div>

          <div class="bg-card rounded-lg border p-6 flex items-center gap-4">
            <div class="p-3 bg-secondary/10 rounded-full">
              <Award class="w-6 h-6 text-secondary" />
            </div>
            <div>
              <p class="text-sm text-muted-foreground">Puntos Totales Ganados</p>
              <p class="text-2xl font-bold">{{ totalPointsEarned ? totalPointsEarned.toLocaleString() : 0 }}</p>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- Ventas mensuales -->
          <div class="bg-card rounded-lg border p-6">
            <div class="flex items-center gap-2 mb-4">
              <Calendar class="w-5 h-5" />
              <h2 class="text-lg font-semibold">Ventas por Mes (Últimos 6 meses)</h2>
            </div>
            <div v-if="monthlySales.length > 0" class="space-y-4">
              <div
                v-for="sale in monthlySales"
                :key="`${sale.year}-${sale.month}`"
                class="flex items-center justify-between p-3 bg-muted rounded-lg"
              >
                <div class="font-medium">
                  {{ formatMonth(sale.month, sale.year) }}
                </div>
                <div class="flex items-center gap-6 text-sm">
                  <div class="text-center">
                    <p class="text-muted-foreground">Ventas</p>
                    <p class="font-bold">{{ sale.count }}</p>
                  </div>
                  <div class="text-center">
                    <p class="text-muted-foreground">Ingresos</p>
                    <p class="font-bold text-green-600">
                      {{ formatCurrency(sale.revenue) }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div v-else class="text-center text-muted-foreground py-8">
              No hay datos de ventas mensuales disponibles.
            </div>
          </div>

          <!-- Rendimiento -->
          <div class="bg-card rounded-lg border p-6">
            <h3 class="text-lg font-semibold mb-4">Rendimiento Destacado</h3>
            <div class="space-y-4">
              <div class="flex justify-between items-center">
                <span class="text-muted-foreground">Promedio por venta</span>
                <span class="font-medium">
                  {{ totalSales > 0 ? formatCurrency(totalRevenue / totalSales) : formatCurrency(0) }}
                </span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-muted-foreground">Puntos promedio por venta</span>
                <span class="font-medium">
                  {{ totalSales > 0 ? Math.round(totalPointsEarned / totalSales) : 0 }}
                </span>
              </div>
              <div v-if="bestMonth" class="border-t pt-4 mt-2">
                 <h4 class="font-semibold text-sm mb-2">Mejor Mes (por ingresos)</h4>
                <div class="flex justify-between items-center">
                  <span class="text-muted-foreground">Mes</span>
                  <span class="font-medium">
                    {{ formatMonth(bestMonth.month, bestMonth.year) }}
                  </span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-muted-foreground">Ventas</span>
                  <span class="font-medium">
                    {{ bestMonth.count }}
                  </span>
                </div>
                 <div class="flex justify-between items-center">
                  <span class="text-muted-foreground">Ingresos</span>
                  <span class="font-medium text-green-600">
                    {{ formatCurrency(bestMonth.revenue) }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template> 