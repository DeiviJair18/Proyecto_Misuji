<script setup lang="ts">
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import {
  Gift,
  Truck,
  Star,
  PackageSearch,
  Heart,
  ShoppingCart,
  Eye,
  TrendingUp,
  Shield,
  Clock,
  MapPin,
  Phone,
  Mail,
  Facebook,
  Instagram,
  Menu,
  X
} from 'lucide-vue-next'
import { ref, onMounted, onUnmounted } from 'vue'
import { usePage } from '@inertiajs/vue3'

// Props para recibir datos del servidor
defineProps({
  bestsellers: {
    type: Array,
    default: () => []
  },
  featuredProducts: {
    type: Array,
    default: () => []
  }
})

const showMobileMenu = ref(false)
const page = usePage()
const user = page.props.auth.user

// Slider logic
const currentSlide = ref(0)
const slides = ref([
  {
    title: 'Bienvenido a Misuji Store',
    subtitle: 'Tu tienda especializada en figuras de anime y cultura japonesa',
    image: 'https://cdn.alfabetajuega.com/alfabetajuega/2022/12/mejores-figuras-dragon-ball.jpg?width=1200'
  },
  {
    title: 'Figuras Auténticas',
    subtitle: 'Importadas directamente desde Japón con garantía de calidad',
    image: 'https://www.japonalternativo.com/wp-content/uploads/2019/03/comprar-figuras-de-anime-en-Jap%C3%B3n.jpg'
  },
  {
    title: 'Ediciones Limitadas',
    subtitle: 'Productos exclusivos que no encontrarás en ningún otro lugar',
    image: 'https://alfabetajuega.com/hero/2023/02/mejores-figuras-anime-baratas.jpg?width=1200&aspect_ratio=16:9'
  }
])

// Auto-play slider
let slideInterval: NodeJS.Timeout | null = null

function startAutoPlay() {
  slideInterval = setInterval(() => {
    nextSlide()
  }, 5000) // Change slide every 5 seconds
}

function stopAutoPlay() {
  if (slideInterval) {
    clearInterval(slideInterval)
    slideInterval = null
  }
}

function nextSlide() {
  currentSlide.value = (currentSlide.value + 1) % slides.value.length
}

function previousSlide() {
  currentSlide.value = currentSlide.value === 0
    ? slides.value.length - 1
    : currentSlide.value - 1
}

function goToSlide(index: number) {
  currentSlide.value = index
}

// Start auto-play when component mounts
onMounted(() => {
  startAutoPlay()
})

onUnmounted(() => {
  stopAutoPlay()
})

// Función para formatear precio
function formatPrice(price: number | string) {
  const numericPrice = typeof price === 'string' ? parseFloat(price) : price;
  if (isNaN(numericPrice)) return 'S/ 0.00';
  return `S/ ${numericPrice.toFixed(2)}`;
}

// Función para obtener el color del stock
function getStockColor(stock: number | string) {
  const numericStock = typeof stock === 'string' ? parseInt(stock) : stock;
  if (isNaN(numericStock)) return 'text-gray-600';
  if (numericStock > 10) return 'text-green-600';
  if (numericStock > 0) return 'text-yellow-600';
  return 'text-red-600';
}

// Función para verificar si es producto destacado
function isBestSeller(product: any) {
  return product.is_best_seller || false
}

function hasMiCoins(product: any) {
  return product.has_micoins || false
}
</script>

