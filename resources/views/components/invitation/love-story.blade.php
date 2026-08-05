<section 
  x-data="{ activeStep: 1 }"
  class="py-16 px-6 bg-blush-soft/50 scroll-reveal relative overflow-hidden"
>
  <div class="max-w-xs mx-auto text-center relative z-10">
    <p class="font-korean text-xs text-rose-dark tracking-[0.25em] uppercase mb-1">Our Journey</p>
    <h2 class="font-display font-bold text-3xl text-charcoal mb-2">Love Story</h2>
    <p class="text-xs text-charcoal/60 italic mb-8">Tekan setiap momen di bawah untuk membaca kisah lengkap kami 🌸</p>

    <!-- Interactive Step Selector Tabs -->
    <div class="flex items-center justify-center gap-2 mb-8">
      <button 
        @click="activeStep = 1" 
        :class="activeStep === 1 ? 'bg-rose-gold text-white shadow-md scale-105' : 'bg-white text-charcoal/70 border border-champagne/40'"
        class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition duration-300"
      >
        1. Awal Bertemu
      </button>
      <button 
        @click="activeStep = 2" 
        :class="activeStep === 2 ? 'bg-rose-gold text-white shadow-md scale-105' : 'bg-white text-charcoal/70 border border-champagne/40'"
        class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition duration-300"
      >
        2. Lamaran
      </button>
      <button 
        @click="activeStep = 3" 
        :class="activeStep === 3 ? 'bg-rose-gold text-white shadow-md scale-105' : 'bg-white text-charcoal/70 border border-champagne/40'"
        class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition duration-300"
      >
        3. Menikah
      </button>
    </div>

    <!-- Step 1 Content Card -->
    <div 
      x-show="activeStep === 1" 
      x-transition:enter="transition ease-out duration-500 transform"
      x-transition:enter-start="opacity-0 translate-y-4 scale-95"
      x-transition:enter-end="opacity-100 translate-y-0 scale-100"
      class="p-6 rounded-3xl luxury-glass-panel border-shimmer text-left shadow-xl"
    >
      <div class="flex items-center justify-between mb-3">
        <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-champagne-light text-charcoal border border-champagne/30 uppercase">
          Juni 2025 – Sept 2025
        </span>
        <span class="text-rose-gold text-lg">🌱</span>
      </div>
      <h3 class="font-display font-bold text-xl text-charcoal mb-2">Awal Bertemu &amp; Perkenalan</h3>
      <p class="text-xs text-charcoal/80 leading-relaxed italic">
        &ldquo;Kita berkenalan melalui perantara teman dekat pada bulan Juni 2025 dan bertemu pertama kali pada 6 September 2025 di rumah. Kami langsung berkenalan dengan kedua orang tua masing-masing. Prosesnya cepat dan sat-set karena jarak Bandung-Jombang yang jauh.&rdquo;
      </p>
    </div>

    <!-- Step 2 Content Card -->
    <div 
      x-show="activeStep === 2" 
      x-transition:enter="transition ease-out duration-500 transform"
      x-transition:enter-start="opacity-0 translate-y-4 scale-95"
      x-transition:enter-end="opacity-100 translate-y-0 scale-100"
      class="p-6 rounded-3xl luxury-glass-panel border-shimmer text-left shadow-xl"
      style="display: none;"
    >
      <div class="flex items-center justify-between mb-3">
        <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-blush text-rose-dark border border-rose-gold/30 uppercase">
          25 Maret 2026
        </span>
        <span class="text-rose-gold text-lg">💍</span>
      </div>
      <h3 class="font-display font-bold text-xl text-charcoal mb-2">Hari Momen Lamaran</h3>
      <p class="text-xs text-charcoal/80 leading-relaxed italic">
        &ldquo;Proses lamaran berjalan lancar dengan penuh kehangatan keluarga, sekaligus menentukan tanggal pernikahan impian kami berdua.&rdquo;
      </p>
    </div>

    <!-- Step 3 Content Card -->
    <div 
      x-show="activeStep === 3" 
      x-transition:enter="transition ease-out duration-500 transform"
      x-transition:enter-start="opacity-0 translate-y-4 scale-95"
      x-transition:enter-end="opacity-100 translate-y-0 scale-100"
      class="p-6 rounded-3xl luxury-glass-panel border-shimmer text-left shadow-xl"
      style="display: none;"
    >
      <div class="flex items-center justify-between mb-3">
        <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-gold-accent text-white uppercase">
          05 September 2026
        </span>
        <span class="text-rose-gold text-lg">👰🤵</span>
      </div>
      <h3 class="font-display font-bold text-xl text-charcoal mb-2">Menuju Pernikahan Suci</h3>
      <p class="text-xs text-charcoal/80 leading-relaxed italic">
        &ldquo;Tanggal 5 September 2026 dipilih karena tepat 1 tahun dari hari pertama kita bertemu. Doa sepertiga malam yang terjawab—jodoh datang di saat yang tepat.&rdquo;
      </p>
    </div>

  </div>
</section>
