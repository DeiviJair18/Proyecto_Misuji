<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
// import { type BreadcrumbItem } from '@/types';
import { Head, usePage } from '@inertiajs/vue3';
// import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import { ref, computed, onMounted } from 'vue';
import { Bar, Doughnut } from 'vue-chartjs';
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
  ArcElement,
} from 'chart.js';
import { DollarSign, Users, Coins, Gavel, Package, TrendingUp, Database } from 'lucide-vue-next';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'

// Registrar los componentes de Chart.js
ChartJS.register(
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
  ArcElement
);

interface Product {
  id: number;
  name: string;
  price: number;
  image_url?: string;
  stock?: number;
  sold_units?: number;
}

interface Auction {
  id: number;
  product_id: number;
  product?: Product;
  start_date: string;
  end_date: string;
  highest_bid: number;
  status: string;
}

interface Stat {
  value: number
  percentageChange?: number
  change?: number
}

interface Stats {
  totalSales: Stat
  newUsers: Stat
  activeMiCoins: Stat
  activeAuctions: Stat
}

interface Props {
  stats: Stats
  products: Product[]
  auctions: Auction[]
  filters?: {
    filterType: string
    selectedDate: string
    selectedMonth: string
    startDate: string
    endDate: string
    periodLabel: string
  }
}

const props = defineProps<Props>()

const page = usePage();

// Filtros de fecha
const filterType = ref(props.filters?.filterType || 'month');
const selectedDate = ref(props.filters?.selectedDate || new Date().toISOString().split('T')[0]);
const selectedMonth = ref(props.filters?.selectedMonth || new Date().toISOString().slice(0, 7));

// Función para aplicar filtros
function applyFilters() {
  const params = new URLSearchParams();
  params.set('filter', filterType.value);
  
  if (filterType.value === 'day') {
    params.set('date', selectedDate.value);
  } else if (filterType.value === 'month') {
    params.set('month', selectedMonth.value);
  }
  
  window.location.href = `/admin/dashboard?${params.toString()}`;
}
const productos = computed<Product[]>(() => Array.isArray(page.props.products) ? page.props.products as Product[] : []);
const auctions = computed<Auction[]>(() => Array.isArray(page.props.auctions) ? page.props.auctions as Auction[] : []);

const subastasActivasCount = computed(() => auctions.value.length);

function formatTimeRemaining(endDateString: string) {
  const endDate = new Date(endDateString);
  const now = new Date();
  const diff = endDate.getTime() - now.getTime();

  if (diff <= 0) {
    return 'Finalizada';
  }

  const days = Math.floor(diff / (1000 * 60 * 60 * 24));
  const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

  let remaining = '';
  if (days > 0) remaining += `${days}d `;
  if (hours > 0) remaining += `${hours}h `;
  if (minutes > 0 && days === 0) remaining += `${minutes}m`;

  return remaining.trim() || 'Menos de un minuto';
}

// Datos para el gráfico de barras
const barChartData = computed(() => ({
  labels: productos.value.map((p: Product) => p.name),
  datasets: [
    {
      label: 'Precio (S/)',
      data: productos.value.map((p: Product) => p.price),
      backgroundColor: 'rgba(59, 130, 246, 0.5)',
      borderColor: 'rgba(59, 130, 246, 1)',
      borderWidth: 1,
    },
    {
      label: 'Stock',
      data: productos.value.map((p: Product) => p.stock || 0),
      backgroundColor: 'rgba(16, 185, 129, 0.5)',
      borderColor: 'rgba(16, 185, 129, 1)',
      borderWidth: 1,
    }
  ]
}));

const barChartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      position: 'top' as const,
    },
    title: {
      display: true,
      text: 'Precios y Stock por Producto'
    }
  }
};

// Datos para el gráfico de dona
const doughnutChartData = computed(() => ({
  labels: productos.value.map((p: Product) => p.name),
  datasets: [
    {
      data: productos.value.map((p: Product) => p.price),
      backgroundColor: [
        '#FF6384',
        '#36A2EB',
        '#FFCE56',
        '#4BC0C0',
        '#9966FF',
        '#FF9F40',
        '#FF6384',
        '#C9CBCF'
      ],
      borderWidth: 2,
      borderColor: '#fff'
    }
  ]
}));

const doughnutChartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      position: 'bottom' as const,
    },
    title: {
      display: true,
      text: 'Distribución de Precios'
    }
  }
};

const ventasTotales = 12450
const nuevosUsuarios = 248
const miCoinsActivos = 15420
const subastasActivas = 3

// Ejemplo: obtener los 5 más vendidos (puedes ajustar la lógica)
const productosMasVendidos = computed(() => {
  return [...productos.value]
    .slice(0, 5)
    .map((p: Product) => ({
      nombre: p.name,
      unidades: p.stock || 0,
      monto: p.price || 0
    }));
});

// ... aquí puedes preparar los datos para los charts ...
// Ejemplo: ventas por producto para un chart de barras
const chartLabels = computed(() => productos.value.map((p: Product) => p.name));
const chartData = computed(() => productos.value.map((p: Product) => p.sold_units || 0));

const subastas = [
  { nombre: 'Zero Two Wedding Dress Figure', puja: 285, tiempo: '2 días', pujas: 15 },
  { nombre: 'Tanjirō Kamado Premium Figure', puja: 195, tiempo: '5 días', pujas: 8 }
]

const miCoinsCirculacion = 15420
const miCoinsGanadosMes = 2150

const breadcrumbs = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

const formatCurrency = (value: number) => {
  return new Intl.NumberFormat('es-PE', {
    style: 'currency',
    currency: 'PEN'
  }).format(value)
}

