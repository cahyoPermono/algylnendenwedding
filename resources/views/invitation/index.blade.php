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

  <!-- 8. RSVP Form Section (Pure AJAX) -->
  <x-invitation.rsvp-section :guestName="$guestName" :guest="$guest" />

  <!-- 9. Gift & Bank Details -->
  <x-invitation.gift />

  <!-- 10. Wishes Wall & Closing Footer -->
  <x-invitation.wishes-footer :wishes="$wishes" />

  <!-- Floating Audio Player -->
  <x-invitation.music-player />

</x-invitation-layout>
