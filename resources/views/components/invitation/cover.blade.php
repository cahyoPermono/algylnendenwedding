@props(['guestName' => 'Tamu Undangan', 'coverHero' => asset('images/couple/cover-hero.jpeg')])

<div 
  x-show="!opened" 
  x-transition:leave="transition ease-in-out duration-1000 transform"
  x-transition:leave-start="translate-y-0 opacity-100 scale-100"
  x-transition:leave-end="-translate-y-full opacity-0 scale-95"
  class="fixed inset-0 z-50 flex flex-col justify-between max-w-md mx-auto bg-[#0b0c16] text-white px-6 py-10 shadow-2xl overflow-hidden"
>
  <!-- Dark Romantic Atmospheric Background -->
  <div class="absolute inset-0 bg-cover bg-center opacity-30 filter blur-[2px]" style="background-image: url('{{ $coverHero }}');"></div>
  <div class="absolute inset-0 bg-gradient-to-b from-[#0b0c16]/90 via-[#0b0c16]/75 to-[#0b0c16]/95"></div>

  <!-- Top Branding Header -->
  <div class="relative z-10 text-center pt-2">
    <p class="font-korean text-[10px] tracking-[0.35em] uppercase text-champagne/90 font-bold drop-shadow">THE WEDDING INVITATION</p>
    <div class="w-8 h-[1px] bg-champagne/50 mx-auto mt-2"></div>
  </div>

  <!-- Frosted Glass Envelope Card (Exact Screenshot Match) -->
  <div class="relative z-10 my-auto py-2">
    <div class="relative max-w-xs mx-auto p-7 rounded-[32px] bg-[#16182a]/85 border border-white/15 text-center shadow-2xl backdrop-blur-xl">
      
      <!-- Flower Icon -->
      <span class="text-rose-gold text-base block mb-1">🌸</span>
      <h2 class="font-display italic text-lg text-champagne font-normal">Save The Date</h2>
      
      <!-- High Contrast Gold Hangeul Calligraphy Badge -->
      <div class="my-4 py-2 px-5 rounded-2xl bg-[#8E4450]/80 border border-champagne/50 shadow-lg inline-block">
        <h3 class="font-korean font-bold text-2xl text-[#E5C378] tracking-widest drop-shadow">
          낸드 &amp; 알길
        </h3>
      </div>

      <h1 class="font-display font-bold text-3xl sm:text-4xl text-white tracking-wide mt-1 mb-3">
        Nenden <span class="text-rose-gold font-normal italic">&amp;</span> Algyl
      </h1>

      <div class="w-full h-px bg-white/15 my-3"></div>

      <p class="text-[11px] font-bold text-white/90 uppercase tracking-widest py-1">
        Sabtu, 05 September 2026
      </p>

      <div class="w-full h-px bg-white/15 my-3"></div>

      <!-- Personalized Guest Name Badge -->
      <div class="mt-3 pt-1">
        <p class="text-[10px] text-rose-gold uppercase tracking-widest font-bold mb-1">SPECIAL INVITATION FOR:</p>
        <h4 class="font-display font-bold text-2xl text-white truncate px-2 drop-shadow-sm">{{ $guestName }}</h4>
      </div>

      <!-- Ribbon & Monogram Wax Seal Button -->
      <div class="relative mt-7 pt-2">
        <div class="absolute left-0 right-0 top-1/2 -translate-y-1/2 h-7 bg-[#4a2632]/80 -mx-7 border-y border-rose-gold/30"></div>

        <button 
          @click="opened = true; $dispatch('play-audio')"
          class="relative z-10 w-16 h-16 rounded-full bg-gradient-to-tr from-[#682a35] via-[#a34b5c] to-[#682a35] border-2 border-champagne/70 shadow-2xl flex flex-col items-center justify-center mx-auto hover:scale-105 active:scale-95 transition-all duration-300 cursor-pointer"
          title="Buka Undangan"
        >
          <span class="font-display font-bold text-lg text-white tracking-widest leading-none">N&amp;A</span>
          <span class="text-[8px] text-white/80 uppercase tracking-tighter font-semibold mt-0.5">OPEN</span>
        </button>
      </div>

      <p class="text-[10px] text-white/60 mt-4 font-medium">Tekan segel lilin untuk membuka undangan</p>

    </div>
  </div>

  <!-- Footer Branding -->
  <div class="relative z-10 text-center pb-2">
    <p class="font-display italic text-xs text-champagne/80 font-normal">A Celebration of Eternal Love</p>
  </div>
</div>
