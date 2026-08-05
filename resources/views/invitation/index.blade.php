<x-invitation-layout>
  <!-- 1. Cover Opening Gate -->
  <x-invitation.cover :guestName="$guestName" :coverHero="$photos['cover_hero']" />

  <!-- 2. Quran Verse & Greeting -->
  <x-invitation.quran-verse :coupleIllustration="$photos['couple_illustration']" />

  <!-- 3. Couple Profile -->
  <x-invitation.couple :nendenProfile="$photos['nenden_profile']" :algylProfile="$photos['algyl_profile']" />

  <!-- 4. Countdown Timer -->
  <x-invitation.countdown />

  <!-- 5. Event Details (Akad & Resepsi + Maps + Calendar) -->
  <x-invitation.events />

  <!-- 6. Love Story Timeline -->
  <x-invitation.love-story />

  <!-- 7. Photo Gallery Lightbox -->
  <x-invitation.gallery :photos="$photos" />

  <!-- 8. RSVP Form Section -->
  <section class="py-12 px-6 bg-ivory text-center scroll-reveal">
    <div class="max-w-xs mx-auto">
      <p class="font-korean text-xs text-rose-dark tracking-widest uppercase mb-1">RSVP Online</p>
      <h2 class="font-display text-2xl font-bold text-charcoal mb-2">Konfirmasi Kehadiran</h2>
      <p class="text-xs text-charcoal/70 mb-6">Mohon konfirmasi kehadiran Anda untuk membantu persiapan konsumsi kami.</p>
      
      @livewire('rsvp-form', ['guestName' => $guestName, 'guest' => $guest])
    </div>
  </section>

  <!-- 9. Gift & Bank Details -->
  <x-invitation.gift />

  <!-- 10. Wishes Wall & Closing Footer -->
  <x-invitation.wishes-footer />

  <!-- Floating Audio Player -->
  <x-invitation.music-player />

</x-invitation-layout>
