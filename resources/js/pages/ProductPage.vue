<template>
  <div class="relative max-w-7xl mx-auto px-4 py-12 min-h-screen">
    
    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center items-center h-[60vh]">
      <div class="flex flex-col items-center gap-4 text-indigo-400 text-xl font-medium">
        <svg class="animate-spin h-10 w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
        <span class="animate-pulse">Loading Asset...</span>
      </div>
    </div>
    
    <div v-else-if="product" class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20">
      
      <!-- Left: Majestic Product Showcase -->
      <div class="relative group">
        <div class="absolute -inset-4 bg-gradient-to-tr from-indigo-500/20 via-purple-500/20 to-blue-500/20 rounded-[3rem] blur-3xl opacity-50 group-hover:opacity-100 transition-opacity duration-1000"></div>
        <div class="relative bg-slate-900/50 backdrop-blur-xl border border-white/10 rounded-[2.5rem] p-12 aspect-square flex items-center justify-center overflow-hidden shadow-2xl">
          <img 
            :src="product.image_url" 
            :alt="product.name" 
            class="w-full h-full object-contain mix-blend-screen scale-100 group-hover:scale-105 transition-transform duration-700 ease-out" 
          />
        </div>
        <!-- Image thumbnails placeholder -->
        <div class="flex gap-4 mt-6">
          <div class="w-24 h-24 rounded-2xl bg-slate-900 border-2 border-indigo-500 overflow-hidden p-2 cursor-pointer">
            <img :src="product.image_url" class="w-full h-full object-contain mix-blend-screen" />
          </div>
          <div class="w-24 h-24 rounded-2xl bg-slate-900/50 border border-white/10 overflow-hidden p-2 cursor-pointer hover:border-white/30 transition">
             <div class="w-full h-full bg-slate-800 rounded-xl flex items-center justify-center text-slate-500">Video</div>
          </div>
        </div>
      </div>

      <!-- Right: Product Details & Cart -->
      <div class="flex flex-col justify-center py-8">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 text-xs font-bold text-indigo-400 uppercase tracking-widest mb-6 w-max border border-indigo-500/20">
          {{ product.category }}
        </div>
        
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-tight mb-6">
          {{ product.name }}
        </h1>
        
        <div class="flex items-center gap-4 mb-8">
          <div class="flex items-center gap-1 text-yellow-500">
            <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
            <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
            <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
            <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
            <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
          </div>
          <a href="#reviews" class="text-indigo-400 hover:text-indigo-300 font-medium transition-colors">128 Reviews</a>
          <span class="text-slate-600">|</span>
          <span class="text-green-400 font-medium flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            In Stock
          </span>
        </div>

        <p class="text-lg text-slate-400 mb-10 leading-relaxed max-w-2xl">
          {{ product.description }}
        </p>

        <!-- Pricing & Action Panel -->
        <div class="bg-slate-900/80 border border-white/10 rounded-[2rem] p-8 backdrop-blur-md shadow-2xl relative overflow-hidden group/cart">
          <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/10 rounded-full blur-3xl group-hover/cart:bg-indigo-500/20 transition-colors"></div>
          
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 relative z-10">
            <div>
              <p class="text-slate-400 text-sm mb-1">NexusEngine Price</p>
              <div class="flex items-baseline gap-2">
                <span class="text-5xl font-black text-white tracking-tight">
                  <span class="text-3xl text-indigo-400 mr-1">$</span>{{ parseFloat(product.price).toLocaleString(undefined, {minimumFractionDigits: 2}) }}
                </span>
              </div>
              <p class="text-xs text-slate-500 mt-2">Free overnight shipping with NexusPrime</p>
            </div>
            
            <button class="bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-500 hover:to-blue-500 text-white px-8 py-5 rounded-2xl font-bold text-lg flex items-center justify-center gap-3 transition-all transform active:scale-95 shadow-[0_0_20px_rgba(79,70,229,0.4)] hover:shadow-[0_0_30px_rgba(79,70,229,0.6)] w-full sm:w-auto">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
              Add to Cart
            </button>
          </div>
        </div>

      </div>
    </div>
    
    <div v-else class="text-center py-20 text-slate-400">
      Product not found.
    </div>

    <!-- Details Tabs (Mocked) -->
    <div v-if="product" class="mt-32">
      <div class="border-b border-white/10 flex gap-8">
        <button class="text-indigo-400 border-b-2 border-indigo-400 pb-4 font-semibold text-lg">Overview</button>
        <button class="text-slate-400 hover:text-white pb-4 font-medium text-lg transition-colors">Specifications</button>
        <button class="text-slate-400 hover:text-white pb-4 font-medium text-lg transition-colors">Customer Reviews</button>
      </div>
      <div class="py-12">
        <p class="text-slate-400 text-lg leading-relaxed max-w-4xl mb-12">
          Detailed technical specifications and deep-dive marketing copy would go here, fully expanding on the capabilities of the {{ product.name }}. The layout allows for majestic scroll-triggered animations and deep feature explanations that tech enthusiasts love.
        </p>

        <h3 class="text-2xl font-bold text-white mb-6">Product Gallery</h3>
        <ExpandableGallery :images="galleryImages" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import ExpandableGallery from '../components/ExpandableGallery.vue'

const props = defineProps({
  id: {
    type: String,
    required: true
  }
})

const product = ref(null)
const loading = ref(true)

const galleryImages = computed(() => {
  if (!product.value) return []
  return [
    product.value.image_url,
    'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?q=80&w=2000&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1614624532983-4ce03382d63d?q=80&w=2000&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=2000&auto=format&fit=crop'
  ]
})

onMounted(async () => {
  try {
    // In a real app, we'd fetch `/api/products/${props.id}`
    // But since the Go microservice currently returns all products, 
    // we'll fetch all and filter for the prototype.
    const response = await fetch('/api/products')
    const data = await response.json()
    if (Array.isArray(data)) {
      product.value = data.find(p => p.id.toString() === props.id.toString())
    }
  } catch (error) {
    console.error('Failed to load product', error)
  } finally {
    loading.value = false
  }
})
</script>
