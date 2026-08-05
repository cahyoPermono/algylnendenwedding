<div class="p-6 rounded-3xl bg-white border border-champagne/50 shadow-xl text-left relative">

  @if($submitted)
    <!-- Success View -->
    <div class="text-center py-6 space-y-4">
      <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto text-3xl shadow-lg animate-bounce border-2 border-emerald-300">
        ✓
      </div>
      <h3 class="font-display font-bold text-xl text-charcoal">Terima Kasih Atas Konfirmasi Anda!</h3>
      <p class="text-xs text-charcoal/80 leading-relaxed max-w-xs mx-auto">
        Konfirmasi kehadiran dan ucapan doa Anda untuk <strong>Nenden &amp; Algyl</strong> telah berhasil tersimpan.
      </p>
      <button 
        type="button"
        wire:click="$set('submitted', false)"
        class="mt-2 text-xs text-rose-dark font-semibold underline hover:text-champagne transition inline-block"
      >
        ✏️ Ubah Pilihan Kehadiran
      </button>
    </div>
  @else
    <!-- Standard Livewire Form -->
    <form wire:submit.prevent="submit" class="space-y-5">
      
      <!-- Input Nama Lengkap -->
      <div>
        <label class="block text-xs font-bold text-charcoal mb-1.5 uppercase tracking-wider">Nama Lengkap Anda</label>
        <input 
          type="text" 
          wire:model="guestName"
          required
          class="w-full px-4 py-3 rounded-2xl border-2 border-champagne/40 text-xs font-medium text-charcoal bg-ivory focus:ring-2 focus:ring-rose-gold focus:border-rose-gold outline-none shadow-sm"
          placeholder="Masukkan nama Anda"
        >
        @error('guestName') <span class="text-[11px] text-red-500 font-semibold mt-1 block">⚠️ {{ $message }}</span> @enderror
      </div>

      <!-- Pilihan Kehadiran (Hadir / Tidak Hadir) -->
      <div>
        <label class="block text-xs font-bold text-charcoal mb-2 uppercase tracking-wider">Konfirmasi Kehadiran</label>
        <div class="grid grid-cols-2 gap-3">
          
          <button 
            type="button"
            wire:click="$set('attendance', 'hadir')"
            class="flex items-center justify-center p-3.5 rounded-2xl cursor-pointer transition-all duration-300 text-xs font-bold gap-2 border-2 {{ $attendance === 'hadir' ? 'border-rose-gold bg-rose-gold text-white shadow-md scale-105' : 'border-champagne/40 bg-ivory text-charcoal/80 hover:bg-white' }}"
          >
            <span class="text-base">🌸</span>
            <span>Hadir</span>
            @if($attendance === 'hadir') <span class="ml-1 text-white">✓</span> @endif
          </button>

          <button 
            type="button"
            wire:click="$set('attendance', 'tidak_hadir')"
            class="flex items-center justify-center p-3.5 rounded-2xl cursor-pointer transition-all duration-300 text-xs font-bold gap-2 border-2 {{ $attendance === 'tidak_hadir' ? 'border-gray-700 bg-gray-800 text-white shadow-md scale-105' : 'border-champagne/40 bg-ivory text-charcoal/80 hover:bg-white' }}"
          >
            <span class="text-base">🙏</span>
            <span>Tidak Hadir</span>
            @if($attendance === 'tidak_hadir') <span class="ml-1 text-white">✓</span> @endif
          </button>

        </div>
        @error('attendance') <span class="text-[11px] text-red-500 font-semibold mt-1.5 block">⚠️ {{ $message }}</span> @enderror
      </div>

      <!-- Jumlah Tamu (Tampil hanya jika memilih Hadir) -->
      @if($attendance === 'hadir')
        <div class="pt-1">
          <label class="block text-xs font-bold text-charcoal mb-1.5 uppercase tracking-wider">Jumlah Tamu Hadir</label>
          <select 
            wire:model="attendeeCount"
            class="w-full px-4 py-3 rounded-2xl border-2 border-champagne/40 text-xs font-medium text-charcoal bg-ivory focus:ring-2 focus:ring-rose-gold focus:border-rose-gold outline-none shadow-sm"
          >
            @for($i = 1; $i <= ($maxGuests ?? 5); $i++)
              <option value="{{ $i }}">{{ $i }} Orang</option>
            @endfor
          </select>
        </div>
      @endif

      <!-- Pesan & Ucapan Doa -->
      <div>
        <label class="block text-xs font-bold text-charcoal mb-1.5 uppercase tracking-wider">Pesan &amp; Ucapan Doa (Opsional)</label>
        <textarea 
          wire:model="message"
          rows="3"
          class="w-full px-4 py-3 rounded-2xl border-2 border-champagne/40 text-xs font-medium text-charcoal bg-ivory focus:ring-2 focus:ring-rose-gold focus:border-rose-gold outline-none shadow-sm"
          placeholder="Tuliskan ucapan dan doa terbaik Anda untuk mempelai Nenden &amp; Algyl..."
        ></textarea>
      </div>

      <!-- Tombol Submit 3D Emas/Rose Gold High Contrast -->
      <div class="pt-2">
        <button 
          type="submit"
          wire:loading.attr="disabled"
          class="w-full py-4 px-6 rounded-full bg-gradient-to-r from-rose-gold via-rose-dark to-rose-gold text-white font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-xl hover:opacity-95 active:scale-95 transition-all duration-300 border border-rose-dark"
        >
          <span wire:loading.remove>🌸 Kirim Konfirmasi RSVP</span>
          <span wire:loading class="flex items-center gap-2">
            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Memproses Simpan...</span>
          </span>
        </button>
      </div>

    </form>
  @endif

</div>
