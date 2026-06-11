<script setup>
import { createNoise3D } from "simplex-noise";
import { onBeforeUnmount, onMounted, ref, useTemplateRef } from "vue";

const props = defineProps({
  class: { type: String, default: "" },
  containerClass: { type: String, default: "" },
  colors: {
    type: Array,
    default: () => ["#38bdf8", "#818cf8", "#c084fc", "#e879f9", "#22d3ee"],
  },
  waveWidth: { type: Number, default: 50 },
  backgroundFill: { type: String, default: "black" },
  blur: { type: Number, default: 10 },
  speed: { type: String, default: "fast" },
  waveOpacity: { type: Number, default: 0.5 },
});

const noise = createNoise3D();

let w;
let h;
let nt = 0;
let ctx = null;
let animationId;

const canvasRef = useTemplateRef("canvasRef");

function getSpeed() {
  return props.speed === "slow" ? 0.001 : 0.002;
}

function init() {
  const canvas = canvasRef.value;
  if (canvas) {
    ctx = canvas.getContext("2d");
    if (ctx) {
      const parent = canvasRef.value.parentElement;
      if (parent) {
        w = ctx.canvas.width = parent.clientWidth;
        h = ctx.canvas.height = parent.clientHeight;
      }

      ctx.filter = `blur(${props.blur}px)`;
      window.onresize = () => {
        if (parent) {
          w = ctx.canvas.width = parent.clientWidth;
          h = ctx.canvas.height = parent.clientHeight;
        }
        ctx.filter = `blur(${props.blur}px)`;
      };
      render();
    }
  }
}

function drawWave(n) {
  nt += getSpeed();
  for (let i = 0; i < n; i++) {
    ctx.beginPath();
    ctx.lineWidth = props.waveWidth;
    ctx.strokeStyle = props.colors[i % props.colors.length];
    for (let x = 0; x < w; x += 5) {
      const y = noise(x / 800, 0.3 * i, nt) * 100;
      ctx.lineTo(x, y + h * 0.5); // Adjust for height, at 50% of the container
    }
    ctx.stroke();
    ctx.closePath();
  }
}

function render() {
  if (ctx) {
    ctx.fillStyle = props.backgroundFill;
    ctx.globalAlpha = props.waveOpacity;
    ctx.fillRect(0, 0, w, h);
    drawWave(5);
    animationId = requestAnimationFrame(render);
  }
}

onBeforeUnmount(() => {
  cancelAnimationFrame(animationId);
});

const isSafari = ref(false);
onMounted(() => {
  isSafari.value =
    typeof window !== "undefined" &&
    navigator.userAgent.includes("Safari") &&
    !navigator.userAgent.includes("Chrome");

  init();
});
</script>

<template>
  <div :class="[`relative flex h-[60vh] w-full flex-col items-center justify-center overflow-hidden`, props.containerClass]">
    <canvas
      id="canvas"
      ref="canvasRef"
      class="absolute inset-0 z-0 opacity-40"
      :style="{ filter: isSafari ? `blur(${props.blur}px)` : undefined }"
    />
    <div :class="[`relative z-10 w-full flex flex-col items-center justify-center pointer-events-none`, props.class]">
      <slot />
    </div>
    <!-- Gradient overlay to blend seamlessly with the dark theme -->
    <div class="absolute inset-0 z-0 bg-gradient-to-b from-transparent via-slate-950/20 to-slate-950 pointer-events-none"></div>
  </div>
</template>
