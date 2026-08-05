<section 
  x-data="countdownTimer('2026-09-05T10:00:00+07:00')" 
  x-init="startTimer()"
  class="py-16 px-6 bg-ivory text-center scroll-reveal relative overflow-hidden"
>
  <div class="max-w-xs mx-auto relative z-10">
    <p class="font-korean text-xs text-rose-dark tracking-[0.25em] uppercase mb-1 font-bold">SAVE THE DATE</p>
    <h2 class="font-display text-3xl font-bold text-charcoal mb-6">Menuju Hari Bahagia</h2>

    <!-- Countdown Timer Cards Grid -->
    <div class="grid grid-cols-4 gap-2.5 text-center my-6">
      <div class="p-3.5 rounded-2xl luxe-paper-card border border-champagne/50 shadow-md">
        <span x-text="days" class="font-display font-bold text-3xl text-rose-dark block">00</span>
        <span class="text-[10px] text-charcoal/70 uppercase tracking-widest font-bold mt-1 block">Hari</span>
      </div>
      <div class="p-3.5 rounded-2xl luxe-paper-card border border-champagne/50 shadow-md">
        <span x-text="hours" class="font-display font-bold text-3xl text-rose-dark block">00</span>
        <span class="text-[10px] text-charcoal/70 uppercase tracking-widest font-bold mt-1 block">Jam</span>
      </div>
      <div class="p-3.5 rounded-2xl luxe-paper-card border border-champagne/50 shadow-md">
        <span x-text="minutes" class="font-display font-bold text-3xl text-rose-dark block">00</span>
        <span class="text-[10px] text-charcoal/70 uppercase tracking-widest font-bold mt-1 block">Menit</span>
      </div>
      <div class="p-3.5 rounded-2xl luxe-paper-card border border-champagne/50 shadow-md">
        <span x-text="seconds" class="font-display font-bold text-3xl text-rose-dark block">00</span>
        <span class="text-[10px] text-charcoal/70 uppercase tracking-widest font-bold mt-1 block">Detik</span>
      </div>
    </div>

    <p class="text-xs text-charcoal/80 font-semibold italic mt-4">Sabtu, 05 September 2026</p>
  </div>
</section>

<script>
function countdownTimer(targetDate) {
  return {
    days: '00',
    hours: '00',
    minutes: '00',
    seconds: '00',
    startTimer() {
      const update = () => {
        const now = new Date().getTime();
        const dest = new Date(targetDate).getTime();
        const diff = dest - now;

        if (diff <= 0) {
          this.days = '00';
          this.hours = '00';
          this.minutes = '00';
          this.seconds = '00';
          return;
        }

        this.days = String(Math.floor(diff / (1000 * 60 * 60 * 24))).padStart(2, '0');
        this.hours = String(Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
        this.minutes = String(Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
        this.seconds = String(Math.floor((diff % (1000 * 60)) / 1000)).padStart(2, '0');
      };
      update();
      setInterval(update, 1000);
    }
  }
}
</script>