const formatNumber = (value: number) => {
  return new Intl.NumberFormat('es-PE').format(value)
}
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-8 bg-gray-50 min-h-screen">
            <h1 class="text-3xl font-bold mb-2">Dashboard</h1>
            <p class="text-gray-500 mb-4">Resumen general de Misuji Store</p>
            
            <!-- Filtros de fecha -->
            <div class="bg-white rounded-xl p-4 shadow mb-8">
                <div class="flex flex-col sm:flex-row items-center gap-4">
                    <div class="flex items-center gap-2">
                        <label class="text-sm font-medium text-gray-700">Filtrar por:</label>
                        <select v-model="filterType" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="month">Mes</option>
                            <option value="day">Día</option>
                        </select>
                    </div>
                    
                    <div v-if="filterType === 'month'" class="flex items-center gap-2">
                        <label class="text-sm font-medium text-gray-700">Mes:</label>
                        <input 
                            type="month" 
                            v-model="selectedMonth" 
                            class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                    </div>
                    
                    <div v-if="filterType === 'day'" class="flex items-center gap-2">
                        <label class="text-sm font-medium text-gray-700">Día:</label>
                        <input 
                            type="date" 
                            v-model="selectedDate" 
                            class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                    </div>
                    
                    <button 
                        @click="applyFilters"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium"
                    >
                        Aplicar Filtro
                    </button>
                    
                    <div v-if="props.filters?.periodLabel" class="text-sm text-gray-600 bg-gray-100 px-3 py-2 rounded-lg">
                        Período: {{ props.filters.periodLabel }}
                    </div>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4 mb-8">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Ventas Totales</CardTitle>
                        <DollarSign class="h-5 w-5 text-red-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(props.stats.totalSales.value) }}</div>
                        <p
                            :class="[
                                'text-xs text-muted-foreground mt-1',
                                (props.stats.totalSales.percentageChange ?? 0) >= 0 ? 'text-green-600' : 'text-red-600'
                            ]"
                        >
                            {{ (props.stats.totalSales.percentageChange ?? 0).toFixed(2) }}% vs mes anterior
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Nuevos Usuarios</CardTitle>
                        <Users class="h-5 w-5 text-yellow-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatNumber(props.stats.newUsers.value) }}</div>
                        <p
                            :class="[
                                'text-xs text-muted-foreground mt-1',
                                (props.stats.newUsers.percentageChange ?? 0) >= 0 ? 'text-green-600' : 'text-red-600'
                            ]"
                        >
                            {{ (props.stats.newUsers.percentageChange ?? 0).toFixed(2) }}% vs mes anterior
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">MiCoins Activos</CardTitle>
                        <Database class="h-5 w-5 text-pink-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatNumber(props.stats.activeMiCoins.value) }}</div>
                        <p
                            :class="[
                                'text-xs text-muted-foreground mt-1',
                                (props.stats.activeMiCoins.percentageChange ?? 0) >= 0 ? 'text-green-600' : 'text-red-600'
                            ]"
                        >
                            {{ (props.stats.activeMiCoins.percentageChange ?? 0).toFixed(2) }}% vs mes anterior
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Subastas Activas</CardTitle>
                        <Gavel class="h-5 w-5 text-orange-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatNumber(props.stats.activeAuctions.value) }}</div>
                        <p
                            :class="[
                                'text-xs text-muted-foreground mt-1',
                                (props.stats.activeAuctions.change ?? 0) >= 0 ? 'text-green-600' : 'text-red-600'
                            ]"
                        >
                            <span v-if="(props.stats.activeAuctions.change ?? 0) > 0">+</span>{{ props.stats.activeAuctions.change ?? 0 }} vs mes anterior
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Gráficos con Chart.js -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Gráfico de barras -->
                <div class="bg-white rounded-xl p-6 shadow">
                    <h2 class="text-lg font-bold mb-4">Precios y Stock por Producto</h2>
                    <div class="h-80">
                        <Bar
                            :data="barChartData"
                            :options="barChartOptions"
                        />
                    </div>
                </div>

                <!-- Gráfico de dona -->
                <div class="bg-white rounded-xl p-6 shadow">
                    <h2 class="text-lg font-bold mb-4">Distribución de Precios</h2>
                    <div class="h-80">
                        <Doughnut
                            :data="doughnutChartData"
                            :options="doughnutChartOptions"
                        />
                    </div>
                </div>
            </div>

            <!-- Productos más vendidos y subastas activas -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl p-6 shadow col-span-2">
                    <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
                        Productos en Base de Datos
                        <Package class="w-5 h-5 text-blue-500" />
                    </h2>
                    <div v-for="(prod, i) in productosMasVendidos" :key="prod.nombre" class="flex items-center justify-between py-2 border-b last:border-b-0">
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 flex items-center justify-center rounded-full font-bold text-white"
                                  :class="['bg-blue-500', i > 0 && 'bg-gray-300 text-gray-700']">
                                {{ i + 1 }}
                            </span>
                            <div>
                                <div class="font-semibold">{{ prod.nombre }}</div>
                                <div class="text-xs text-gray-500">Stock: {{ prod.unidades }} unidades</div>
                            </div>
                        </div>
                        <div class="font-bold text-gray-700">S/ {{ prod.monto.toLocaleString() }}</div>
                    </div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow">
                    <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
                        Subastas Activas
                        <Gavel class="w-5 h-5 text-red-500" />
                    </h2>
                    <div v-if="auctions.length === 0" class="text-center text-gray-500 py-8">
                        No hay subastas activas en este momento.
                    </div>
                    <div v-else>
                        <div v-for="sub in auctions" :key="sub.id" class="mb-4 pb-4 border-b last:border-b-0">
                            <div class="font-semibold">{{ sub.product?.name || 'Producto sin nombre' }}</div>
                            <div class="text-sm text-gray-500">Puja actual: <span class="text-red-500 font-bold">S/ {{ sub.highest_bid }}</span></div>
                            <div class="text-xs text-gray-500">Tiempo restante: <span class="font-semibold">{{ formatTimeRemaining(sub.end_date) }}</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de productos de la base de datos -->


            <!-- Uso de MiCoins -->
            <div class="bg-white rounded-xl p-6 shadow mt-8 flex flex-col items-center">
                <div class="text-3xl font-bold text-orange-600 mb-2">{{ miCoinsCirculacion.toLocaleString() }}</div>
                <div class="text-gray-500 mb-1">MiCoins en circulación</div>
                <div class="text-green-600 text-xs font-semibold">Ganados este mes: +{{ miCoinsGanadosMes }}</div>
            </div>
        </div>
    </AppLayout>
</template>
