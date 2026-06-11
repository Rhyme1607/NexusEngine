<template>
  <TracingBeam class="max-w-7xl mx-auto px-4 lg:pl-16 py-12 relative min-h-screen">
    
    <!-- Header -->
    <div class="mb-12 border-b border-white/5 pb-8">
      <h1 class="text-4xl md:text-5xl font-black text-white tracking-tight mb-4">
        All <span class="text-indigo-400">Products</span>
      </h1>
      <p class="text-slate-400 text-lg">
        Browse our entire inventory of premium, high-performance hardware.
      </p>
    </div>

    <div class="flex flex-col lg:flex-row gap-10 relative">
      <!-- Sidebar Filters -->
      <aside class="w-full lg:w-64 shrink-0">
        <div class="sticky top-28 bg-slate-900/50 backdrop-blur-xl border border-white/5 rounded-2xl p-6">
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-white font-bold text-lg flex items-center gap-2">
              <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
              Filters
            </h3>
            <button @click="resetFilters" class="text-xs text-slate-400 hover:text-white underline">Reset</button>
          </div>

          <!-- Category Filter -->
          <div class="mb-8">
            <h4 class="text-slate-300 font-semibold mb-4 text-sm uppercase tracking-wider">Categories</h4>
            <div class="space-y-3">
              <label v-for="cat in availableCategories" :key="cat" class="flex items-center gap-3 cursor-pointer group">
                <div class="relative flex items-center justify-center">
                  <input type="checkbox" :value="cat" v-model="selectedCategories" class="peer sr-only" />
                  <div class="w-5 h-5 border border-white/20 rounded bg-slate-900 peer-checked:bg-indigo-500 peer-checked:border-indigo-500 transition-colors group-hover:border-indigo-400"></div>
                  <svg class="w-3.5 h-3.5 text-white absolute opacity-0 peer-checked:opacity-100 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <span class="text-slate-400 group-hover:text-slate-200 transition-colors">{{ cat }}</span>
              </label>
            </div>
          </div>

          <!-- Price Filter -->
          <div>
            <h4 class="text-slate-300 font-semibold mb-4 text-sm uppercase tracking-wider">Max Price</h4>
            <div class="flex items-center gap-4">
              <input type="range" min="0" :max="maxAvailablePrice" v-model.number="maxPrice" class="w-full accent-indigo-500" />
            </div>
            <div class="mt-2 text-right text-indigo-400 font-bold">
              ${{ maxPrice.toLocaleString() }}
            </div>
          </div>
        </div>
      </aside>

      <!-- Main Product Grid -->
      <main class="flex-1">
        <div class="flex justify-between items-center mb-6">
          <p class="text-slate-400 text-sm">Showing <span class="text-white font-bold">{{ filteredProducts.length }}</span> products</p>
          <div class="flex items-center gap-2 text-sm">
            <span class="text-slate-400">Sort By:</span>
            <select v-model="sortBy" class="bg-slate-900 border border-white/10 text-white rounded-lg px-3 py-1.5 outline-none focus:border-indigo-500">
              <option value="featured">Featured</option>
              <option value="price-asc">Price: Low to High</option>
              <option value="price-desc">Price: High to Low</option>
            </select>
          </div>
        </div>

        <div v-if="loading" class="flex justify-center py-20">
            <div class="flex items-center gap-3 text-indigo-400 text-lg font-medium">
                <svg class="animate-spin h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                Fetching inventory...
            </div>
        </div>
        
        <div v-else-if="filteredProducts.length === 0" class="text-center py-20 bg-slate-900/30 rounded-2xl border border-white/5">
          <svg class="w-16 h-16 text-slate-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
          <h3 class="text-xl font-bold text-white mb-2">No products found</h3>
          <p class="text-slate-400">Try adjusting your filters to see more results.</p>
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <div v-for="product in filteredProducts" :key="product.id" 
               @click="goToProduct(product.id)"
               class="group relative bg-slate-900/80 backdrop-blur-xl border border-white/5 rounded-2xl overflow-hidden hover:border-indigo-500/50 hover:shadow-[0_8px_30px_rgb(0,0,0,0.5)] hover:-translate-y-1.5 transition-all duration-300 flex flex-col cursor-pointer">
            
            <div class="aspect-square bg-slate-950 p-6 relative flex items-center justify-center overflow-hidden border-b border-white/5">
              <img :src="product.image_url" :alt="product.name" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500 mix-blend-screen" />
              <div class="absolute inset-0 bg-slate-950/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-sm">
                <button class="bg-white/10 hover:bg-indigo-500 border border-white/20 hover:border-indigo-500 text-white px-6 py-2 rounded-full font-medium transition-all transform scale-90 group-hover:scale-100 duration-300 shadow-xl">
                  View Details
                </button>
              </div>
            </div>

            <div class="p-5 flex flex-col flex-1">
              <div class="flex items-center justify-between mb-2">
                  <div class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest">{{ product.category }}</div>
                  <div class="flex items-center gap-0.5 text-yellow-500">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    <span class="text-xs text-slate-500 ml-1">(128)</span>
                  </div>
              </div>
              
              <h3 class="font-semibold text-base text-slate-100 mb-2 line-clamp-2 leading-tight group-hover:text-indigo-300 transition-colors" :title="product.name">
                {{ product.name }}
              </h3>
              
              <div class="mt-auto pt-4 flex items-center justify-between">
                <span class="text-2xl font-bold text-white tracking-tight">
                  <span class="text-indigo-400 text-base mr-0.5">$</span>{{ parseFloat(product.price).toLocaleString(undefined, {minimumFractionDigits: 2}) }}
                </span>
                
                <button @click.stop class="bg-indigo-600/10 hover:bg-indigo-500 text-indigo-400 hover:text-white border border-indigo-500/30 w-10 h-10 rounded-xl flex items-center justify-center transition-all shadow-[0_0_15px_rgba(79,70,229,0.1)] hover:shadow-[0_0_20px_rgba(79,70,229,0.4)] active:scale-95 group/btn">
                  <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </button>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>

    <!-- Origami Logos Section -->
    <section class="mt-32 pt-20 border-t border-white/5">
      <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-white">Brands We Carry</h2>
        <p class="text-slate-400 mt-2">Official retail partners with the best in the industry.</p>
      </div>
      
      <LogoOrigami>
        <LogoOrigamiItem class="bg-green-600">
          <svg class="w-16 h-16 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z"/></svg>
        </LogoOrigamiItem>
        <LogoOrigamiItem class="bg-blue-600">
          <svg class="w-16 h-16 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
        </LogoOrigamiItem>
        <LogoOrigamiItem class="bg-red-600">
          <svg class="w-16 h-16 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
        </LogoOrigamiItem>
        <LogoOrigamiItem class="bg-purple-600">
          <svg class="w-16 h-16 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 22h20L12 2zm0 3.5L18.5 19H5.5L12 5.5z"/></svg>
        </LogoOrigamiItem>
        <LogoOrigamiItem class="bg-yellow-600">
          <svg class="w-16 h-16 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </LogoOrigamiItem>
      </LogoOrigami>
    </section>

  </TracingBeam>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import LogoOrigami from '../components/LogoOrigami.vue'
