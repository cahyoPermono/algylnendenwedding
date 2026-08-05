@props([
  'nendenProfile' => asset('images/couple/nenden-profile.jpeg'), 
  'algylProfile' => asset('images/couple/algyl-profile.jpeg')
])

<section class="py-16 px-6 bg-blush-soft/80 scroll-reveal relative">
  <div class="text-center max-w-sm mx-auto space-y-12">

    <div class="text-center mb-8">
      <p class="font-korean text-xs text-rose-dark tracking-[0.25em] uppercase mb-1 font-bold">신랑 &amp; 신부</p>
      <h2 class="font-display font-bold text-3xl text-charcoal">The Bride &amp; Groom</h2>
      <div class="w-10 h-0.5 bg-rose-dark/30 mx-auto mt-2"></div>
    </div>

    <!-- Bride Card (Nenden) -->
    <div class="relative group">
      <div class="relative w-52 h-52 mx-auto rounded-full p-2.5 bg-gradient-to-tr from-champagne via-rose-dark to-gold-accent shadow-2xl transition duration-500 transform group-hover:scale-105">
        <div class="w-full h-full rounded-full overflow-hidden border-2 border-white shadow-inner">
          <img 
            src="{{ $nendenProfile }}" 
            alt="Nenden Alfaini Sholihah" 
            class="w-full h-full object-cover"
          >
        </div>
      </div>
      
      <div class="mt-6 p-6 luxe-paper-card text-center">
        <h3 class="font-display font-bold text-2xl text-charcoal tracking-wide">Nenden Alfaini Sholihah</h3>
        <p class="text-xs text-rose-dark font-bold mt-1 uppercase tracking-wider">A.Md.I.Kom.</p>
        <div class="w-12 h-px bg-champagne mx-auto my-3"></div>
        <p class="text-xs text-rose-dark font-bold">Putri Pertama Dari</p>
        <p class="text-xs text-charcoal/80 mt-1 font-medium">Bapak Oky Trikorriyana &amp; Ibu Binti Sholihatin (Olik)</p>
      </div>
    </div>

    <!-- Heart Divider -->
    <div class="flex items-center justify-center gap-4 my-6">
      <div class="h-px w-20 bg-gradient-to-r from-transparent via-rose-dark to-transparent"></div>
      <span class="text-rose-dark text-2xl animate-pulse">🤍</span>
      <div class="h-px w-20 bg-gradient-to-r from-transparent via-rose-dark to-transparent"></div>
    </div>

    <!-- Groom Card (Algyl) -->
    <div class="relative group">
      <div class="relative w-52 h-52 mx-auto rounded-full p-2.5 bg-gradient-to-tr from-champagne via-rose-dark to-gold-accent shadow-2xl transition duration-500 transform group-hover:scale-105">
        <div class="w-full h-full rounded-full overflow-hidden border-2 border-white shadow-inner">
          <img 
            src="{{ $algylProfile }}" 
            alt="Algyl Pamungkas" 
            class="w-full h-full object-cover"
          >
        </div>
      </div>
      
      <div class="mt-6 p-6 luxe-paper-card text-center">
        <h3 class="font-display font-bold text-2xl text-charcoal tracking-wide">Algyl Pamungkas</h3>
        <p class="text-xs text-rose-dark font-bold mt-1 uppercase tracking-wider">A.Md.Par.</p>
        <div class="w-12 h-px bg-champagne mx-auto my-3"></div>
        <p class="text-xs text-rose-dark font-bold">Putra Kedua Dari</p>
        <p class="text-xs text-charcoal/80 mt-1 font-medium">Bapak Bambang Sumedi &amp; Ibu Muzayanah</p>
      </div>
    </div>

  </div>
</section>
