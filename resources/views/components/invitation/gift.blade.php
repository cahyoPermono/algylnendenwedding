<section 
  x-data="{ copiedBank: false, copiedAddress: false }" 
  class="py-16 px-6 bg-blush-soft/60 text-center scroll-reveal relative overflow-hidden"
>
  <div class="max-w-xs mx-auto space-y-6 relative z-10">
    <div>
      <p class="font-korean text-xs text-rose-dark tracking-[0.25em] uppercase mb-1 font-bold">WEDDING GIFT</p>
      <h2 class="font-display font-bold text-3xl text-charcoal">Tanda Kasih &amp; Amplop Digital</h2>
      <div class="korean-divider">
        <span class="text-rose-gold text-sm">🎁</span>
      </div>
      <p class="text-xs text-charcoal/70 leading-relaxed mt-2 font-medium">
        Kehadiran Anda merupakan sebuah doa serta rasa syukur bagi kami, namun jika memberi adalah bentuk doa &amp; cinta kasih bagi Anda, Anda dapat memberi kado secara cashless:
      </p>
    </div>

    <!-- BRI Bank Card (High Contrast Gold Foil Single Line Edition) -->
    <div class="p-6 rounded-3xl bg-white border border-champagne/50 shadow-xl text-left relative overflow-hidden card-interactive">
      <div class="flex items-center justify-between mb-4">
        <img src="{{ asset('images/bri-rekening.png') }}" alt="Bank BRI" class="h-7 object-contain">
        <span class="text-[10px] font-bold tracking-widest px-3 py-1 rounded-full bg-[#8E4450] text-white uppercase shadow-sm">
          TRANSFER BANK
        </span>
      </div>

      <p class="text-[10px] text-charcoal/60 uppercase tracking-widest font-bold mb-1.5">Nomor Rekening BRI:</p>
      
      <!-- Single Line Symmetric Dark Box with Gold Foil Number -->
      <div class="py-3.5 px-2 rounded-2xl bg-[#1C1E2A] border-2 border-champagne/70 text-center my-3 shadow-xl relative overflow-hidden flex items-center justify-center">
        <!-- Subtle Glow Filter -->
        <div class="absolute inset-0 bg-gradient-to-r from-rose-gold/10 via-gold-accent/20 to-rose-gold/10 pointer-events-none"></div>

        <p class="font-display font-bold text-lg sm:text-xl tracking-wider text-gold-foil drop-shadow-md whitespace-nowrap">
          1077 – 0100 – 2419 – 532
        </p>
      </div>

      <p class="text-xs text-rose-dark font-bold mt-2 text-center flex items-center justify-center gap-1">
        <span>a.n.</span> <strong class="text-charcoal font-extrabold text-sm">Nenden Alfaini Sholihah</strong>
      </p>

      <button 
        @click="navigator.clipboard.writeText('107701002419532'); copiedBank = true; setTimeout(() => copiedBank = false, 3000)"
        class="mt-5 w-full py-3.5 px-4 rounded-full bg-[#8E4450] hover:bg-[#6A323C] text-white text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 shadow-lg transition transform active:scale-95 border border-[#8E4450] cursor-pointer"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-champagne-light" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
        </svg>
        <span x-text="copiedBank ? '✓ Berhasil Disalin!' : 'Salin No. Rekening BRI'"></span>
      </button>
    </div>

    <!-- Physical Gift Address Card -->
    <div class="p-5 rounded-3xl bg-white border border-champagne/40 text-left shadow-md">
      <p class="text-xs font-bold text-charcoal flex items-center gap-1.5 mb-1.5">
        📦 <strong>Kirim Kado Fisik / Hadiah:</strong>
      </p>
      <p class="text-xs text-charcoal/80 leading-relaxed font-medium">
        Penerima: <strong class="text-charcoal font-bold">Nenden Alfaini Sholihah</strong><br>
        Jl. Kenongo 4 No 34 Perumnas Ngronggo, Kec. Kota Kediri, Jawa Timur 64127
      </p>
      <button 
        @click="navigator.clipboard.writeText('Nenden Alfaini Sholihah, Jl. Kenongo 4 No 34 Perumnas Ngronggo, Kec Kota Kediri Jawa Timur 64127'); copiedAddress = true; setTimeout(() => copiedAddress = false, 3000)"
        class="mt-3 text-xs text-rose-dark font-bold underline flex items-center gap-1 hover:text-champagne transition"
      >
        <span x-text="copiedAddress ? '✓ Alamat Berhasil Disalin!' : '📋 Salin Alamat Pengiriman'"></span>
      </button>
    </div>

    <!-- Floating Luxury Toast Notification -->
    <div 
      x-show="copiedBank || copiedAddress" 
      x-transition 
      class="fixed bottom-24 left-1/2 -translate-x-1/2 z-50 px-5 py-2.5 rounded-full bg-charcoal text-white text-xs font-medium shadow-2xl border border-champagne/50 flex items-center gap-2"
      style="display: none;"
    >
      <span class="text-emerald-400 font-bold">✓</span>
      <span>Tersalin ke papan klip papan ketik Anda</span>
    </div>

  </div>
</section>
