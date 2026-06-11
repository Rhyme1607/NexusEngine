<template>
  <div class="relative w-full max-w-7xl mx-auto px-4 py-12">
    <div class="flex justify-between items-center mb-8">
      <h2 class="text-3xl md:text-5xl font-bold text-white tracking-tight">Explore the <span class="text-indigo-400">Future.</span></h2>
      <div class="flex gap-2">
        <button @click="scrollLeft" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-slate-700 transition disabled:opacity-50" :disabled="!canScrollLeft">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </button>
        <button @click="scrollRight" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-slate-700 transition disabled:opacity-50" :disabled="!canScrollRight">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </button>
      </div>
    </div>
    
    <div 
      ref="carouselRef" 
      class="flex overflow-x-auto snap-x snap-mandatory gap-6 no-scrollbar pb-8 pt-4 scroll-smooth"
      @scroll="checkScroll"
    >
      <slot></slot>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const carouselRef = ref(null)
const canScrollLeft = ref(false)
const canScrollRight = ref(true)

const checkScroll = () => {
  if (!carouselRef.value) return
  const { scrollLeft, scrollWidth, clientWidth } = carouselRef.value
  canScrollLeft.value = scrollLeft > 0
  canScrollRight.value = Math.ceil(scrollLeft + clientWidth) < scrollWidth
}

const scrollLeft = () => {
  if (carouselRef.value) {
    carouselRef.value.scrollBy({ left: -400, behavior: 'smooth' })
  }
}

const scrollRight = () => {
  if (carouselRef.value) {
    carouselRef.value.scrollBy({ left: 400, behavior: 'smooth' })
  }
}

onMounted(() => {
  checkScroll()
})
</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
