@props(['photos' => []])

@php
  $galleryList = $photos['gallery_list'] ?? [];
  if (empty($galleryList)) {
    for ($i = 1; $i <= 13; $i++) {
      $galleryList[] = asset("images/gallery/gallery-{$i}.jpeg");
    }
  }
@endphp

<section x-data="{ activeImg: null, currentIndex: 1 }" class="py-16 px-4 bg-ivory scroll-reveal relative">
  <div class="max-w-xs sm:max-w-sm mx-auto text-center relative z-10">
    <p class="font-korean text-xs text-rose-dark tracking-[0.2em] uppercase mb-1">Our Moments</p>
    <h2 class="font-display font-bold text-3xl text-charcoal mb-2">Galeri Foto</h2>
    <p class="text-xs text-charcoal/70 italic mb-8">
      &ldquo;Kami bersyukur, dipertemukan Allah di waktu terbaik, kini kami menanti hari istimewa kami.&rdquo;
    </p>

    <!-- Dynamic Masonry Grid -->
    <div class="grid grid-cols-2 gap-3">
      @foreach($galleryList as $index => $photoUrl)
        <div 
          @click="activeImg = '{{ $photoUrl }}'; currentIndex = {{ $index + 1 }}"
          class="relative overflow-hidden rounded-2xl group cursor-pointer shadow-md border border-champagne/40 aspect-[3/4] card-interactive"
        >
          <img 
            src="{{ $photoUrl }}" 
            alt="Nenden & Algyl Gallery {{ $index + 1 }}" 
            loading="lazy"
            class="w-full h-full object-cover transition transform duration-700 group-hover:scale-110"
          >
          <div class="absolute inset-0 bg-gradient-to-t from-charcoal/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-3">
            <span class="text-white text-[10px] font-semibold bg-white/20 backdrop-blur-md px-2.5 py-1 rounded-full border border-white/30">
              🔍 Lihat Photo #{{ $index + 1 }}
            </span>
          </div>
        </div>
      @endforeach
    </div>

    <!-- Interactive Lightbox Modal Overlay -->
    <div 
      x-show="activeImg" 
      x-transition:enter="transition ease-out duration-300"
      x-transition:enter-start="opacity-0 scale-90"
      x-transition:enter-end="opacity-100 scale-100"
      x-transition:leave="transition ease-in duration-200"
      x-transition:leave-start="opacity-100 scale-100"
      x-transition:leave-end="opacity-0 scale-90"
      @click="activeImg = null"
      class="fixed inset-0 z-50 bg-black/95 flex flex-col items-center justify-center p-4 backdrop-blur-xl"
      style="display: none;"
    >
      <div class="relative max-w-sm w-full text-center" @click.stop>
        <button 
          @click="activeImg = null" 
          class="absolute -top-12 right-0 text-white text-xs bg-white/20 hover:bg-white/30 px-3.5 py-1.5 rounded-full border border-white/30"
        >
          ✕ Tutup
        </button>

        <div class="p-2 rounded-2xl bg-white/10 border border-white/20 shadow-2xl backdrop-blur-md">
          <img :src="activeImg" class="w-full max-h-[75vh] object-contain rounded-xl">
        </div>

        <p class="text-white/80 text-xs font-display italic mt-3" x-text="'Foto Momen #' + currentIndex + ' - Nenden & Algyl'"></p>
      </div>
    </div>

  </div>
</section>
