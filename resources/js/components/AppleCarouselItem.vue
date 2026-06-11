<template>
  <div class="snap-center shrink-0 w-[280px] sm:w-[350px] md:w-[400px]">
    <slot></slot>
  </div>
</template>

<script setup>
defineProps({
  index: {
    type: Number,
    required: true
  }
})
</script>