import LogoOrigamiItem from '../components/LogoOrigamiItem.vue'
import TracingBeam from '../components/TracingBeam.vue'

const router = useRouter()
const products = ref([])
const loading = ref(true)

// Filters
const selectedCategories = ref([])
const maxPrice = ref(5000)
const sortBy = ref('featured')

const availableCategories = computed(() => {
  const cats = new Set(products.value.map(p => p.category))
  return Array.from(cats).sort()
})

const maxAvailablePrice = computed(() => {
  if (!products.value.length) return 5000
  return Math.ceil(Math.max(...products.value.map(p => parseFloat(p.price))))
})

const resetFilters = () => {
  selectedCategories.value = []
  maxPrice.value = maxAvailablePrice.value
  sortBy.value = 'featured'
}

const filteredProducts = computed(() => {
  let result = products.value

  // Category Filter
  if (selectedCategories.value.length > 0) {
    result = result.filter(p => selectedCategories.value.includes(p.category))
  }

  // Price Filter
  result = result.filter(p => parseFloat(p.price) <= maxPrice.value)

  // Sort
  if (sortBy.value === 'price-asc') {
    result = result.slice().sort((a, b) => parseFloat(a.price) - parseFloat(b.price))
  } else if (sortBy.value === 'price-desc') {
    result = result.slice().sort((a, b) => parseFloat(b.price) - parseFloat(a.price))
  }

  return result
})

const goToProduct = (id) => {
  router.push(`/product/${id}`)
}

onMounted(async () => {
  try {
    const response = await fetch('/api/products')
    const data = await response.json()
    if (Array.isArray(data)) {
      products.value = data
      maxPrice.value = maxAvailablePrice.value
    }
  } catch (error) {
    console.error('Failed to load products', error)
  } finally {
    loading.value = false
  }
})
</script>
