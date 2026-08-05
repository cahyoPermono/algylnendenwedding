@props(['coupleIllustration' => asset('images/couple/couple-illustration.png')])

<section class="py-12 px-6 text-center bg-ivory scroll-reveal relative overflow-hidden">
  <!-- Ambient Sparkle Pattern -->
  <div class="absolute inset-0 sparkle-bg opacity-40 pointer-events-none"></div>

  <div class="max-w-xs mx-auto relative z-10">
    
    <!-- Custom Korean Couple Fine Art Illustration Card -->
    <div class="relative mb-10 group">
      <div class="relative p-3 rounded-t-[120px] rounded-b-3xl bg-gradient-to-b from-champagne/40 via-rose-gold/20 to-champagne/40 shadow-2xl border border-champagne/50">
        <div class="w-full rounded-t-[115px] rounded-b-2xl overflow-hidden border border-white bg-white/80 p-2 shadow-inner">
          <img 
            src="{{ $coupleIllustration }}" 
            alt="Nenden & Algyl Illustration" 
            class="w-full h-auto object-cover rounded-t-[110px] rounded-b-xl shadow-sm transition transform duration-700 group-hover:scale-105"
          >
        </div>
      </div>
      
      <div class="mt-4">
        <span class="inline-block px-4 py-1 rounded-full text-xs font-korean font-semibold text-rose-dark bg-rose-gold/10 border border-rose-gold/30">
          결혼식에 초대합니다
        </span>
      </div>
    </div>

    <!-- Title & Names -->
    <p class="font-korean text-xs text-rose-dark tracking-[0.25em] uppercase mb-1">THE MARRIAGE OF</p>
    <h2 class="font-display font-bold text-4xl text-charcoal mb-4">Nenden <span class="text-rose-gold font-normal italic">&amp;</span> Algyl</h2>

    <!-- Bismillah Arabic -->
    <div class="my-6 py-1">
      <p class="font-arabic text-3xl text-gold-accent leading-loose drop-shadow-sm">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>
    </div>

    <!-- Quran Verse Card -->
    <div class="p-6 rounded-3xl luxury-glass-panel border-shimmer text-charcoal shadow-lg relative my-6">
      <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-ivory px-4 py-0.5 rounded-full text-gold-accent text-xs font-display border border-champagne/40 shadow-sm font-semibold">
        QS. Ar-Rum: 21
      </div>
      <p class="text-xs font-display text-base leading-relaxed italic text-charcoal/90 mt-2">
        &ldquo;Dan di antara ayat-ayat-Nya ialah Dia menciptakan untukmu istri-istri dari jenismu sendiri, supaya kamu merasa nyaman kepadanya, dan dijadikan-Nya di antaramu mawadah dan rahmah. Sesungguhnya pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berpikir&rdquo;
      </p>
    </div>

    <div class="korean-divider my-6">
      <span class="text-rose-gold text-sm">🌸</span>
    </div>

    <!-- Assalamu'alaikum Greeting -->
    <h3 class="font-display font-bold text-xl text-charcoal mb-2 tracking-wide">Assalamu’alaikum Wr. Wb.</h3>
    <p class="text-xs text-charcoal/70 leading-relaxed max-w-xs mx-auto">
      Tanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i, serta kerabat sekalian, untuk menghadiri hari bahagia pernikahan kami:
    </p>
  </div>
</section>
