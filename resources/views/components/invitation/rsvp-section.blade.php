@props(['guestName' => 'Tamu Undangan', 'guest' => null])

<section id="rsvp" class="py-12 px-6 bg-ivory text-center scroll-reveal">
  <div class="max-w-xs mx-auto">
    <p class="font-korean text-xs text-rose-dark tracking-widest uppercase mb-1">RSVP Online</p>
    <h2 class="font-display font-bold text-3xl text-charcoal mb-2">Konfirmasi Kehadiran</h2>
    <p class="text-xs text-charcoal/70 mb-6">Mohon konfirmasi kehadiran Anda untuk membantu persiapan konsumsi kami.</p>
    
    <div 
      x-data="rsvpFormHandler('{{ $guestName }}', {{ $guest ? json_encode($guest) : 'null' }})"
      class="p-6 rounded-3xl bg-white border border-champagne/50 shadow-xl text-left relative"
    >
      <!-- Success Notification View -->
      <div x-show="submitted" class="text-center py-6 space-y-4" style="display: none;">
        <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto text-3xl shadow-lg animate-bounce border-2 border-emerald-300">
          ✓
        </div>
        <h3 class="font-display font-bold text-xl text-charcoal">Terima Kasih Atas Konfirmasi Anda!</h3>
        <p class="text-xs text-charcoal/80 leading-relaxed max-w-xs mx-auto">
          Konfirmasi kehadiran dan ucapan doa Anda untuk <strong>Nenden &amp; Algyl</strong> telah berhasil tersimpan.
        </p>
        <button 
          type="button"
          @click="submitted = false"
          class="mt-2 text-xs text-rose-dark font-semibold underline hover:text-champagne transition inline-block"
        >
          ✏️ Ubah Pilihan Kehadiran
        </button>
      </div>

      <!-- Form View -->
      <div x-show="!submitted">
        <form @submit.prevent="submitForm()" class="space-y-5">
          @csrf
          
          <!-- Input Nama Lengkap -->
          <div>
            <label class="block text-xs font-bold text-charcoal mb-1.5 uppercase tracking-wider">Nama Lengkap Anda</label>
            <input 
              type="text" 
              x-model="form.guest_name"
              required
              class="w-full px-4 py-3 rounded-2xl border-2 border-champagne/40 text-xs font-medium text-charcoal bg-ivory focus:ring-2 focus:ring-rose-gold focus:border-rose-gold outline-none shadow-sm"
              placeholder="Masukkan nama Anda"
            >
          </div>

          <!-- Pilihan Kehadiran (Hadir / Tidak Hadir) -->
          <div>
            <label class="block text-xs font-bold text-charcoal mb-2 uppercase tracking-wider">Konfirmasi Kehadiran</label>
            <div class="grid grid-cols-2 gap-3">
              
              <button 
                type="button"
                @click="form.attendance = 'hadir'"
                :class="form.attendance === 'hadir' ? 'border-2 border-rose-gold bg-rose-gold text-white shadow-md scale-105 font-bold' : 'border-2 border-champagne/40 bg-ivory text-charcoal/80 hover:bg-white'"
                class="flex items-center justify-center p-3.5 rounded-2xl cursor-pointer transition-all duration-300 text-xs font-bold gap-2"
              >
                <span class="text-base">🌸</span>
                <span>Hadir</span>
                <span x-show="form.attendance === 'hadir'" class="ml-1 text-white">✓</span>
              </button>

              <button 
                type="button"
                @click="form.attendance = 'tidak_hadir'"
                :class="form.attendance === 'tidak_hadir' ? 'border-2 border-gray-700 bg-gray-800 text-white shadow-md scale-105 font-bold' : 'border-2 border-champagne/40 bg-ivory text-charcoal/80 hover:bg-white'"
                class="flex items-center justify-center p-3.5 rounded-2xl cursor-pointer transition-all duration-300 text-xs font-bold gap-2"
              >
                <span class="text-base">🙏</span>
                <span>Tidak Hadir</span>
                <span x-show="form.attendance === 'tidak_hadir'" class="ml-1 text-white">✓</span>
              </button>

            </div>
          </div>

          <!-- Jumlah Tamu (Tampil hanya jika memilih Hadir) -->
          <div x-show="form.attendance === 'hadir'" x-transition class="pt-1">
            <label class="block text-xs font-bold text-charcoal mb-1.5 uppercase tracking-wider">Jumlah Tamu Hadir</label>
            <select 
              x-model="form.attendee_count"
              class="w-full px-4 py-3 rounded-2xl border-2 border-champagne/40 text-xs font-medium text-charcoal bg-ivory focus:ring-2 focus:ring-rose-gold focus:border-rose-gold outline-none shadow-sm"
            >
              @for($i = 1; $i <= ($guest->max_guests ?? 5); $i++)
                <option value="{{ $i }}">{{ $i }} Orang</option>
              @endfor
            </select>
          </div>

          <!-- Pesan & Ucapan Doa -->
          <div>
            <label class="block text-xs font-bold text-charcoal mb-1.5 uppercase tracking-wider">Pesan &amp; Ucapan Doa (Opsional)</label>
            <textarea 
              x-model="form.message"
              rows="3"
              class="w-full px-4 py-3 rounded-2xl border-2 border-champagne/40 text-xs font-medium text-charcoal bg-ivory focus:ring-2 focus:ring-rose-gold focus:border-rose-gold outline-none shadow-sm"
              placeholder="Tuliskan ucapan dan doa terbaik Anda untuk mempelai Nenden &amp; Algyl..."
            ></textarea>
          </div>

          <!-- Error Alert -->
          <div x-show="errorMessage" class="p-3 rounded-xl bg-red-100 text-red-600 text-xs font-semibold" x-text="errorMessage"></div>

          <!-- Tombol Submit 3D Emas/Rose Gold High Contrast -->
          <div class="pt-2">
            <button 
              type="submit"
              :disabled="loading"
              class="w-full py-4 px-6 rounded-full bg-gradient-to-r from-rose-gold via-rose-dark to-rose-gold text-white font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-xl hover:opacity-95 active:scale-95 transition-all duration-300 border border-rose-dark cursor-pointer"
            >
              <span x-show="!loading">🌸 Kirim Konfirmasi RSVP</span>
              <span x-show="loading" class="flex items-center gap-2" style="display: none;">
                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Memproses Simpan...</span>
              </span>
            </button>
          </div>

        </form>
      </div>

    </div>
  </div>
