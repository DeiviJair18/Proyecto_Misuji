<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Edit, Trash, Plus, Eye, BarChart3 } from 'lucide-vue-next';
import { formatCurrency } from '@/lib/utils';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';

interface User {
  id: number;
  name: string;
}

interface Product {
  id: number;
  name:string;
}

interface Sale {
  id: number;
  user_id: number;
  product_id: number;
  total_amount: number;
  points_earned: number;
  created_at: string;
  user: User;
  product: Product;
}

interface Props {
  sales: Sale[];
}

const props = defineProps<Props>();

function openCreate() {
  router.visit(route('admin.ventas.create'));
}

function openEdit(sale: Sale) {
  router.visit(route('admin.ventas.edit', sale));
}

function openShow(sale: Sale) {
  router.visit(route('admin.ventas.show', sale));
}

function deleteSale(sale: Sale) {
  if (confirm('¿Estás seguro de que quieres eliminar esta venta?')) {
    router.delete(route('admin.ventas.destroy', sale), {
      preserveScroll: true,
    });
  }
}

function openStatistics() {
  router.visit(route('admin.ventas.statistics'));
}

function formatDate(dateString: string) {
  return new Date(dateString).toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
}
</script>

<template>
  <AppLayout>
    <div class="p-6">
      <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <h1 class="text-2xl font-bold">Gestión de Ventas</h1>
        <div class="flex gap-2">
          <button class="flex items-center gap-2 px-4 py-2 border rounded-lg hover:bg-muted transition" @click="openStatistics">
            <BarChart3 class="w-4 h-4" /> Estadísticas
          </button>
          <button class="flex items-center gap-2 px-4 py-2 bg-primary text-primary-foreground rounded-lg hover:bg-primary/90 transition" @click="openCreate">
            <Plus class="w-4 h-4" /> Nueva Venta
          </button>
        </div>
      </div>

      <div class="bg-card rounded-lg border">
        <div class="p-4">
          <h2 class="text-lg font-semibold">Listado de Ventas</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full">
              <thead class="bg-muted/50">
                <tr class="border-b">
                  <th class="p-4 text-left font-medium">ID</th>
                  <th class="p-4 text-left font-medium">Usuario</th>
                  <th class="p-4 text-left font-medium">Producto</th>
                  <th class="p-4 text-left font-medium">Total</th>
                  <th class="p-4 text-left font-medium">Puntos</th>
                  <th class="p-4 text-left font-medium">Fecha</th>
                  <th class="p-4 text-right font-medium">Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="sales.length === 0">
                    <td colspan="7" class="text-center py-8 text-muted-foreground">
                        No hay ventas registradas.
                    </td>
                </tr>
                <tr v-for="sale in sales" :key="sale.id" class="border-b hover:bg-muted/50">
                  <td class="p-4">{{ sale.id }}</td>
                  <td class="p-4">{{ sale.user?.name || 'N/A' }}</td>
                  <td class="p-4">{{ sale.product?.name || 'N/A' }}</td>
                  <td class="p-4">{{ formatCurrency(sale.total_amount) }}</td>
                  <td class="p-4">{{ sale.points_earned }}</td>
                  <td class="p-4">{{ formatDate(sale.created_at) }}</td>
                  <td class="p-4">
                    <div class="flex justify-end gap-2">
                      <button @click="openShow(sale)" title="Ver detalles" class="p-2 rounded-md hover:bg-muted">
                        <Eye class="w-4 h-4" />
                      </button>
                      <button @click="openEdit(sale)" title="Editar" class="p-2 rounded-md hover:bg-muted">
                        <Edit class="w-4 h-4" />
                      </button>
                      <button @click="deleteSale(sale)" title="Eliminar" class="p-2 rounded-md text-destructive hover:bg-destructive/10">
                        <Trash class="w-4 h-4" />
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

