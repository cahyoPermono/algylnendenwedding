<div 
  x-data="{ 
    playing: false,
    toggleMusic() {
      const audio = this.$refs.bgAudio;
      if (this.playing) {
        audio.pause();
      } else {
        audio.play().catch(e => console.log('Audio autoplay prevented:', e));
      }
      this.playing = !this.playing;
    }
  }"
  @play-audio.window="if(!playing) { $refs.bgAudio.play().then(() => playing = true).catch(e => {}); }"
>
  <!-- HTML5 Audio element -->
  <audio x-ref="bgAudio" loop preload="auto">
    <source src="{{ asset('audio/korean-romantic-piano.mp3') }}" type="audio/mpeg">
  </audio>

  <!-- Floating Toggle Button -->
  <button 
    @click="toggleMusic()" 
    class="music-btn-floating focus:outline-none"
    title="Putar/Hentikan Musik Latar"
  >
    <template x-if="playing">
      <span class="text-xl music-spin">🎵</span>
    </template>
    <template x-if="!playing">
      <span class="text-xl">🔇</span>
    </template>
  </button>
</div>
