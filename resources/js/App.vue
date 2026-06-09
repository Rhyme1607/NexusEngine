<template>
  <div class="min-h-screen bg-slate-950 text-slate-50 selection:bg-indigo-500/30 font-sans relative overflow-x-hidden">
    <!-- Animated Background Orbs -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
      <div class="absolute -top-[10%] -left-[10%] w-[40vw] h-[40vw] rounded-full bg-indigo-600/20 blur-[100px] animate-blob"></div>
      <div class="absolute top-[20%] -right-[10%] w-[30vw] h-[30vw] rounded-full bg-fuchsia-600/20 blur-[100px] animate-blob animation-delay-2000"></div>
      <div class="absolute -bottom-[10%] left-[20%] w-[35vw] h-[35vw] rounded-full bg-blue-600/20 blur-[100px] animate-blob animation-delay-4000"></div>
    </div>

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 flex items-center justify-between px-8 py-4 backdrop-blur-2xl bg-slate-950/50 border-b border-white/5 animate-in fade-in slide-in-from-top-4 duration-1000">
      <div class="text-2xl font-bold tracking-tighter flex items-center gap-2">
        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-fuchsia-500 flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
        </div>
        Nexus<span class="text-indigo-400 font-light">Engine</span>
      </div>
      <div class="flex gap-8 text-sm font-medium text-slate-300">
        <a href="#" class="hover:text-white transition-colors relative group">
            Products
            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full"></span>
        </a>
        <a href="#" class="hover:text-white transition-colors relative group">
            Collections
            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full"></span>
        </a>
      </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative z-10 flex flex-col items-center justify-center px-4 pt-32 pb-20">
      <div class="text-center space-y-6 max-w-4xl animate-in fade-in slide-in-from-bottom-8 duration-1000 delay-200 fill-mode-both">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-sm text-indigo-300 font-medium mb-4 backdrop-blur-md hover:bg-indigo-500/20 transition-colors cursor-default">
          <span class="relative flex h-2 w-2">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
          </span>
          Go Microservice Connection Established
        </div>

        <!-- The text you asked to change! -->
        <h1 class="text-5xl md:text-7xl font-bold tracking-tight bg-gradient-to-br from-white via-indigo-100 to-indigo-500 bg-clip-text text-transparent pb-2">
          Velocity-Driven Search.
        </h1>
        <p class="text-lg md:text-xl text-slate-400 max-w-2xl mx-auto font-light leading-relaxed">
          Powered by Golang to deliver lightning-fast product results. Bypassing standard ORMs for a pure, unadulterated search experience.
        </p>
        
        <!-- Search Bar -->
        <div class="mt-12 mx-auto max-w-2xl relative group">
          <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 via-fuchsia-500 to-blue-500 rounded-2xl blur-lg opacity-40 group-hover:opacity-75 transition duration-500"></div>
          <div class="relative flex items-center bg-slate-900/90 backdrop-blur-2xl border border-white/10 rounded-2xl p-2 shadow-2xl transition-transform duration-300 group-hover:scale-[1.01]">
            <svg class="w-6 h-6 text-slate-400 ml-4 group-focus-within:text-indigo-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input 
              v-model="searchQuery"
              @input="handleSearch"
              type="text" 
              placeholder="Search components, modules, or tools..." 
              class="w-full bg-transparent border-none text-white px-4 py-3 outline-none placeholder:text-slate-500 text-lg focus:ring-0"
            />
            <div v-if="loading" class="mr-4">
                <svg class="animate-spin h-5 w-5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </div>
            <button class="bg-indigo-600 hover:bg-indigo-500 text-white px-8 py-3 rounded-xl font-medium transition-all active:scale-95 shadow-[0_0_20px_rgba(79,70,229,0.3)]">
              Search
            </button>
          </div>
        </div>
      </div>
    </header>
    
    <!-- Product Grid -->
    <main class="relative z-10 max-w-7xl mx-auto px-4 pb-32 animate-in fade-in slide-in-from-bottom-12 duration-1000 delay-500 fill-mode-both">
      <div v-if="initialLoading" class="flex justify-center py-20">
          <div class="flex items-center gap-2 text-indigo-400">
              <svg class="animate-spin h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
              Connecting to Grid...
          </div>
      </div>
      
      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div v-for="(product, index) in products" :key="product.id" 
             class="group relative bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-2xl overflow-hidden hover:border-indigo-500/50 hover:shadow-[0_0_30px_rgba(79,70,229,0.15)] hover:-translate-y-1 transition-all duration-300 cursor-pointer animate-in fade-in zoom-in-95 fill-mode-both duration-500"
             :style="{ animationDelay: `${index * 50}ms` }">
          
          <!-- Inner Glow Hover Effect -->
          <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/10 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

          <div class="aspect-[4/3] bg-slate-950/50 flex items-center justify-center p-4 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-tr from-slate-800 to-slate-900 opacity-40 group-hover:scale-110 transition-transform duration-700"></div>
            <!-- Dynamic Icon based on category -->
            <svg class="w-16 h-16 text-slate-600 relative z-10 group-hover:text-indigo-400 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
          </div>

          <div class="p-6 relative z-10">
            <div class="flex items-center justify-between mb-3">
                <div class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest px-2 py-1 bg-indigo-500/10 rounded-full">{{ product.category }}</div>
                <div class="text-xs text-slate-500 font-mono">ID: {{ product.id }}</div>
            </div>
            
            <h3 class="font-semibold text-lg text-slate-100 mb-2 truncate group-hover:text-white transition-colors">{{ product.name }}</h3>
            <p class="text-slate-400 text-sm mb-6 line-clamp-2 leading-relaxed">{{ product.description }}</p>
            
            <div class="flex items-center justify-between mt-auto pt-4 border-t border-white/5">
              <span class="text-2xl font-bold text-white bg-clip-text">
                <span class="text-indigo-400 text-lg mr-1">$</span>{{ product.price }}
              </span>
              <button class="bg-white/5 hover:bg-indigo-600 border border-white/10 hover:border-indigo-500 text-white px-4 py-2 rounded-xl text-sm font-medium transition-all group-hover:shadow-[0_0_15px_rgba(79,70,229,0.4)] active:scale-95">
                Deploy
              </button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const products = ref([])
