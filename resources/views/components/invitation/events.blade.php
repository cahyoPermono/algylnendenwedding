<section id="events" class="py-16 px-6 bg-ivory scroll-reveal relative">
  <div class="max-w-xs mx-auto text-center relative z-10">
    <p class="font-korean text-xs text-rose-dark tracking-[0.25em] uppercase mb-1 font-bold">WEDDING EVENTS</p>
    <h2 class="font-display font-bold text-3xl text-charcoal mb-2">Waktu &amp; Lokasi Acara</h2>
    <div class="korean-divider">
      <span class="text-rose-gold text-sm">💒</span>
    </div>

    <!-- Event Detail Cards -->
    <div class="space-y-6 my-8">
      
      <!-- Akad Nikah Card -->
      <div class="p-6 rounded-3xl luxe-paper-card text-left space-y-3 relative overflow-hidden shadow-lg border border-champagne/40">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-rose-gold/20 text-rose-dark uppercase tracking-wider">
            AKAD NIKAH
          </span>
          <span class="text-xs text-charcoal/60 font-semibold">08:00 WIB – Selesai</span>
        </div>
        
        <h3 class="font-display font-bold text-2xl text-charcoal">Akad Nikah</h3>
        
        <p class="text-xs text-charcoal/80 leading-relaxed font-medium">
          📅 <strong>Sabtu, 05 September 2026</strong><br>
          📍 Jl. Kenongo 4 No 34 Perumnas Ngronggo, Kec. Kota Kediri, Jawa Timur
        </p>
      </div>

      <!-- Resepsi Pernikahan Card -->
      <div class="p-6 rounded-3xl luxe-paper-card text-left space-y-3 relative overflow-hidden shadow-lg border border-champagne/40">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-rose-dark text-white uppercase tracking-wider">
            RESEPSI PERNIKAHAN
          </span>
          <span class="text-xs text-charcoal/60 font-semibold">11:00 WIB – Selesai</span>
        </div>
        
        <h3 class="font-display font-bold text-2xl text-charcoal">Resepsi Pernikahan</h3>
        
        <p class="text-xs text-charcoal/80 leading-relaxed font-medium">
          📅 <strong>Sabtu, 05 September 2026</strong><br>
          📍 Jl. Kenongo 4 No 34 Perumnas Ngronggo, Kec. Kota Kediri, Jawa Timur
        </p>
      </div>

    </div>

    <!-- Interactive Calendar & Navigation Buttons -->
    <div class="space-y-3 pt-2">
      
      <!-- Google Calendar Link -->
      @php
        $gCalTitle = urlencode('Pernikahan Nenden & Algyl');
        $gCalDetails = urlencode('Pernikahan Nenden Alfaini Sholihah & Algyl Pamungkas');
        $gCalLocation = urlencode('Jl. Kenongo 4 No 34 Perumnas Ngronggo, Kec. Kota Kediri, Jawa Timur');
        $gCalDates = '20260905T010000Z/20260905T090000Z'; // 08:00 WIB to 16:00 WIB UTC
        $gCalUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$gCalTitle}&dates={$gCalDates}&details={$gCalDetails}&location={$gCalLocation}";
      @endphp

      <a 
        href="{{ $gCalUrl }}" 
        target="_blank" 
        class="w-full py-4 px-6 rounded-full btn-gold-shimmer text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 shadow-xl hover:scale-105 transition duration-300"
      >
        <span>🗓️ Simpan ke Google Calendar</span>
      </a>

      <!-- Google Maps Link -->
      <a 
        href="https://maps.google.com/?q=-7.8481,112.0178" 
        target="_blank" 
        class="w-full py-3.5 px-6 rounded-full bg-white hover:bg-ivory text-rose-dark text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 border-2 border-rose-gold shadow-md transition"
      >
        <span>📍 Buka Google Maps Lokasi</span>
      </a>

    </div>

  </div>
</section>