</section>

<script>
function rsvpFormHandler(defaultName, guestData) {
  return {
    submitted: false,
    loading: false,
    errorMessage: '',
    form: {
      guest_name: defaultName || '',
      attendance: guestData && guestData.rsvp_status !== 'pending' ? (guestData.rsvp_status === 'confirmed' ? 'hadir' : 'tidak_hadir') : 'hadir',
      attendee_count: guestData ? (guestData.attendee_count || 1) : 1,
      message: '',
    },
    async submitForm() {
      if (!this.form.guest_name) {
        this.errorMessage = 'Mohon isi nama lengkap Anda.';
        return;
      }

      this.loading = true;
      this.errorMessage = '';

      try {
        const response = await fetch('{{ route("api.rsvp.submit") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
          },
          body: JSON.stringify(this.form)
        });

        const result = await response.json();

        if (response.ok && result.success) {
          this.submitted = true;
          // Dispatch event to add wish to wall
          if (result.wish) {
            window.dispatchEvent(new CustomEvent('wish-added', { detail: result.wish }));
          }
        } else {
          this.errorMessage = result.message || 'Gagal menyimpan konfirmasi. Mohon coba lagi.';
        }
      } catch (err) {
        console.error('RSVP submission error:', err);
        this.errorMessage = 'Terjadi kesalahan koneksi. Mohon coba lagi.';
      } finally {
        this.loading = false;
      }
    }
  }
}
</script>
