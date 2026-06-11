<template>
  <div class="min-h-screen bg-slate-950 text-slate-50 font-sans relative overflow-x-hidden selection:bg-indigo-500/30">
    <!-- Animated Background Orbs (Dark Mode Tech Vibe) -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
      <div class="absolute -top-[10%] -left-[10%] w-[40vw] h-[40vw] rounded-full bg-blue-900/20 blur-[120px] animate-blob"></div>
      <div class="absolute top-[30%] -right-[10%] w-[35vw] h-[35vw] rounded-full bg-indigo-900/20 blur-[120px] animate-blob animation-delay-2000"></div>
      <div class="absolute -bottom-[10%] left-[20%] w-[45vw] h-[45vw] rounded-full bg-purple-900/20 blur-[120px] animate-blob animation-delay-4000"></div>
    </div>

    <!-- Top Navigation (E-commerce Style) -->
    <nav class="sticky top-0 z-50 w-full backdrop-blur-2xl bg-slate-950/80 border-b border-white/5 shadow-2xl">
      <!-- Main Nav Row -->
      <div class="max-w-7xl mx-auto px-4 h-20 flex items-center justify-between gap-8">
        
        <!-- Brand -->
        <router-link to="/" class="flex items-center gap-3 shrink-0 cursor-pointer group">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-blue-500 flex items-center justify-center shadow-[0_0_15px_rgba(99,102,241,0.5)] group-hover:scale-105 transition-transform">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
          </div>
          <div class="text-2xl font-bold tracking-tight">
            Nexus<span class="text-indigo-400 font-light">Engine</span>
          </div>
        </router-link>

        <!-- Giant Search Bar (Middle) -->
        <div class="flex-1 max-w-2xl relative group hidden md:block">
          <div class="absolute -inset-0.5 bg-gradient-to-r from-indigo-500 via-blue-500 to-purple-500 rounded-xl blur opacity-30 group-hover:opacity-60 transition duration-500"></div>
          <div class="relative flex items-center bg-slate-900 border border-white/10 rounded-xl px-4 py-2.5">
            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input 
              type="text" 
              placeholder="Search components, systems, software..." 
              class="w-full bg-transparent border-none text-white px-3 outline-none placeholder:text-slate-500 focus:ring-0"
            />
          </div>
        </div>

        <!-- User Actions (Right) -->
        <div class="flex items-center gap-6 shrink-0">
          <button class="text-slate-300 hover:text-white transition-colors flex flex-col items-center gap-1 group">
            <svg class="w-6 h-6 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            <span class="text-[10px] font-medium uppercase tracking-wider">Account</span>
          </button>
          
          <button class="relative text-slate-300 hover:text-white transition-colors flex flex-col items-center gap-1 group">
            <div class="relative group-hover:-translate-y-0.5 transition-transform">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
              <span class="absolute -top-1.5 -right-2 bg-indigo-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">2</span>
            </div>
            <span class="text-[10px] font-medium uppercase tracking-wider">Cart</span>
          </button>
        </div>
      </div>
      
      <!-- Sub Nav (Categories) -->
      <div class="max-w-7xl mx-auto px-4 h-12 flex items-center gap-8 text-sm font-medium text-slate-400 overflow-x-auto no-scrollbar">
        <a href="#" class="hover:text-white border-b-2 border-transparent hover:border-indigo-400 h-full flex items-center transition-colors whitespace-nowrap">🔥 Daily Deals</a>
        <a href="#" class="hover:text-white border-b-2 border-transparent hover:border-indigo-400 h-full flex items-center transition-colors whitespace-nowrap">Components</a>
        <a href="#" class="hover:text-white border-b-2 border-transparent hover:border-indigo-400 h-full flex items-center transition-colors whitespace-nowrap">Prebuilt Systems</a>
        <a href="#" class="hover:text-white border-b-2 border-transparent hover:border-indigo-400 h-full flex items-center transition-colors whitespace-nowrap">Laptops</a>
        <a href="#" class="hover:text-white border-b-2 border-transparent hover:border-indigo-400 h-full flex items-center transition-colors whitespace-nowrap">Peripherals</a>
        <a href="#" class="hover:text-white border-b-2 border-transparent hover:border-indigo-400 h-full flex items-center transition-colors whitespace-nowrap">Software</a>
      </div>
    </nav>

    <!-- Page Content (Router View) -->
    <router-view v-slot="{ Component }">
      <transition name="fade" mode="out-in">
        <component :is="Component" />
      </transition>
    </router-view>

  </div>
</template>

<script setup>
// Search logic is moved to specific components or can be managed in a global store later.
// The Navbar is now persistent across the SPA.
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
  animation: blob 10s infinite;
}
.animation-delay-2000 {
  animation-delay: 3s;
}
.animation-delay-4000 {
  animation-delay: 6s;
}
/* Hide scrollbar for category nav */
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
/* Page Transition */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(10px);
}
</style>
