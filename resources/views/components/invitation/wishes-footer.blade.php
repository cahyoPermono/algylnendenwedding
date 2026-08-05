@props(['wishes' => []])

<section 
  x-data="{ 
    localWishes: {{ json_encode($wishes) }},
    addWish(newWish) {
      if (newWish) {
        this.localWishes.unshift(newWish);
      }
    }
  }"
  @wish-added.window="addWish($event.detail)"
  class="py-12 px-6 bg-ivory text-center scroll-reveal"
>
  <div class="max-w-xs mx-auto space-y-6">
    
    <div>
      <p class="font-korean text-xs text-rose-dark tracking-widest uppercase mb-1">Prayers &amp; Wishes</p>
      <h2 class="font-display font-bold text-3xl text-charcoal">Ucapan &amp; Doa Restu</h2>
      <div class="korean-divider">
        <span class="text-rose-gold text-sm">💬</span>
      </div>
      <p class="text-xs text-charcoal/70 mb-4">
        Tuliskan harapan dan doa terbaik Anda untuk kedua mempelai:
      </p>
    </div>

    <!-- Wishes List Container -->
    <div class="space-y-3 max-h-96 overflow-y-auto pr-1 text-left">
      <template x-for="w in localWishes" :key="w.id || Math.random()">
        <div class="p-4 rounded-2xl bg-white border border-champagne/40 shadow-sm relative text-xs">
          <div class="flex items-center gap-2.5 mb-1.5">
            <div class="w-7 h-7 rounded-full bg-rose-gold text-white font-bold flex items-center justify-center text-xs shadow-sm">
              <span x-text="w.guest_name ? w.guest_name.charAt(0).toUpperCase() : 'T'"></span>
            </div>
            <div>
              <h4 class="font-bold text-charcoal text-xs" x-text="w.guest_name"></h4>
              <span class="text-[10px] text-charcoal/50">Baru saja</span>
            </div>
          </div>
          <p class="text-charcoal/80 leading-relaxed text-xs italic font-medium">
            &ldquo;<span x-text="w.message"></span>&rdquo;
          </p>
        </div>
      </template>

      <div x-show="localWishes.length === 0" class="text-center py-6 text-xs text-charcoal/50">
        Belum ada ucapan. Jadilah yang pertama memberikan doa!
      </div>
    </div>

    <!-- Closing Note -->
    <div class="pt-8 border-t border-champagne/30 space-y-3">
      <p class="text-xs text-charcoal/80 leading-relaxed italic">
        &ldquo;Merupakan suatu kehormatan dan kebahagiaan bagi kami, apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.&rdquo;
      </p>
      <p class="font-display font-bold text-2xl text-rose-dark mt-2">Nenden &amp; Algyl</p>
      <p class="text-[10px] text-charcoal/50 uppercase tracking-widest mt-4">Kediri, Jawa Timur</p>
    </div>

  </div>
</section>
