<section 
  x-data="{ activeTab: 'akad' }"
  class="py-16 px-6 bg-ivory text-center scroll-reveal relative"
>
  <div class="max-w-xs mx-auto space-y-8 relative z-10">
    
    <div>
      <p class="font-korean text-xs text-rose-dark tracking-[0.2em] uppercase mb-1">Rangkaian Acara</p>
      <h2 class="font-display font-bold text-3xl text-charcoal">Waktu &amp; Tempat</h2>
      <div class="korean-divider">
        <span class="text-rose-gold text-sm">💍</span>
      </div>
    </div>

    <!-- Event Toggle Tabs -->
    <div class="flex items-center justify-center p-1 rounded-full bg-champagne-light/60 border border-champagne/30 max-w-xs mx-auto">
      <button 
        @click="activeTab = 'akad'" 
        :class="activeTab === 'akad' ? 'bg-rose-gold text-white shadow-md' : 'text-charcoal/70'"
        class="flex-1 py-2 px-4 rounded-full text-xs font-semibold transition duration-300"
      >
        🕌 Akad Nikah
      </button>
      <button 
        @click="activeTab = 'resepsi'" 
        :class="activeTab === 'resepsi' ? 'bg-champagne text-white shadow-md' : 'text-charcoal/70'"
        class="flex-1 py-2 px-4 rounded-full text-xs font-semibold transition duration-300"
      >
        🎉 Resepsi
      </button>
    </div>

    <!-- Akad Nikah Card View -->
    <div 
      x-show="activeTab === 'akad'"
      x-transition:enter="transition ease-out duration-500 transform"
      x-transition:enter-start="opacity-0 scale-95"
      x-transition:enter-end="opacity-100 scale-100"
      class="p-7 rounded-3xl luxury-glass-panel border-shimmer shadow-xl relative overflow-hidden card-interactive"
    >
      <span class="inline-block px-4 py-1 rounded-full text-xs font-bold bg-rose-gold text-white mb-4 shadow-sm uppercase tracking-wider">
        AKAD NIKAH
      </span>
      <p class="font-display font-bold text-2xl text-charcoal">Sabtu, 05 September 2026</p>
      <p class="text-xs text-rose-dark font-semibold mt-1">Pukul: 10.00 WIB - Selesai</p>
      <div class="w-12 h-px bg-champagne/40 mx-auto my-4"></div>
      <p class="text-xs text-charcoal/80 leading-relaxed font-medium">
        📍 <strong>Lokasi:</strong><br>
        Jl. Kenongo 4 No 34 Perumnas Ngronggo<br>
        Kec. Kota Kediri, Jawa Timur
      </p>
    </div>

    <!-- Resepsi Card View -->
    <div 
      x-show="activeTab === 'resepsi'"
      x-transition:enter="transition ease-out duration-500 transform"
      x-transition:enter-start="opacity-0 scale-95"
      x-transition:enter-end="opacity-100 scale-100"
      class="p-7 rounded-3xl luxury-glass-panel border-shimmer shadow-xl relative overflow-hidden card-interactive"
      style="display: none;"
    >
      <span class="inline-block px-4 py-1 rounded-full text-xs font-bold bg-champagne text-white mb-4 shadow-sm uppercase tracking-wider">
        RESEPSI PERNIKAHAN
      </span>
      <p class="font-display font-bold text-2xl text-charcoal">Sabtu, 05 September 2026</p>
      <p class="text-xs text-rose-dark font-semibold mt-1">Pukul: 13.00 - 15.00 WIB</p>
      <div class="w-12 h-px bg-champagne/40 mx-auto my-4"></div>
      <p class="text-xs text-charcoal/80 leading-relaxed font-medium">
        📍 <strong>Lokasi:</strong><br>
        Jl. Kenongo 4 No 34 Perumnas Ngronggo<br>
        Kec. Kota Kediri, Jawa Timur
      </p>
    </div>

    <!-- Action Buttons -->
    <div class="space-y-3 pt-2">
      <a 
        href="https://maps.app.goo.gl/SCFgDat3ZCHtYwep9" 
        target="_blank" 
        rel="noopener noreferrer"
        class="btn-gold-shimmer liquid-gold-glow w-full py-3.5 px-6 rounded-full font-semibold text-xs flex items-center justify-center gap-2 shadow-lg transition transform hover:scale-[1.03]"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        <span>📍 Buka Petunjuk Lokasi (Google Maps)</span>
      </a>

      <a 
        href="data:text/calendar;charset=utf8,BEGIN:VCALENDAR%0AVERSION:2.0%0ABEGIN:VEVENT%0ASUMMARY:Pernikahan Nenden %26 Algyl%0ADESCRIPTION:Acara Pernikahan Nenden Alfaini Sholihah %26 Algyl Pamungkas%0ALOCATION:Jl.Kenongo 4 No 34 Perumnas Ngronggo Kediri%0ADTSTART:20260905T030000Z%0ADTEND:20260905T080000Z%0AEND:VEVENT%0AEND:VCALENDAR" 
        download="Pernikahan-Nenden-Algyl.ics"
        class="w-full py-3.5 px-6 rounded-full font-semibold text-xs flex items-center justify-center gap-2 bg-white text-rose-dark border border-rose-gold/30 shadow-md transition transform hover:scale-[1.03]"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <span>📅 Simpan ke Kalender (.ics)</span>
      </a>
    </div>

  </div>
</section>
