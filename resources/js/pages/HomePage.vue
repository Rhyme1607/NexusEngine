<template>
  <div class="relative w-full">
    <!-- Hero Section with Inspira UI Apple Carousel -->
    <div class="relative z-10 w-full pt-8 pb-12">
      <AppleCardCarousel>
        <AppleCarouselItem
          v-for="(card, index) in carouselData"
          :key="index"
          :index="index"
        >
          <AppleCard :card="card" :index="index" :layout="true" />
        </AppleCarouselItem>
      </AppleCardCarousel>
    </div>

    <!-- Main Product Grid -->
    <main class="relative z-10 max-w-7xl mx-auto px-4 pb-32">
      <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold tracking-tight flex items-center gap-3">
          <span class="w-2 h-8 bg-indigo-500 rounded-full"></span>
          Explore Hardware
        </h2>
        
        <div class="flex items-center gap-2 text-sm">
          <span class="text-slate-400">Sort By:</span>
          <select class="bg-slate-900 border border-white/10 text-white rounded-lg px-3 py-1.5 outline-none focus:border-indigo-500">
            <option>Featured</option>
            <option>Price: Low to High</option>
            <option>Price: High to Low</option>
          </select>
        </div>
      </div>

      <div v-if="initialLoading" class="flex justify-center py-20">
          <div class="flex items-center gap-3 text-indigo-400 text-lg font-medium">
              <svg class="animate-spin h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
              Fetching inventory...
          </div>
      </div>
      
      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div v-for="(product, index) in products.slice(0, 8)" :key="product.id" 
             @click="goToProduct(product.id)"
             class="group relative bg-slate-900/80 backdrop-blur-xl border border-white/5 rounded-2xl overflow-hidden hover:border-indigo-500/50 hover:shadow-[0_8px_30px_rgb(0,0,0,0.5)] hover:-translate-y-1.5 transition-all duration-300 flex flex-col cursor-pointer">
          
          <!-- Product Image Container -->
          <div class="aspect-square bg-slate-950 p-6 relative flex items-center justify-center overflow-hidden border-b border-white/5">
            <img :src="product.image_url" :alt="product.name" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500 mix-blend-screen" />
            
            <!-- Quick View Overlay -->
            <div class="absolute inset-0 bg-slate-950/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-sm">
              <button class="bg-white/10 hover:bg-indigo-500 border border-white/20 hover:border-indigo-500 text-white px-6 py-2 rounded-full font-medium transition-all transform scale-90 group-hover:scale-100 duration-300 shadow-xl">
                View Details
              </button>
            </div>
          </div>

          <!-- Product Details -->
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
            
            <!-- Price and Cart Button -->
            <div class="mt-auto pt-4 flex items-center justify-between">
              <div class="flex flex-col">
                <span class="text-xs text-slate-500 line-through" v-if="index % 3 === 0">${{ (parseFloat(product.price) * 1.2).toFixed(2) }}</span>
                <span class="text-2xl font-bold text-white tracking-tight">
                  <span class="text-indigo-400 text-base mr-0.5">$</span>{{ parseFloat(product.price).toLocaleString(undefined, {minimumFractionDigits: 2}) }}
                </span>
              </div>
              
              <button @click.stop="addToCart(product)" class="bg-indigo-600/10 hover:bg-indigo-500 text-indigo-400 hover:text-white border border-indigo-500/30 w-10 h-10 rounded-xl flex items-center justify-center transition-all shadow-[0_0_15px_rgba(79,70,229,0.1)] hover:shadow-[0_0_20px_rgba(79,70,229,0.4)] active:scale-95 group/btn">
                <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
              </button>
            </div>
          </div>
        </div>
      </div>
      
      <div class="mt-16 flex justify-center">
        <router-link to="/products" class="inline-flex items-center gap-3 px-8 py-4 rounded-full bg-slate-900 border border-indigo-500/50 hover:bg-indigo-600/10 hover:border-indigo-500 text-white font-medium transition-all group">
          Explore All Products
          <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
        </router-link>
      </div>
    </main>

    <!-- Box Reveal Feature Section -->
    <section class="max-w-7xl mx-auto px-4 py-20 flex flex-col md:flex-row items-center gap-12 border-t border-white/5">
      <div class="size-full max-w-lg items-center justify-center overflow-hidden p-8 flex-1">
        <BoxReveal color="#6366f1">
          <p class="text-[3.5rem] font-semibold text-white tracking-tight">Nexus<span class="font-light">Engine</span><span class="text-indigo-500">.</span></p>
        </BoxReveal>

        <BoxReveal color="#6366f1" :duration="0.8">
          <h2 class="mt-2 text-[1.5rem] text-slate-300">
            Premium Hardware for
            <span class="text-indigo-400 font-bold">Professionals.</span>
          </h2>
        </BoxReveal>

        <BoxReveal color="#6366f1" :duration="1">
          <div class="mt-6 text-slate-400 text-lg leading-relaxed">
            <p>
              -&gt; Bleeding-edge components built with
              <span class="font-semibold text-indigo-400"> Power</span>,
              <span class="font-semibold text-indigo-400"> Precision</span>, and
              <span class="font-semibold text-indigo-400"> Performance</span>
              in mind. <br /><br />
              -&gt; Delivered overnight to your front door. <br />
            </p>
          </div>
        </BoxReveal>
      </div>
      <div class="flex-1 flex justify-center perspective-[1000px]">
         <div class="w-64 h-64 bg-gradient-to-br from-indigo-500/20 to-blue-500/20 rounded-3xl border border-indigo-500/30 backdrop-blur-xl animate-blob shadow-[0_0_50px_rgba(99,102,241,0.2)]"></div>
      </div>
    </section>

    <!-- Container Scroll Section -->
    <section class="pb-32">
      <div class="flex flex-col overflow-hidden">
        <ContainerScroll>
          <template #title>
            <h1 class="text-4xl font-semibold text-slate-300">
              Unleash the ultimate <br />
              <span class="mt-1 text-5xl leading-none font-black text-white md:text-[6rem] tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">
                Gaming Experience
              </span>
            </h1>
          </template>
          <template #card>
            <img
              src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=2000&auto=format&fit=crop"
              class="mx-auto h-full w-full object-cover object-center"
              alt="Gaming Setup"
            />
          </template>
        </ContainerScroll>
      </div>
    </section>

    <!-- Wavy Background Hero Section -->
    <WavyBackground class="mx-auto pb-40 border-t border-white/5">
      <p class="inter-var text-center text-3xl font-black tracking-tight text-white md:text-5xl lg:text-7xl drop-shadow-2xl">
        The Future is <span class="text-indigo-400">Fluid.</span>
      </p>
      <p class="inter-var mt-6 text-center text-lg font-normal text-slate-300 md:text-xl max-w-2xl mx-auto drop-shadow-lg">
        Immerse yourself in the next generation of computational power. Engineered for creators, gamers, and professionals who demand the absolute best.
      </p>
    </WavyBackground>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import AppleCardCarousel from '../components/AppleCardCarousel.vue'
