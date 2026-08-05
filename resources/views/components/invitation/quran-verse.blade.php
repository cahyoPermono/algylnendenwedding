@props(['coupleIllustration' => asset('images/couple/couple-illustration.png')])

<section class="py-16 px-6 text-center bg-ivory scroll-reveal relative overflow-hidden">
  <!-- Ambient Gold Dust Overlay -->
  <div class="absolute inset-0 sparkle-bg opacity-40 pointer-events-none"></div>

  <div class="max-w-xs mx-auto relative z-10 space-y-8">
    
    <!-- Custom Korean Couple Fine Art Illustration in Royal Arch Frame -->
    <div class="relative group">
      <div class="relative p-3.5 arch-frame bg-gradient-to-b from-champagne via-rose-gold to-champagne shadow-2xl border-2 border-champagne/60">
        <div class="w-full arch-frame overflow-hidden border-2 border-white bg-white p-2 shadow-inner">
          <img 
            src="{{ $coupleIllustration }}" 
            alt="Nenden & Algyl Illustration" 
            class="w-full h-auto object-cover arch-frame shadow-sm transition transform duration-700 group-hover:scale-105"
          >
        </div>
      </div>
      
      <div class="mt-5">
        <span class="inline-block px-5 py-1.5 rounded-full text-xs font-korean font-bold text-rose-dark bg-rose-gold/15 border border-rose-gold/30 shadow-sm">
          결혼식에 초대합니다
        </span>
      </div>
    </div>

    <!-- Title & Names -->
    <div>
      <p class="font-korean text-xs text-rose-dark tracking-[0.3em] uppercase mb-1 font-bold">THE MARRIAGE OF</p>
      <h2 class="font-display font-bold text-4xl text-charcoal tracking-wide">
        Nenden <span class="text-rose-dark font-normal italic">&amp;</span> Algyl
      </h2>
    </div>

    <!-- Bismillah Arabic -->
    <div class="py-2">
      <p class="font-arabic text-3xl text-rose-dark leading-loose drop-shadow-sm font-bold">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>
    </div>

    <!-- Quran Verse Luxe Pressed Paper Card -->
    <div class="p-7 luxe-paper-card text-charcoal shadow-xl relative my-6 text-left">
      <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-ivory px-4 py-0.5 rounded-full text-rose-dark text-xs font-display border border-champagne/50 shadow-sm font-bold uppercase tracking-wider">
        QS. Ar-Rum: 21
      </div>
      <p class="text-xs font-display text-base leading-relaxed italic text-charcoal/90 mt-2 text-center">
        &ldquo;Dan di antara ayat-ayat-Nya ialah Dia menciptakan untukmu istri-istri dari jenismu sendiri, supaya kamu merasa nyaman kepadanya, dan dijadikan-Nya di antaramu mawadah dan rahmah. Sesungguhnya pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berpikir&rdquo;
      </p>
    </div>

    <div class="korean-divider">
      <span class="text-rose-dark text-sm">🌸</span>
    </div>

    <!-- Assalamu'alaikum Greeting -->
    <div>
      <h3 class="font-display font-bold text-2xl text-charcoal mb-3 tracking-wide">Assalamu’alaikum Wr. Wb.</h3>
      <p class="text-xs text-charcoal/80 leading-relaxed max-w-xs mx-auto font-medium">
        Tanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i, serta kerabat sekalian, untuk menghadiri hari bahagia pernikahan kami:
      </p>
    </div>

  </div>
</section>
