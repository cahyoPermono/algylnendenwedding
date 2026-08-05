<section 
  x-data="countdownTimer('2026-09-05T10:00:00+07:00')" 
  x-init="startTimer()"
  class="py-12 px-6 bg-gradient-to-b from-ivory via-blush-soft to-ivory text-center scroll-reveal"
>
  <div class="max-w-xs mx-auto">
    <p class="font-korean text-xs text-rose-gold tracking-widest uppercase mb-1">Save The Date</p>
    <h2 class="font-display text-2xl font-bold text-charcoal mb-6">Menuju Hari Bahagia</h2>

    <!-- Countdown Timer Boxes -->
    <div class="grid grid-cols-4 gap-2 text-center my-6">
      <div class="p-3 rounded-xl glass-card border border-champagne/40 shadow-sm">
        <span x-text="days" class="font-display font-bold text-2xl text-rose-gold block">00</span>
        <span class="text-[10px] text-charcoal/70 uppercase tracking-wider font-medium">Hari</span>
      </div>
      <div class="p-3 rounded-xl glass-card border border-champagne/40 shadow-sm">
        <span x-text="hours" class="font-display font-bold text-2xl text-rose-gold block">00</span>
        <span class="text-[10px] text-charcoal/70 uppercase tracking-wider font-medium">Jam</span>
      </div>
      <div class="p-3 rounded-xl glass-card border border-champagne/40 shadow-sm">
        <span x-text="minutes" class="font-display font-bold text-2xl text-rose-gold block">00</span>
        <span class="text-[10px] text-charcoal/70 uppercase tracking-wider font-medium">Menit</span>
      </div>
      <div class="p-3 rounded-xl glass-card border border-champagne/40 shadow-sm">
        <span x-text="seconds" class="font-display font-bold text-2xl text-rose-gold block">00</span>
        <span class="text-[10px] text-charcoal/70 uppercase tracking-wider font-medium">Detik</span>
      </div>
    </div>

    <p class="text-xs text-charcoal/60 italic mt-4">Sabtu, 05 September 2026</p>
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