import AppleCarouselItem from '../components/AppleCarouselItem.vue'
import AppleCard from '../components/AppleCard.vue'
import BoxReveal from '../components/BoxReveal.vue'
import ContainerScroll from '../components/ContainerScroll.vue'
import WavyBackground from '../components/WavyBackground.vue'

const router = useRouter()
const products = ref([])
const initialLoading = ref(true)

const carouselData = [
  {
    category: "Graphics Cards",
    title: "Unleash ultimate power with RTX 4090.",
    src: "https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=2000&auto=format&fit=crop",
  },
  {
    category: "Processors",
    title: "Next-gen computing with Intel Core i9.",
    src: "https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?q=80&w=2000&auto=format&fit=crop",
  },
  {
    category: "Laptops",
    title: "Gaming on the go just got better.",
    src: "https://images.unsplash.com/photo-1531554694128-c4c6665f59c2?q=80&w=2000&auto=format&fit=crop",
  },
  {
    category: "Keyboards",
    title: "Type faster. Work smarter.",
    src: "https://images.unsplash.com/photo-1595225476474-87563907a212?q=80&w=2000&auto=format&fit=crop",
  },
  {
    category: "Displays",
    title: "Experience colors like never before.",
    src: "https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?q=80&w=2000&auto=format&fit=crop",
  }
];

const goToProduct = (id) => {
  router.push(`/product/${id}`)
}

const addToCart = (product) => {
  console.log('Added to cart:', product.name)
  // TODO: Implement cart store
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
