<script setup>
const props = defineProps({
  images: {
    type: Array,
    required: true
  },
  class: {
    type: String,
    default: ""
  }
});
</script>

<template>
  <div class="flex h-96 w-full gap-2" :class="props.class">
    <div
      v-for="(image, index) in images"
      :key="index"
      class="relative flex h-full flex-1 cursor-pointer overflow-hidden rounded-xl transition-all duration-500 ease-in-out hover:flex-[3]"
    >
      <img
        class="relative h-full w-full object-cover"
        :src="image"
        :alt="`Gallery image ${index + 1}`"
      />
    </div>
  </div>
</template>