const loading = ref(false)
const initialLoading = ref(true)
const searchQuery = ref('')

let searchTimeout = null
const handleSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(async () => {
    if (searchQuery.value.trim() === '') {
      loading.value = true
      const response = await fetch('/api/products')
      const data = await response.json()
      if (Array.isArray(data)) products.value = data
      loading.value = false
      return
    }
    
    loading.value = true
    try {
      const searchApiUrl = import.meta.env.VITE_SEARCH_API_URL || 'http://127.0.0.1:8080'
      const response = await fetch(`${searchApiUrl}/api/search?q=${encodeURIComponent(searchQuery.value)}`)
      const data = await response.json()
      if (Array.isArray(data)) products.value = data
    } catch (error) {
      console.error('Search failed', error)
    } finally {
      loading.value = false
    }
  }, 300)
}

onMounted(async () => {
  try {
    const response = await fetch('/api/products')
    const data = await response.json()
    if (Array.isArray(data)) {
      products.value = data
    } else {
      products.value = []
    }
  } catch (error) {
    console.error('Failed to fetch products', error)
  } finally {
    initialLoading.value = false
  }
})
</script>

<style>
/* Custom animations for the background orbs */
@keyframes blob {
  0% { transform: translate(0px, 0px) scale(1); }
  33% { transform: translate(30px, -50px) scale(1.1); }
  66% { transform: translate(-20px, 20px) scale(0.9); }
  100% { transform: translate(0px, 0px) scale(1); }
}
.animate-blob {
  animation: blob 7s infinite;
}
.animation-delay-2000 {
  animation-delay: 2s;
}
.animation-delay-4000 {
  animation-delay: 4s;
}
</style>
