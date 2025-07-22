<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { ArrowLeft, Edit, Trash, User, ShoppingBag, Info, Calendar, GitCommit, Hash } from 'lucide-vue-next';
import { formatCurrency } from '@/lib/utils';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Separator } from '@/components/ui/separator';

interface User {
  id: number;
  name: string;
  email: string;
}

interface Product {
  id: number;
  name: string;
  price: number;
  points: number;
  description?: string;
  image_url?: string;
}

interface Sale {
  id: number;
  user_id: number;
  product_id: number;
  total_amount: number;
  points_earned: number;
  created_at: string;
  updated_at: string;
  user: User;
  product: Product;
}

interface Props {
  sale: Sale;
}

const props = defineProps<Props>();

function formatDate(dateString: string) {
  return new Date(dateString).toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
}

function goBack() {
  router.visit(route('admin.ventas.index'));
}

function editSale() {
  router.visit(route('admin.ventas.edit', props.sale));
}

function deleteSale() {
  if (confirm('¿Estás seguro de que quieres eliminar esta venta?')) {
    router.delete(route('admin.ventas.destroy', props.sale));
  }
}
</script>

<template>
  <AppLayout>
    <div class="p-6">
      <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4">
          <button @click="goBack" class="flex items-center gap-2 text-muted-foreground hover:text-foreground transition">
            <ArrowLeft class="w-4 h-4" />
            Volver
          </button>
          <h1 class="text-2xl font-bold">Detalles de la Venta #{{ sale.id }}</h1>
        </div>
        <div class="flex gap-2">
          <button @click="editSale" class="flex items-center gap-2 px-4 py-2 border rounded-lg hover:bg-muted transition">
            <Edit class="w-4 h-4" />
            Editar
          </button>
          <button @click="deleteSale" class="flex items-center gap-2 px-4 py-2 bg-destructive text-destructive-foreground rounded-lg hover:bg-destructive/90 transition">
            <Trash class="w-4 h-4" />
            Eliminar
          </button>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-4xl mx-auto">
        <!-- Información de la Venta -->
        <div class="bg-card rounded-lg border p-6 space-y-4">
          <h2 class="text-xl font-semibold">Información de la Venta</h2>
          <div class="flex justify-between">
            <span class="font-medium">ID de Venta:</span>
            <span class="font-mono">#{{ sale.id }}</span>
          </div>
          <div class="flex justify-between">
            <span class="font-medium">Total:</span>
            <span class="text-lg font-bold text-primary">{{ formatCurrency(sale.total_amount) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="font-medium">Puntos Ganados:</span>
            <span class="text-lg font-bold text-secondary">{{ sale.points_earned }}</span>
          </div>
          <div class="flex justify-between">
            <span class="font-medium">Fecha de Creación:</span>
            <span class="text-sm text-muted-foreground">{{ formatDate(sale.created_at) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="font-medium">Última Actualización:</span>
            <span class="text-sm text-muted-foreground">{{ formatDate(sale.updated_at) }}</span>
          </div>
        </div>

        <!-- Información del Cliente y Producto -->
        <div class="space-y-6">
            <div class="bg-card rounded-lg border p-6 space-y-4">
                <h2 class="text-xl font-semibold">Cliente</h2>
                <div class="flex justify-between">
                    <span class="font-medium">Nombre:</span>
                    <span>{{ sale.user.name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">Email:</span>
                    <span>{{ sale.user.email }}</span>
                </div>
            </div>
            <div class="bg-card rounded-lg border p-6 space-y-4">
                <h2 class="text-xl font-semibold">Producto Vendido</h2>
                <img v-if="sale.product.image_url" :src="`/${sale.product.image_url}`" :alt="sale.product.name" class="w-full h-auto rounded-lg object-cover mb-4 max-h-64">
                 <div class="flex justify-between">
                    <span class="font-medium">Nombre:</span>
                    <span class="text-right">{{ sale.product.name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">Precio Unitario:</span>
                    <span>{{ formatCurrency(sale.product.price) }}</span>
                </div>
                 <div class="flex justify-between">
                    <span class="font-medium">Puntos por Unidad:</span>
                    <span>{{ sale.product.points }}</span>
                </div>
            </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template> 