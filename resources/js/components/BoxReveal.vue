<template>
  <div class="relative inline-block overflow-hidden" ref="containerRef">
    <!-- The actual content to reveal -->
    <div 
      class="transition-all ease-[cubic-bezier(0.5,0,0,1)]"
      :style="{ 
        transitionDuration: `${duration}s`, 
        transitionDelay: `${duration * 0.25}s`,
        transform: isVisible ? 'translateY(0)' : 'translateY(100%)',
        opacity: isVisible ? 1 : 0
      }"
    >
      <slot />
    </div>
    
    <!-- The sliding box overlay -->
    <div 
      class="absolute inset-0 z-10 transition-transform ease-[cubic-bezier(0.5,0,0,1)]"
      :style="{ 
        backgroundColor: color, 
        transitionDuration: `${duration}s`,
        transform: isVisible ? 'translateX(100%)' : 'translateX(-100%)'
      }"
    ></div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const props = defineProps({
  color: {
    type: String,
    default: '#4f46e5' // Indigo 500
  },
  duration: {
    type: Number,
    default: 0.8
  }
})

const containerRef = ref(null)
const isVisible = ref(false)

let observer

onMounted(() => {
  observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        isVisible.value = true
        // Optional: unobserve after revealing if you only want it to animate once
        // observer.unobserve(entry.target)
      }
    })
  }, { threshold: 0.1 })
  
  if (containerRef.value) {
    observer.observe(containerRef.value)
  }
})

onUnmounted(() => {
  if (observer) observer.disconnect()
})
</script>
