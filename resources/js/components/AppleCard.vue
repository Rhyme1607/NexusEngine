<template>
  <div class="relative w-full aspect-[4/5] rounded-[2.5rem] overflow-hidden group cursor-pointer border border-white/10 bg-slate-900 flex flex-col justify-end p-8 hover:shadow-[0_0_40px_rgba(79,70,229,0.3)] transition-all duration-500 hover:-translate-y-2">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
      <img :src="card.src" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110 opacity-60 mix-blend-overlay" />
      <div class="absolute inset-0 bg-gradient-to-b from-transparent via-slate-950/50 to-slate-950/90"></div>
    </div>
    
    <!-- Content -->
    <div class="relative z-10">
      <p class="text-indigo-400 font-semibold text-sm tracking-widest uppercase mb-2">
        {{ card.category }}
      </p>
      <h3 class="text-2xl md:text-3xl font-bold text-white leading-tight">
        {{ card.title }}
      </h3>
    </div>
  </div>
</template>

<script setup>
defineProps({
  card: {
    type: Object,
    required: true
  },
  index: {
    type: Number,
    required: true
  },
  layout: {
    type: Boolean,
    default: false
  }
})
</script>