<template>
  <main class="min-h-screen bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <!-- Logo -->
          <div class="flex items-center space-x-2">
            <img src="/imagenes_Misuji/logo.png" alt="Misuji Store Logo" class="w-10 h-10 object-contain rounded-md bg-white shadow" />
          </div>

          <!-- Desktop Navigation -->
          <div class="hidden md:flex items-center space-x-8">
            <Link :href="route('admin.productos.index')" class="text-gray-700 hover:text-red-600 transition-colors duration-200">
              Catálogo
            </Link>
            <Link :href="route('admin.subastas')" class="text-gray-700 hover:text-red-600 transition-colors duration-200">
              Subastas
            </Link>
            <Link :href="route('admin.micoins.index')" class="text-gray-700 hover:text-red-600 transition-colors duration-200">
              MiCoins
            </Link>
            <template v-if="user">
              <div class="flex items-center gap-2">
                <span class="text-gray-700 font-medium">¡Hola, {{ user.name }}!</span>
                <template v-if="user.roles && user.roles.includes('admin')">
                  <Link :href="route('admin.dashboard')" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors duration-200">
                    Dashboard
                  </Link>
                </template>

              </div>
            </template>
            <template v-else>
              <Link :href="route('login')" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors duration-200">
                Iniciar Sesión
              </Link>
            </template>
          </div>

          <!-- Mobile menu button -->
          <div class="md:hidden">
            <button @click="showMobileMenu = !showMobileMenu" class="text-gray-700 hover:text-red-600">
              <Menu v-if="!showMobileMenu" class="w-6 h-6" />
              <X v-else class="w-6 h-6" />
            </button>
          </div>
        </div>

        <!-- Mobile Navigation -->
        <div v-if="showMobileMenu" class="md:hidden py-4 border-t">
          <div class="flex flex-col space-y-4">
            <Link :href="route('admin.productos.index')" class="text-gray-700 hover:text-red-600 transition-colors duration-200">
              Catálogo
            </Link>
            <Link :href="route('admin.subastas')" class="text-gray-700 hover:text-red-600 transition-colors duration-200">
              Subastas
            </Link>
            <Link :href="route('admin.micoins.index')" class="text-gray-700 hover:text-red-600 transition-colors duration-200">
              MiCoins
            </Link>
            <template v-if="user">
              <div class="flex flex-col items-center gap-2">
                <span class="text-gray-700 font-medium text-center">¡Hola, {{ user.name }}!</span>
                <template v-if="user.roles && user.roles.includes('admin')">
                  <Link :href="route('admin.dashboard')" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors duration-200 text-center w-full">
                    Dashboard
                  </Link>
                </template>
                <template v-else>
                  <button disabled class="bg-gray-400 text-white px-4 py-2 rounded-lg cursor-not-allowed opacity-50 text-center w-full">
                    Dashboard
                  </button>
                </template>
              </div>
            </template>
            <template v-else>
              <Link :href="route('login')" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors duration-200 text-center">
                Iniciar Sesión
              </Link>
            </template>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative">
      <!-- Slider -->
      <div class="relative h-96 md:h-[500px] lg:h-[600px] overflow-hidden">
        <!-- Slide 1 -->
        <div
          v-for="(slide, index) in slides"
          :key="index"
          :class="[
            'absolute inset-0 transition-all duration-1000 ease-in-out',
            currentSlide === index ? 'opacity-100 z-10' : 'opacity-0 z-0'
          ]"
        >
          <!-- Background Image -->
          <div
            class="absolute inset-0 bg-cover bg-center bg-no-repeat"
            :style="{
              backgroundImage: `url(${slide.image})`,
              backgroundColor: '#1f2937' // Fallback color
            }"
          >
            <!-- Overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-black/40"></div>
          </div>

          <!-- Content -->
          <div class="relative z-20 h-full flex items-center justify-center">
            <div class="text-center text-white max-w-4xl mx-auto px-4">
              <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold mb-6 animate-fade-in">
                {{ slide.title }}
              </h1>
              <p class="text-xl md:text-2xl mb-8 opacity-90 animate-fade-in-delay">
                {{ slide.subtitle }}
              </p>
              <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-delay-2">
                <Link
                  :href="route('admin.productos.index')"
                  class="bg-red-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors duration-200"
                >
                  Explorar Catálogo
                </Link>
                <Link
                  :href="route('admin.subastas')"
                  class="bg-gray-800 text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-900 transition-colors duration-200"
                >
                  Ver Subastas
                </Link>
              </div>
            </div>
          </div>
        </div>

        <!-- Navigation Dots -->
        <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 z-30 flex space-x-3">
          <button
            v-for="(slide, index) in slides"
            :key="index"
            @click="goToSlide(index)"
            :class="[
              'w-3 h-3 rounded-full transition-all duration-300',
              currentSlide === index
                ? 'bg-red-600 scale-125'
                : 'bg-white bg-opacity-50 hover:bg-opacity-75'
            ]"
          ></button>
        </div>

        <!-- Navigation Arrows -->
        <button
          @click="previousSlide"
          class="absolute left-4 top-1/2 transform -translate-y-1/2 z-30 bg-black bg-opacity-50 text-white p-3 rounded-full hover:bg-opacity-75 transition-all duration-300"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
          </svg>
        </button>
        <button
          @click="nextSlide"
          class="absolute right-4 top-1/2 transform -translate-y-1/2 z-30 bg-black bg-opacity-50 text-white p-3 rounded-full hover:bg-opacity-75 transition-all duration-300"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
          </svg>
        </button>
      </div>
    </section>

    <!-- Delivery Banner -->
    <section class="bg-gradient-to-r from-primary-600 to-primary-700 text-red-700 py-4">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-center space-x-3">
          <Gift class="w-6 h-6 animate-bounce" />
          <span class="text-lg font-semibold">
            🎁 Entregas gratuitas en Plaza de Armas, todos los sábados de 12:00 a 16:00 PM
          </span>
          <Gift class="w-6 h-6 animate-bounce" />
        </div>
      </div>
    </section>

    <!-- Bestsellers Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Productos Más Vendidos</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
          Las figuras favoritas de nuestra comunidad. Productos auténticos con garantía de calidad
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div
          v-for="product in bestsellers"
          :key="product.id"
          class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-1"
        >
          <!-- Product Image -->
          <div class="relative mb-4">
            <img
              :src="'/' + product.image_url"
              :alt="product.name"
              class="w-full h-48 object-cover rounded-lg border"
              v-if="product.image_url"
            />
            <div v-else class="w-full h-48 bg-gray-100 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center">
              <PackageSearch class="w-12 h-12 text-gray-400" />
            </div>

            <!-- Badges -->
            <div class="absolute top-2 right-2 flex flex-col gap-1">
              <div v-if="isBestSeller(product)" class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium flex items-center gap-1">
                <Star class="w-3 h-3 fill-current" />
                Top
              </div>
              <div v-if="hasMiCoins(product)" class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium flex items-center gap-1">
                <TrendingUp class="w-3 h-3" />
                MiCoins
              </div>
            </div>
          </div>

          <!-- Product Info -->
          <h3 class="font-bold text-lg text-gray-900 mb-2 line-clamp-2">{{ product.name }}</h3>
          <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ product.description }}</p>

          <div class="flex items-center justify-between mb-3">
            <span class="text-xl font-bold text-green-600">{{ formatPrice(product.price) }}</span>
            <span :class="getStockColor(product.stock || 0)" class="text-sm font-medium">
              Stock: {{ product.stock || 0 }}
            </span>
          </div>

          <!-- Actions -->
          <div class="flex gap-2">
            <button class="flex-1 bg-primary-600 text-white px-3 py-2 rounded-lg text-sm font-medium hover:bg-primary-700 transition-colors duration-200">
              Ver Detalles
            </button>
            <button class="p-2 text-gray-600 hover:text-primary-600 transition-colors duration-200">
              <Heart class="w-5 h-5" />
            </button>
          </div>
        </div>
      </div>

      <div class="text-center">
        <Link
          :href="route('admin.productos.index')"
          class="bg-primary-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-primary-700 transition-colors duration-200"
        >
          Ver Todos los Productos
        </Link>
      </div>
    </section>

    <!-- Features Section -->
    <section class="bg-white py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div class="text-center">
            <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
              <Truck class="w-8 h-8 text-primary-600" />
            </div>
            <h3 class="text-xl font-semibold mb-2">Envío Gratuito</h3>
            <p class="text-gray-600">Entregas gratuitas en Plaza de Armas todos los sábados</p>
          </div>

          <div class="text-center">
            <div class="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
              <Shield class="w-8 h-8 text-yellow-600" />
            </div>
            <h3 class="text-xl font-semibold mb-2">Productos Auténticos</h3>
            <p class="text-gray-600">Importados directamente desde Japón con garantía de autenticidad</p>
          </div>

          <div class="text-center">
            <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
              <Gift class="w-8 h-8 text-primary-600" />
            </div>
            <h3 class="text-xl font-semibold mb-2">MiCoins Rewards</h3>
            <p class="text-gray-600">Gana puntos con cada compra y canjéalos por descuentos</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
          <!-- Company Info -->
          <div class="md:col-span-2">
            <div class="flex items-center space-x-2 mb-4">
              <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                <span class="text-white font-bold text-sm">M</span>
              </div>
              <span class="text-xl font-bold">Misuji Store</span>
            </div>
            <p class="text-gray-300 mb-4 max-w-md">
              Tu tienda especializada en figuras de anime y cultura japonesa.
              Importamos directamente desde Japón para traerte los productos más auténticos.
            </p>

            <!-- Social Links -->
            <div class="flex space-x-4">
              <a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 p-2 rounded-lg hover:bg-gray-800" aria-label="Facebook">
                <Facebook class="w-6 h-6" />
              </a>
              <a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 p-2 rounded-lg hover:bg-gray-800" aria-label="Instagram">
                <Instagram class="w-6 h-6" />
              </a>
            </div>
          </div>

          <!-- Quick Links -->
          <div>
            <h3 class="text-lg font-semibold mb-4">Enlaces Rápidos</h3>
            <ul class="space-y-2">
              <li>
                <Link :href="route('admin.productos.index')" class="text-gray-300 hover:text-white transition-colors duration-200">
                  Catálogo
                </Link>
              </li>
              <li>
                <Link :href="route('admin.subastas')" class="text-gray-300 hover:text-white transition-colors duration-200">
                  Subastas
                </Link>
              </li>
              <li>
                <Link :href="route('admin.micoins.index')" class="text-gray-300 hover:text-white transition-colors duration-200">
                  MiCoins
                </Link>
              </li>
              <li>
                <a href="#" class="text-gray-300 hover:text-white transition-colors duration-200">
                  Términos y Condiciones
                </a>
              </li>
            </ul>
          </div>

          <!-- Contact -->
          <div>
            <h3 class="text-lg font-semibold mb-4">Contacto</h3>
            <ul class="space-y-2 text-gray-300">
              <li class="flex items-center gap-2">
                <Phone class="w-4 h-4" />
                WhatsApp: +51 999 999 999
              </li>
              <li class="flex items-center gap-2">
                <Mail class="w-4 h-4" />
                info@misujistore.com
              </li>
              <li class="flex items-center gap-2">
                <MapPin class="w-4 h-4" />
                Plaza de Armas
              </li>
              <li class="flex items-center gap-2">
                <Clock class="w-4 h-4" />
                Sábados 12:00 - 16:00 PM
              </li>
            </ul>
          </div>
        </div>

        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-300">
          <p>&copy; 2025 Misuji Store. Todos los derechos reservados.</p>
        </div>
      </div>
    </footer>
  </main>
</template>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

@keyframes bounce {
  0%, 20%, 53%, 80%, 100% {
    transform: translate3d(0,0,0);
  }
  40%, 43% {
    transform: translate3d(0, -30px, 0);
  }
  70% {
    transform: translate3d(0, -15px, 0);
  }
  90% {
    transform: translate3d(0, -4px, 0);
  }
}

.animate-bounce {
  animation: bounce 2s infinite;
}

/* Slider animations */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in {
  animation: fadeIn 1s ease-out;
}

.animate-fade-in-delay {
  animation: fadeIn 1s ease-out 0.3s both;
}

.animate-fade-in-delay-2 {
  animation: fadeIn 1s ease-out 0.6s both;
}

/* Smooth transitions for slider */
.transition-all {
  transition: all 0.3s ease-in-out;
}

/* Hover effects for navigation */
button:hover {
  transform: scale(1.05);
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .text-7xl {
    font-size: 2.5rem;
  }

  .text-6xl {
    font-size: 2rem;
  }
}
</style>
