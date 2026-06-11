<template>
  <div 
    class="relative h-[120vh] w-full flex items-start justify-center perspective-[2000px] mt-10" 
    ref="scrollContainerRef"
  >
    <div class="sticky top-24 flex flex-col items-center w-full">
      <!-- Title Area -->
      <div 
        class="text-center transition-all duration-700 ease-out z-10"
        :style="{ transform: `translateY(${titleTranslateY}px)`, opacity: titleOpacity }"
      >
        <slot name="title" />
      </div>
      
      <!-- Card Area -->
      <div 
        class="mt-12 w-full max-w-5xl mx-auto shadow-2xl transition-all duration-100 ease-out origin-top border-4 border-slate-800 rounded-3xl overflow-hidden bg-slate-900"
        :style="{ 
          transform: `rotateX(${cardRotateX}deg) scale(${cardScale})`,
          boxShadow: `0 ${cardShadow}px 50px rgba(79, 70, 229, 0.3)`
        }"
      >
        <div class="w-full bg-slate-800 h-8 flex items-center px-4 gap-2 border-b border-slate-700">
          <div class="w-3 h-3 rounded-full bg-red-500"></div>
          <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
          <div class="w-3 h-3 rounded-full bg-green-500"></div>
        </div>
        <slot name="card" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const scrollContainerRef = ref(null)
const cardRotateX = ref(20)
const cardScale = ref(0.9)
const cardShadow = ref(20)
const titleTranslateY = ref(0)
const titleOpacity = ref(1)

const handleScroll = () => {
  if (!scrollContainerRef.value) return
  
  const rect = scrollContainerRef.value.getBoundingClientRect()
  const windowHeight = window.innerHeight
  
  // Calculate how far we've scrolled into the component
  // 0 means it just hit the top of the viewport
  // 1 means it has scrolled out of view completely
  let scrollProgress = -rect.top / (rect.height - windowHeight)
  
  // Clamp progress between 0 and 1
  scrollProgress = Math.max(0, Math.min(1, scrollProgress))
  
  // Animate from rotateX(20) to rotateX(0)
  cardRotateX.value = 20 - (scrollProgress * 20)
  
  // Animate scale from 0.9 to 1.0
  cardScale.value = 0.9 + (scrollProgress * 0.1)
  
  // Animate shadow
  cardShadow.value = 20 + (scrollProgress * 30)
  
  // Fade out title slightly as it scrolls
  titleTranslateY.value = -(scrollProgress * 50)
  titleOpacity.value = 1 - (scrollProgress * 0.5)
}

onMounted(() => {
  window.addEventListener('scroll', handleScroll, { passive: true })
  handleScroll() // Initial calculation
})

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
})
</script>
