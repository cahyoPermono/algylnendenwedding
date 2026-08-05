<div class="space-y-3 max-h-96 overflow-y-auto pr-1 text-left">
  @forelse($wishes as $w)
    <div class="p-4 rounded-xl bg-white border border-champagne/30 shadow-sm relative text-xs">
      <div class="flex items-center gap-2 mb-1.5">
        <div class="w-6 h-6 rounded-full bg-rose-gold/20 text-rose-gold font-bold flex items-center justify-center text-[10px]">
          {{ strtoupper(substr($w->guest_name, 0, 1)) }}
        </div>
        <div>
          <h4 class="font-semibold text-charcoal text-xs">{{ $w->guest_name }}</h4>
          <span class="text-[9px] text-charcoal/40">{{ $w->created_at->diffForHumans() }}</span>
        </div>
      </div>
      <p class="text-charcoal/80 leading-relaxed text-xs italic">
        &ldquo;{{ $w->message }}&rdquo;
      </p>
    </div>
  @empty
    <div class="text-center py-6 text-xs text-charcoal/50">
      Belum ada ucapan. Jadilah yang pertama memberikan doa!
    </div>
  @endforelse
</div>
