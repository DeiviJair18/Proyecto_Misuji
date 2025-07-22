<script setup>
import { ref, watch, onMounted, computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import {
  Loader2,
  ImagePlus,
  Package,
  FileText,
  DollarSign,
  Star,
  Ruler,
  Tag,
  Package2,
  Upload,
  X,
  CheckCircle
} from 'lucide-vue-next'

const props = defineProps({
  product: Object,
  onSuccess: Function,
  stateOptions: Object,
  categories: Array,
  tags: Array,
})

const emit = defineEmits(['close', 'created', 'updated'])

// Computed properties para el buscador de categorías
const filteredCategories = computed(() => {
  if (!categorySearch.value) {
    return props.categories || []
  }
  return (props.categories || []).filter(cat => 
    cat.name.toLowerCase().includes(categorySearch.value.toLowerCase())
  )
})

const selectedCategoryName = computed(() => {
  if (!form.category_id) return ''
  const category = props.categories?.find(cat => cat.id == form.category_id)
  return category ? category.name : ''
})

const form = useForm({
  name: '',
  description: '',
  price: '',
  size: '',
  state: '',
  points: '',
  stock: '',
  image: null,
  category_id: '',
  tag_ids: [],
})

const imagePreview = ref(null)
const categorySearch = ref('')
const showCategoryDropdown = ref(false)

// Función para inicializar el formulario con los datos del producto
function initializeForm() {
  if (props.product) {
    form.name = props.product.name || ''
    form.description = props.product.description || ''
    form.price = props.product.price ? Number(props.product.price) : 0
    form.size = props.product.size || ''
    form.state = props.product.state || 1
    form.points = props.product.points ? Number(props.product.points) : 0
    form.stock = props.product.stock ? Number(props.product.stock) : 0
    form.image = null
    form.category_id = props.product.category_id || ''
    form.tag_ids = props.product.tags ? props.product.tags.map(t => t.id) : []
    imagePreview.value = props.product.image_url ? '/' + props.product.image_url : null
    
    // Inicializar el buscador de categorías
    if (form.category_id) {
      const category = props.categories?.find(cat => cat.id == form.category_id)
      categorySearch.value = category ? category.name : ''
    } else {
      categorySearch.value = ''
    }
  } else {
    form.reset()
    form.state = 1 // Estado por defecto
    form.category_id = ''
    form.tag_ids = []
    imagePreview.value = null
    categorySearch.value = ''
  }
}

// Función para manejar cambios en el stock
function handleStockChange() {
  if (form.stock == 0) {
    form.state = 2 // Cambiar a "Agotado" automáticamente
  } else if (form.stock > 0 && form.state == 2) {
    form.state = 1 // Cambiar a "Activo" si tenía stock 0 y ahora tiene stock
  }
}

// Inicializar el formulario cuando el componente se monta
onMounted(() => {
  initializeForm()
})

// Watcher para cuando cambie el producto
watch(() => props.product, () => {
  initializeForm()
}, { deep: true })

// Watcher para cerrar dropdown cuando se deje de escribir
let searchTimeout
watch(categorySearch, (newValue) => {
  // Limpiar timeout anterior
  if (searchTimeout) {
    clearTimeout(searchTimeout)
  }
  
  // Si el campo está vacío, cerrar dropdown inmediatamente
  if (!newValue) {
    showCategoryDropdown.value = false
    return
  }
  
  // Si hay texto, cerrar dropdown después de 2 segundos de inactividad
  searchTimeout = setTimeout(() => {
    showCategoryDropdown.value = false
  }, 2000)
})

function onImageChange(e) {
  const file = e.target.files[0]
  form.image = file
  if (file) {
    const reader = new FileReader()
    reader.onload = ev => {
      imagePreview.value = ev.target.result
    }
    reader.readAsDataURL(file)
  } else {
    imagePreview.value = null
  }
}

function removeImage() {
  form.image = null
  imagePreview.value = null
}

function selectCategory(category) {
  form.category_id = category.id
  categorySearch.value = category.name
  showCategoryDropdown.value = false
}

function closeCategoryDropdown() {
  // Pequeño delay para permitir que el click en una opción se ejecute primero
  setTimeout(() => {
    showCategoryDropdown.value = false
  }, 150)
}

function submit() {
  // Log para debuggear qué se está enviando
  console.log('Datos del formulario a enviar:', {
    name: form.name,
    description: form.description,
    price: form.price,
    size: form.size,
    state: form.state,
    points: form.points,
    stock: form.stock,
    image: form.image,
    isEditing: !!(props.product && props.product.id)
  })

  // Validación manual antes de enviar
  if (!form.name || form.name.trim() === '') {
    console.error('Nombre está vacío')
    return
  }

  if (!form.price || form.price <= 0) {
    console.error('Precio está vacío o es inválido:', form.price)
    return
  }

  if (!form.points || form.points < 0) {
    console.error('Puntos está vacío o es inválido:', form.points)
    return
  }

  if (form.stock === null || form.stock === undefined || form.stock < 0) {
    console.error('Stock está vacío o es inválido:', form.stock)
    return
  }

  if (props.product && props.product.id) {
    console.log('Enviando actualización para producto ID:', props.product.id)

    // Para actualización, solo enviar la imagen si se seleccionó una nueva
    const formData = {
      name: form.name,
      description: form.description,
      price: form.price,
      size: form.size,
      state: form.state,
      points: form.points,
      stock: form.stock
    }

    // Solo agregar imagen si se seleccionó una nueva
    if (form.image) {
      formData.image = form.image
    }

    console.log('FormData que se enviará:', formData)
    console.log('Tipos de datos:', {
      name: typeof formData.name,
      price: typeof formData.price,
      points: typeof formData.points
    })

    console.log('=== Enviando petición PUT ===')
    emit('close')

    form.put(route('admin.productos.update', props.product.id), formData, {
      forceFormData: true,
      onSuccess: () => {
        console.log('=== onSuccess ejecutado ===')
        console.log('Producto actualizado exitosamente')
        emit('updated')
        emit('close')
        if (props.onSuccess) props.onSuccess()
      },
      onError: (errors) => {
        console.log('=== onError ejecutado ===')
        console.error('Errores al actualizar:', errors)
        console.error('FormData que se intentó enviar:', formData)
      },
      onFinish: () => {
        console.log('=== onFinish ejecutado ===')
        console.log('Petición PUT finalizada')
      }
    })
  } else {
    console.log('Enviando nuevo producto')
    form.post(route('admin.productos.store'), {
      forceFormData: true,
      onSuccess: () => {
        console.log('Producto creado exitosamente')
        form.reset()
        imagePreview.value = null
        emit('created')
        emit('close')
        if (props.onSuccess) props.onSuccess()
      },
      onError: (errors) => {
        console.error('Errores al crear:', errors)
      }
    })
  }
}
</script>

<template>
  <div class="p-4 md:p-6 max-w-4xl mx-auto bg-white rounded-xl shadow-lg border">
    <!-- Header -->
    <div class="flex items-center gap-3 mb-6 pb-4 border-b">
      <div class="p-2 bg-blue-100 rounded-lg">
        <Package class="w-6 h-6 text-blue-600" />
      </div>
      <div>
        <h2 class="text-2xl font-bold text-gray-800">
          {{ props.product ? 'Editar Producto' : 'Nuevo Producto' }}
        </h2>
        <p class="text-gray-500 text-sm">
          {{ props.product ? 'Modifica la información del producto' : 'Completa la información del nuevo producto' }}
        </p>
      </div>
    </div>

    <form @submit.prevent="submit" enctype="multipart/form-data" class="space-y-6">
      <!-- Primera fila: Información básica y Precios -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Información básica -->
        <div class="space-y-4">
          <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
            <FileText class="w-5 h-5 text-blue-500" />
            Información Básica
          </h3>

          <div>
            <label class="block text-sm font-semibold mb-2 text-gray-700">Nombre del Producto</label>
            <div class="relative">
              <Package class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4" />
              <input
                v-model="form.name"
                type="text"
                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                required
                placeholder="Ingresa el nombre del producto"
                :class="{ 'border-red-300 focus:ring-red-500': form.errors.name }"
              />
            </div>
            <span v-if="form.errors.name" class="text-red-500 text-xs mt-1 flex items-center gap-1">
              <X class="w-3 h-3" />
              {{ form.errors.name }}
            </span>
          </div>

          <div>
            <label class="block text-sm font-semibold mb-2 text-gray-700">Descripción</label>
            <textarea
              v-model="form.description"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none"
              rows="4"
              placeholder="Describe las características del producto..."
              :class="{ 'border-red-300 focus:ring-red-500': form.errors.description }"
            ></textarea>
            <span v-if="form.errors.description" class="text-red-500 text-xs mt-1 flex items-center gap-1">
              <X class="w-3 h-3" />
              {{ form.errors.description }}
            </span>
          </div>
        </div>

        <!-- Precios y puntos -->
        <div class="space-y-4">
          <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
            <DollarSign class="w-5 h-5 text-green-500" />
            Precios y Puntos
          </h3>

          <div class="space-y-4">
            <div>
              <label class="block text-sm font-semibold mb-2 text-gray-700">Precio (S/)</label>
              <div class="relative">
                <DollarSign class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4" />
                <input
                  v-model="form.price"
                  type="number"
                  step="0.01"
                  class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                  required
                  placeholder="0.00"
                  :class="{ 'border-red-300 focus:ring-red-500': form.errors.price }"
                />
              </div>
              <span v-if="form.errors.price" class="text-red-500 text-xs mt-1 flex items-center gap-1">
                <X class="w-3 h-3" />
                {{ form.errors.price }}
              </span>
            </div>

            <div>
              <label class="block text-sm font-semibold mb-2 text-gray-700">Puntos</label>
              <div class="relative">
                <Star class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4" />
                <input
                  v-model="form.points"
                  type="number"
                  class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                  required
                  placeholder="0"
                  :class="{ 'border-red-300 focus:ring-red-500': form.errors.points }"
                />
              </div>
              <span v-if="form.errors.points" class="text-red-500 text-xs mt-1 flex items-center gap-1">
                <X class="w-3 h-3" />
                {{ form.errors.points }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Segunda fila: Características e Inventario -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Características -->
        <div class="space-y-4">
          <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
            <Tag class="w-5 h-5 text-purple-500" />
            Características
          </h3>

          <div class="space-y-4">
            <div>
              <label class="block text-sm font-semibold mb-2 text-gray-700">Tamaño</label>
              <div class="relative">
                <Ruler class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4" />
                <input
                  v-model="form.size"
                  type="text"
                  class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                  placeholder="Ej: 45 cm"
                  :class="{ 'border-red-300 focus:ring-red-500': form.errors.size }"
                />
              </div>
              <span v-if="form.errors.size" class="text-red-500 text-xs mt-1 flex items-center gap-1">
                <X class="w-3 h-3" />
                {{ form.errors.size }}
              </span>
            </div>

            <div>
              <label class="block text-sm font-semibold mb-2 text-gray-700">Estado</label>
              <div class="relative">
                <Tag class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4" />
                <select
                  v-model="form.state"
                  class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition appearance-none bg-white"
                  :class="{ 'border-red-300 focus:ring-red-500': form.errors.state }"
                >
                  <option value="">Selecciona un estado</option>
                  <option v-for="(text, value) in stateOptions" :key="value" :value="parseInt(value)">
                    {{ text }}
                  </option>
                </select>
                <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                  <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                  </svg>
                </div>
              </div>
              <span v-if="form.errors.state" class="text-red-500 text-xs mt-1 flex items-center gap-1">
                <X class="w-3 h-3" />
                {{ form.errors.state }}
              </span>
            </div>
            <div>
              <label class="block text-sm font-semibold mb-2 text-gray-700">Categoría</label>
              <div class="relative">
                <Tag class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4" />
                <input
                  v-model="categorySearch"
                  @focus="showCategoryDropdown = true"
                  @blur="closeCategoryDropdown"
                  @keydown.enter="closeCategoryDropdown"
                  @keydown.escape="closeCategoryDropdown"
                  type="text"
                  class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white"
                  placeholder="Buscar categoría..."
                />
                <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                  <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                  </svg>
                </div>
                
                <!-- Dropdown de categorías -->
                <div v-if="showCategoryDropdown && filteredCategories.length > 0" class="absolute top-full left-0 right-0 z-50 bg-white border border-gray-300 rounded-lg shadow-lg max-h-48 overflow-y-auto mt-1">
                  <div 
                    v-for="cat in filteredCategories.slice(0, 4)" 
                    :key="cat.id"
                    @click="selectCategory(cat)"
                    class="px-4 py-2 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-b-0 flex items-center gap-2"
                  >
                    <Tag class="w-4 h-4 text-blue-500" />
                    <span class="text-gray-700">{{ cat.name }}</span>
                  </div>
                  <div v-if="filteredCategories.length > 4" class="px-4 py-2 text-xs text-gray-500 bg-gray-50 border-t border-gray-200">
                    Mostrando 4 de {{ filteredCategories.length }} categorías. Escribe para buscar más...
                  </div>
                </div>
                
                <!-- Overlay invisible para cerrar dropdown al hacer click fuera -->
                <div 
                  v-if="showCategoryDropdown" 
                  @click="closeCategoryDropdown"
                  class="fixed inset-0 z-40"
                  style="background: transparent;"
                ></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Inventario y Etiquetas -->
        <div class="space-y-4">
          <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
            <Package2 class="w-5 h-5 text-orange-500" />
            Inventario
          </h3>

          <div>
            <label class="block text-sm font-semibold mb-2 text-gray-700">Stock Disponible</label>
            <div class="relative">
              <Package2 class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4" />
              <input
                v-model="form.stock"
                type="number"
                min="0"
                @input="handleStockChange"
                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                placeholder="0"
                :class="{ 'border-red-300 focus:ring-red-500': form.errors.stock }"
              />
            </div>
            <span v-if="form.errors.stock" class="text-red-500 text-xs mt-1 flex items-center gap-1">
              <X class="w-3 h-3" />
              {{ form.errors.stock }}
            </span>
            <p class="text-xs text-gray-500 mt-1">
              💡 Cuando el stock sea 0, el estado cambiará automáticamente a "Agotado"
            </p>
          </div>

          <div>
            <label class="block text-sm font-semibold mb-2 text-gray-700">Etiquetas</label>
            <div class="flex flex-wrap gap-2">
              <label v-for="tag in props.tags" :key="tag.id" class="flex items-center gap-2 bg-blue-50 px-3 py-1 rounded-full cursor-pointer border border-blue-200 hover:bg-blue-100 transition">
                <input type="checkbox" :value="tag.id" v-model="form.tag_ids" class="accent-blue-500" />
                <span class="text-blue-700">{{ tag.name }}</span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <!-- Imagen -->
      <div class="space-y-4">
        <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
          <Upload class="w-5 h-5 text-indigo-500" />
          Imagen del Producto
        </h3>

        <div class="space-y-3">
          <div class="relative">
            <input
              type="file"
              @change="onImageChange"
              accept="image/*"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
              :class="{ 'border-red-300 focus:ring-red-500': form.errors.image }"
            />
            <div v-if="form.processing" class="absolute right-3 top-1/2 transform -translate-y-1/2">
              <Loader2 class="animate-spin w-5 h-5 text-blue-600" />
            </div>
          </div>

          <div v-if="imagePreview" class="relative inline-block">
            <img :src="imagePreview" alt="preview" class="w-32 h-32 object-cover rounded-lg border shadow-sm" />
            <button
              type="button"
              @click="removeImage"
              class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 transition"
              title="Eliminar imagen"
            >
              <X class="w-4 h-4" />
            </button>
          </div>

          <span v-if="form.errors.image" class="text-red-500 text-xs flex items-center gap-1">
            <X class="w-3 h-3" />
            {{ form.errors.image }}
          </span>
        </div>
      </div>

      <!-- Botones de acción -->
      <div class="flex flex-col sm:flex-row justify-end gap-3 pt-6 border-t">
        <button
          type="button"
          class="px-4 md:px-6 py-3 text-gray-600 hover:text-gray-800 transition font-medium order-2 sm:order-1"
          @click="$emit('close')"
        >
          Cancelar
        </button>
        <button
          type="submit"
          class="px-4 md:px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium flex items-center gap-2 shadow-lg order-1 sm:order-2"
          :disabled="form.processing"
        >
          <Loader2 v-if="form.processing" class="animate-spin w-4 h-4" />
          <CheckCircle v-else class="w-4 h-4" />
          {{ form.processing ? 'Guardando...' : (props.product ? 'Actualizar' : 'Crear') }}
        </button>
      </div>
    </form>
  </div>
</template>
