@props([
  'nendenProfile' => asset('images/couple/nenden-profile.jpeg'), 
  'algylProfile' => asset('images/couple/algyl-profile.jpeg')
])

<section class="py-16 px-6 bg-blush-soft/60 scroll-reveal relative">
  <div class="text-center max-w-sm mx-auto space-y-12">

    <div class="text-center mb-8">
      <p class="font-korean text-xs text-rose-dark tracking-[0.2em] uppercase mb-1">신랑 &amp; 신부</p>
      <h2 class="font-display font-bold text-3xl text-charcoal">The Bride &amp; Groom</h2>
    </div>

    <!-- Bride Card (Nenden) -->
    <div class="relative group">
      <div class="relative w-48 h-48 mx-auto rounded-full p-2 bg-gradient-to-tr from-champagne via-rose-gold to-gold-accent shadow-2xl transition duration-500 transform group-hover:scale-105">
        <div class="w-full h-full rounded-full overflow-hidden border-2 border-white">
          <img 
            src="{{ $nendenProfile }}" 
            alt="Nenden Alfaini Sholihah" 
            class="w-full h-full object-cover"
          >
        </div>
      </div>
      <div class="mt-6 p-4 rounded-2xl luxury-glass-panel border-shimmer">
        <h3 class="font-display font-bold text-2xl text-charcoal">Nenden Alfaini Sholihah</h3>
        <p class="text-xs text-rose-dark font-medium mt-0.5">A.Md.I.Kom.</p>
        <div class="w-8 h-px bg-rose-gold/40 mx-auto my-3"></div>
        <p class="text-xs text-rose-dark font-semibold">Putri Pertama Dari</p>
        <p class="text-xs text-charcoal/70 mt-1">Bapak Oky Trikorriyana &amp; Ibu Binti Sholihatin (Olik)</p>
      </div>
    </div>

    <!-- Heart Divider -->
    <div class="flex items-center justify-center gap-4 my-6">
      <div class="h-px w-20 bg-gradient-to-r from-transparent via-champagne to-transparent"></div>
      <span class="text-rose-gold text-2xl animate-pulse">🤍</span>
      <div class="h-px w-20 bg-gradient-to-r from-transparent via-champagne to-transparent"></div>
    </div>

    <!-- Groom Card (Algyl) -->
    <div class="relative group">
      <div class="relative w-48 h-48 mx-auto rounded-full p-2 bg-gradient-to-tr from-champagne via-rose-gold to-gold-accent shadow-2xl transition duration-500 transform group-hover:scale-105">
        <div class="w-full h-full rounded-full overflow-hidden border-2 border-white">
          <img 
            src="{{ $algylProfile }}" 
            alt="Algyl Pamungkas" 
            class="w-full h-full object-cover"
          >
        </div>
      </div>
      <div class="mt-6 p-4 rounded-2xl luxury-glass-panel border-shimmer">
        <h3 class="font-display font-bold text-2xl text-charcoal">Algyl Pamungkas</h3>
        <p class="text-xs text-rose-dark font-medium mt-0.5">A.Md.Par.</p>
        <div class="w-8 h-px bg-rose-gold/40 mx-auto my-3"></div>
        <p class="text-xs text-rose-dark font-semibold">Putra Kedua Dari</p>
        <p class="text-xs text-charcoal/70 mt-1">Bapak Bambang Sumedi &amp; Ibu Muzayanah</p>
      </div>
    </div>

  </div>
</section>
