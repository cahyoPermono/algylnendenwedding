@props(['guestName' => 'Tamu Undangan', 'coverHero' => asset('images/couple/cover-hero.jpeg')])

<div 
  x-show="!opened" 
  x-transition:leave="transition ease-in-out duration-1000 transform"
  x-transition:leave-start="translate-y-0 opacity-100 scale-100"
  x-transition:leave-end="-translate-y-full opacity-0 scale-95"
  class="fixed inset-0 z-50 flex flex-col justify-between max-w-md mx-auto bg-[#0d0f19] text-white px-6 py-8 shadow-2xl overflow-hidden"
>
  <!-- Background Ambient Glow -->
  <div class="absolute inset-0 bg-cover bg-center opacity-25 filter blur-[2px]" style="background-image: url('{{ $coverHero }}');"></div>
  <div class="absolute inset-0 bg-gradient-to-b from-[#0d0f19]/90 via-[#0d0f19]/70 to-[#0d0f19]/95"></div>

  <!-- Top Branding Header -->
  <div class="relative z-10 text-center pt-2">
    <p class="font-korean text-[11px] tracking-[0.3em] uppercase text-champagne font-semibold drop-shadow">THE WEDDING INVITATION</p>
    <div class="w-10 h-[1px] bg-gradient-to-r from-transparent via-champagne to-transparent mx-auto mt-2"></div>
  </div>

  <!-- 3D Luxury Envelope Box -->
  <div class="relative z-10 my-auto py-2">
    <div class="relative max-w-xs mx-auto p-7 rounded-3xl bg-[#181b2c]/90 border border-champagne/40 text-center shadow-2xl backdrop-blur-xl">
      
      <!-- Flower Icon -->
      <span class="text-rose-gold text-base block mb-1">🌸</span>
      <h2 class="font-display italic text-lg text-champagne font-semibold">Save The Date</h2>
      
      <!-- High Contrast Korean Calligraphy Badge -->
      <div class="my-3 py-1.5 px-4 rounded-xl bg-gradient-to-r from-rose-dark via-[#4a242a] to-rose-dark border border-champagne/50 shadow-md inline-block">
        <h3 class="font-korean font-bold text-2xl text-gold-accent tracking-widest drop-shadow-md">
          낸드 &amp; 알길
        </h3>
      </div>

      <h1 class="font-display font-bold text-3xl text-white tracking-wide mt-1 mb-3">
        Nenden <span class="text-rose-gold font-normal italic">&amp;</span> Algyl
      </h1>

      <p class="text-[11px] font-semibold text-champagne-light uppercase tracking-widest border-y border-champagne/30 py-2 my-3">
        Sabtu, 05 September 2026
      </p>

      <!-- Personalized Guest Name Badge -->
      <div class="mt-3 pt-1">
        <p class="text-[10px] text-rose-gold uppercase tracking-widest font-bold mb-1">Special Invitation For:</p>
        <h4 class="font-display font-bold text-xl text-white truncate px-2 text-rose-gold drop-shadow-sm">{{ $guestName }}</h4>
      </div>

      <!-- Silk Ribbon & Monogram Wax Seal Button -->
      <div class="relative mt-7 pt-2">
        <div class="absolute left-0 right-0 top-1/2 -translate-y-1/2 h-8 bg-gradient-to-r from-rose-gold/30 via-rose-gold/70 to-rose-gold/30 -mx-7 shadow-inner"></div>

        <button 
          @click="opened = true; $dispatch('play-audio')"
          class="relative z-10 wax-seal-btn mx-auto group focus:outline-none"
          title="Buka Undangan"
        >
          <div class="text-center">
            <span class="font-display font-bold text-xl text-white tracking-widest group-hover:scale-110 transition block">N&amp;A</span>
            <span class="text-[8px] text-white/90 uppercase tracking-tighter block -mt-1 font-semibold">Open</span>
          </div>
        </button>
      </div>

      <p class="text-[10px] text-white/70 mt-4 animate-pulse font-medium">Tekan segel lilin untuk membuka undangan</p>

    </div>
  </div>

  <!-- Footer Branding -->
  <div class="relative z-10 text-center pb-2">
    <p class="font-display italic text-xs text-champagne font-medium">A Celebration of Eternal Love</p>
  </div>
</div>
