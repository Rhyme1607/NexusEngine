<script setup>
defineProps({
  class: { type: String, default: "" },
});
</script>

<template>
  <div
    class="grid h-36 w-52 place-content-center rounded-lg bg-slate-800 text-6xl text-slate-50 border border-white/5"
    :class="$props.class"
  >
    <slot />
  </div>
</template>
