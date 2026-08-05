<x-admin-layout>
  
  <!-- Flash Alert -->
  @if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-500/20 text-emerald-300 text-xs border border-emerald-500/30 flex items-center justify-between">
      <span>✓ {{ session('success') }}</span>
      <button onclick="this.parentElement.remove()" class="text-white/50 hover:text-white">✕</button>
    </div>
  @endif

  @if(session('error'))
    <div class="mb-6 p-4 rounded-xl bg-red-500/20 text-red-300 text-xs border border-red-500/30 flex items-center justify-between">
      <span>✕ {{ session('error') }}</span>
      <button onclick="this.parentElement.remove()" class="text-white/50 hover:text-white">✕</button>
    </div>
  @endif

  <!-- Tab Navigation -->
  <div class="flex items-center gap-2 border-b border-white/10 mb-6 overflow-x-auto pb-2">
    <a href="{{ route('admin.dashboard', ['tab' => 'overview']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $tab === 'overview' ? 'bg-rose-gold text-white shadow-lg' : 'bg-white/5 text-white/70 hover:bg-white/10' }}">
      📊 Overview Stats
    </a>
    <a href="{{ route('admin.dashboard', ['tab' => 'photos']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $tab === 'photos' ? 'bg-rose-gold text-white shadow-lg' : 'bg-white/5 text-white/70 hover:bg-white/10' }}">
      🖼️ Kelola Foto &amp; Media
    </a>
    <a href="{{ route('admin.dashboard', ['tab' => 'guests']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $tab === 'guests' ? 'bg-rose-gold text-white shadow-lg' : 'bg-white/5 text-white/70 hover:bg-white/10' }}">
      👥 Guest CRM (Tamu)
    </a>
    <a href="{{ route('admin.dashboard', ['tab' => 'links']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $tab === 'links' ? 'bg-rose-gold text-white shadow-lg' : 'bg-white/5 text-white/70 hover:bg-white/10' }}">
      🔗 Link &amp; WhatsApp Share
    </a>
    <a href="{{ route('admin.dashboard', ['tab' => 'wishes']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $tab === 'wishes' ? 'bg-rose-gold text-white shadow-lg' : 'bg-white/5 text-white/70 hover:bg-white/10' }}">
      💬 Moderasi Ucapan
    </a>
  </div>

  <!-- TAB 1: OVERVIEW STATS -->
  @if($tab === 'overview')
    <div class="space-y-6">
      
      <!-- Stat Cards Grid -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        
        <div class="p-5 rounded-2xl glass-card-dark border border-white/10">
          <div class="flex items-center justify-between text-white/60 mb-2">
            <span class="text-xs font-medium">Total Undangan</span>
            <span class="text-xl">📩</span>
          </div>
          <p class="text-3xl font-bold font-display text-white">{{ $totalInvited }}</p>
          <span class="text-[10px] text-white/40 mt-1 block">Tamu terdaftar</span>
        </div>

        <div class="p-5 rounded-2xl glass-card-dark border border-emerald-500/30 bg-emerald-500/5">
          <div class="flex items-center justify-between text-emerald-400 mb-2">
            <span class="text-xs font-medium">Konfirmasi Hadir</span>
            <span class="text-xl">✅</span>
          </div>
          <p class="text-3xl font-bold font-display text-emerald-300">{{ $confirmedCount }}</p>
          <span class="text-[10px] text-emerald-400/60 mt-1 block">Total orang: {{ $totalAttendees }} porsi</span>
        </div>

        <div class="p-5 rounded-2xl glass-card-dark border border-amber-500/30 bg-amber-500/5">
          <div class="flex items-center justify-between text-amber-400 mb-2">
            <span class="text-xs font-medium">Menunggu (Pending)</span>
            <span class="text-xl">⏳</span>
          </div>
          <p class="text-3xl font-bold font-display text-amber-300">{{ $pendingCount }}</p>
          <span class="text-[10px] text-amber-400/60 mt-1 block">Belum konfirmasi</span>
        </div>

        <div class="p-5 rounded-2xl glass-card-dark border border-rose-500/30 bg-rose-500/5">
          <div class="flex items-center justify-between text-rose-400 mb-2">
            <span class="text-xs font-medium">Tidak Hadir</span>
            <span class="text-xl">🙏</span>
          </div>
          <p class="text-3xl font-bold font-display text-rose-300">{{ $declinedCount }}</p>
          <span class="text-[10px] text-rose-400/60 mt-1 block">Berhalangan hadir</span>
        </div>

      </div>

      <!-- Quick Action Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="p-6 rounded-2xl glass-card-dark border border-white/10">
          <h3 class="font-display font-bold text-base text-champagne mb-3">➕ Tambah Tamu Baru</h3>
          <form action="{{ route('admin.guests.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
              <label class="block text-[11px] text-white/70 mb-1">Nama Tamu / Keluarga</label>
              <input type="text" name="name" required placeholder="Contoh: Budi Santoso &amp; Family" class="w-full px-3 py-2 rounded-xl bg-white/5 border border-white/10 text-xs text-white focus:outline-none focus:border-rose-gold">
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] text-white/70 mb-1">Kategori</label>
                <select name="category" class="w-full px-3 py-2 rounded-xl bg-[#202436] border border-white/10 text-xs text-white">
                  <option value="keluarga-nenden">Keluarga Nenden</option>
                  <option value="keluarga-algyl">Keluarga Algyl</option>
                  <option value="teman-nenden">Teman Nenden</option>
                  <option value="teman-algyl">Teman Algyl</option>
                  <option value="kantor">Rekan Kerja</option>
                  <option value="umum">Umum</option>
                </select>
              </div>
              <div>
                <label class="block text-[11px] text-white/70 mb-1">Maks Tamu</label>
                <input type="number" name="max_guests" value="2" min="1" max="10" class="w-full px-3 py-2 rounded-xl bg-white/5 border border-white/10 text-xs text-white">
              </div>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl btn-gold-shimmer text-xs font-semibold">Simpan Tamu</button>
          </form>
        </div>

        <div class="p-6 rounded-2xl glass-card-dark border border-white/10">
          <h3 class="font-display font-bold text-base text-champagne mb-3">📤 Bulk Import (CSV / Copy-Paste)</h3>
          <form action="{{ route('admin.guests.import') }}" method="POST" class="space-y-3">
            @csrf
            <div>
              <label class="block text-[11px] text-white/70 mb-1">Format per baris: <code>Nama, Kategori, MaxTamu, NoHP</code></label>
              <textarea name="csv_text" rows="4" required placeholder="Budi Santoso, teman-algyl, 2, 08123456789&#10;Siti Nurhaliza, teman-nenden, 2, 08987654321" class="w-full px-3 py-2 rounded-xl bg-white/5 border border-white/10 text-xs text-white focus:outline-none focus:border-rose-gold"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white transition">Impor Banyak Tamu Sekaligus</button>
          </form>
        </div>
      </div>

    </div>
  @endif

  <!-- TAB: KELOLA FOTO & MEDIA -->
  @if($tab === 'photos')
    <div class="space-y-6">
      <div class="p-4 rounded-2xl glass-card-dark border border-white/10">
        <h3 class="font-display font-bold text-lg text-champagne mb-1">🖼️ Kelola &amp; Ganti Foto Undangan</h3>
        <p class="text-xs text-white/60 mb-6">Pilih dan unggah foto baru untuk mengganti tampilan foto di setiap bagian undangan secara instan.</p>

        <!-- Primary Photos Section -->
        <div class="mb-8">
          <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-4 border-b border-white/10 pb-2">Foto Utama &amp; Profil Mempelai</h4>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach(['cover_hero', 'nenden_profile', 'algyl_profile', 'couple_illustration'] as $key)
              <div class="p-4 rounded-xl bg-white/5 border border-white/10 space-y-3">
                <div class="flex items-center justify-between">
                  <span class="text-xs font-semibold text-champagne">{{ $photos[$key]['label'] }}</span>
                  <span class="text-[10px] text-white/40 font-mono">{{ $key }}</span>
                </div>

                <div class="flex items-center gap-4">
                  <div class="w-24 h-24 rounded-lg overflow-hidden border border-white/20 bg-black/40 flex-shrink-0">
                    <img src="{{ $photos[$key]['url'] }}" class="w-full h-full object-cover">
                  </div>

                  <form action="{{ route('admin.photos.update') }}" method="POST" enctype="multipart/form-data" class="flex-1 space-y-2">
                    @csrf
                    <input type="hidden" name="photo_key" value="{{ $key }}">
                    
                    <input type="file" name="photo_file" accept="image/*" required class="block w-full text-[11px] text-white/70 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-rose-gold file:text-white hover:file:bg-rose-dark cursor-pointer">
                    
                    <button type="submit" class="w-full py-1.5 rounded-lg btn-gold-shimmer text-xs font-semibold">
                      ⬆ Upload &amp; Ganti Foto
                    </button>
                  </form>
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <!-- Dynamic Gallery Photos Section (Add / Remove, Min 2) -->
        <div>
          <div class="flex items-center justify-between border-b border-white/10 pb-3 mb-4">
            <div>
              <h4 class="text-xs font-bold text-white uppercase tracking-wider">Galeri Foto Momen Pre-Wedding</h4>
              <p class="text-[11px] text-white/50">Bebas tambah atau kurangi foto galeri (Minimal 2 foto). Total foto saat ini: {{ count($galleryPhotos) }} foto.</p>
            </div>

            <!-- Form Add New Gallery Photo -->
            <form action="{{ route('admin.gallery.add') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
              @csrf
              <input type="file" name="photo_file" accept="image/*" required class="hidden" id="add-photo-file" onchange="this.form.submit()">
              <label for="add-photo-file" class="px-3.5 py-2 rounded-xl bg-emerald-500/20 text-emerald-300 hover:bg-emerald-500/30 text-xs font-semibold border border-emerald-500/30 cursor-pointer flex items-center gap-1">
                <span>➕ Tambah Foto Galeri Baru</span>
              </label>
            </form>
          </div>

          <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($galleryPhotos as $index => $photoUrl)
              <div class="p-3 rounded-xl bg-white/5 border border-white/10 space-y-2 relative group">
                <div class="flex items-center justify-between">
                  <span class="text-xs font-semibold text-white">Foto #{{ $index + 1 }}</span>
                  
                  <!-- Delete Photo Form (min 2 guard) -->
                  @if(count($galleryPhotos) > 2)
                    <form action="{{ route('admin.gallery.delete') }}" method="POST" onsubmit="return confirm('Yakin hapus foto galeri #{{ $index + 1 }} ini?')">
                      @csrf
                      @method('DELETE')
                      <input type="hidden" name="index" value="{{ $index }}">
                      <button type="submit" class="text-red-400 hover:text-red-300 text-xs p-1" title="Hapus foto ini">
                        🗑️ Hapus
                      </button>
                    </form>
                  @else
                    <span class="text-[9px] text-white/40 italic">Min 2 foto</span>
                  @endif
                </div>

                <div class="w-full h-36 rounded-lg overflow-hidden border border-white/20 bg-black/40">
                  <img src="{{ $photoUrl }}" class="w-full h-full object-cover">
                </div>
              </div>
            @endforeach
          </div>
        </div>

      </div>
    </div>
  @endif

  <!-- TAB 2: GUEST CRM LIST -->
  @if($tab === 'guests')
    <div class="space-y-4">
      
      <!-- Search & Filters -->
      <form method="GET" action="{{ route('admin.dashboard') }}" class="p-4 rounded-2xl glass-card-dark border border-white/10 flex flex-wrap gap-3 items-center justify-between">
        <input type="hidden" name="tab" value="guests">
        
        <div class="flex flex-wrap gap-2 items-center flex-1">
          <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama tamu..." class="px-3.5 py-2 rounded-xl bg-white/5 border border-white/10 text-xs text-white focus:outline-none focus:border-rose-gold w-48">
          
          <select name="category" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-[#202436] border border-white/10 text-xs text-white">
            <option value="all">Semua Kategori</option>
            <option value="keluarga-nenden" {{ $category === 'keluarga-nenden' ? 'selected' : '' }}>Keluarga Nenden</option>
            <option value="keluarga-algyl" {{ $category === 'keluarga-algyl' ? 'selected' : '' }}>Keluarga Algyl</option>
            <option value="teman-nenden" {{ $category === 'teman-nenden' ? 'selected' : '' }}>Teman Nenden</option>
            <option value="teman-algyl" {{ $category === 'teman-algyl' ? 'selected' : '' }}>Teman Algyl</option>
            <option value="kantor" {{ $category === 'kantor' ? 'selected' : '' }}>Kantor</option>
          </select>

          <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-[#202436] border border-white/10 text-xs text-white">
            <option value="all">Semua Status</option>
            <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>Hadir</option>
            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="declined" {{ $status === 'declined' ? 'selected' : '' }}>Tidak Hadir</option>
          </select>
        </div>

        <a href="{{ route('admin.guests.export') }}" class="px-3.5 py-2 rounded-xl bg-emerald-500/20 text-emerald-300 hover:bg-emerald-500/30 text-xs font-medium border border-emerald-500/30 flex items-center gap-1">
          <span>📥 Export CSV</span>
        </a>
      </form>

      <!-- Guests Table -->
      <div class="rounded-2xl glass-card-dark border border-white/10 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-white/5 border-b border-white/10 text-white/60">
                <th class="p-3.5">Nama Tamu</th>
                <th class="p-3.5">Kategori</th>
                <th class="p-3.5">Status RSVP</th>
                <th class="p-3.5">Porsi Hadir</th>
                <th class="p-3.5">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-white/5 text-white/80">
              @forelse($guests as $g)
                <tr class="hover:bg-white/5 transition">
                  <td class="p-3.5 font-medium text-white">
                    {{ $g->name }}
                    <span class="block text-[10px] text-white/40">slug: {{ $g->slug }}</span>
                  </td>
                  <td class="p-3.5">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-white/10 text-champagne uppercase">
                      {{ $g->category }}
                    </span>
                  </td>
                  <td class="p-3.5">
                    @if($g->rsvp_status === 'confirmed')
                      <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/20 text-emerald-300">✓ Hadir</span>
                    @elseif($g->rsvp_status === 'declined')
                      <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-red-500/20 text-red-300">✕ Tidak Hadir</span>
                    @else
                      <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-500/20 text-amber-300">⏳ Pending</span>
                    @endif
                  </td>
                  <td class="p-3.5 font-semibold text-white">
                    {{ $g->attendee_count }} / {{ $g->max_guests }}
                  </td>
                  <td class="p-3.5">
                    <div class="flex items-center gap-2">
                      <a 
                        href="https://api.whatsapp.com/send?text={{ urlencode('Assalamu\'alaikum Wr. Wb. Yth. ' . $g->name . ', kami mengundang Anda untuk merayakan pernikahan Nenden & Algyl pada Sabtu, 05 September 2026. Buka undangan digital Anda di: ' . url('/?to=' . urlencode($g->name))) }}" 
                        target="_blank" 
                        class="p-1.5 rounded-lg bg-emerald-500/20 text-emerald-300 hover:bg-emerald-500/30 text-xs" 
                        title="Kirim via WhatsApp"
                      >
                        📱 WA
                      </a>

                      <form action="{{ route('admin.guests.delete', $g->id) }}" method="POST" onsubmit="return confirm('Yakin hapus tamu ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg bg-red-500/20 text-red-300 hover:bg-red-500/30 text-xs" title="Hapus Tamu">
                          🗑️
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="p-8 text-center text-white/40">Tidak ada data tamu ditemukan.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="p-4 border-t border-white/10">
          {{ $guests->links() }}
        </div>
      </div>

    </div>
  @endif

  <!-- TAB 3: LINK & WHATSAPP GENERATOR -->
  @if($tab === 'links')
    <div class="space-y-4">
      <div class="p-4 rounded-2xl glass-card-dark border border-white/10">
        <h3 class="font-display font-bold text-base text-champagne mb-1">🔗 WhatsApp Invitation Link Generator</h3>
        <p class="text-xs text-white/60 mb-4">Salin link unik atau langsung kirim pesan undangan personal via WhatsApp ke setiap tamu.</p>

        <div class="space-y-3">
          @foreach($guests as $g)
            @php
              $inviteUrl = url('/?to=' . urlencode($g->name));
              $waMessage = "Assalamu'alaikum Wr. Wb. Yth. {$g->name},\n\nTanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri pernikahan kami:\n\n💒 Nenden Alfaini Sholihah & Algyl Pamungkas\n📅 Sabtu, 05 September 2026\n📍 Kediri, Jawa Timur\n\nBuka undangan digital Anda melalui link berikut:\n{$inviteUrl}\n\nMerupakan suatu kehormatan bagi kami apabila Anda berkenan hadir dan memberikan doa restu.";
              $waApiUrl = "https://api.whatsapp.com/send?text=" . urlencode($waMessage);
            @endphp
            
            <div class="p-3.5 rounded-xl bg-white/5 border border-white/10 flex flex-wrap items-center justify-between gap-3 text-xs">
              <div>
                <h4 class="font-bold text-white text-sm">{{ $g->name }}</h4>
                <p class="text-[11px] text-champagne truncate max-w-md">{{ $inviteUrl }}</p>
              </div>

              <div class="flex items-center gap-2">
                <button 
                  onclick="navigator.clipboard.writeText('{{ $inviteUrl }}'); alert('Link berhasil disalin!')" 
                  class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs"
                >
                  📋 Salin Link
                </button>

                <a 
                  href="{{ $waApiUrl }}" 
                  target="_blank" 
                  class="px-3 py-1.5 rounded-lg bg-emerald-500/20 text-emerald-300 hover:bg-emerald-500/30 text-xs font-semibold flex items-center gap-1"
                >
                  📱 Share WA
                </a>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  @endif

  <!-- TAB 4: WISHES MODERATION -->
  @if($tab === 'wishes')
    <div class="space-y-4">
      <div class="p-4 rounded-2xl glass-card-dark border border-white/10">
        <h3 class="font-display font-bold text-base text-champagne mb-4">💬 Moderasi Ucapan &amp; Doa Restu Tamu</h3>

        <div class="space-y-3">
          @forelse($wishes as $w)
            <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-start justify-between gap-4">
              <div class="space-y-1 text-xs">
                <div class="flex items-center gap-2">
                  <h4 class="font-bold text-white text-sm">{{ $w->guest_name }}</h4>
                  <span class="text-[10px] text-white/40">{{ $w->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-white/80 italic leading-relaxed">&ldquo;{{ $w->message }}&rdquo;</p>
              </div>

              <div class="flex items-center gap-2 whitespace-nowrap">
                <form action="{{ route('admin.wishes.toggle', $w->id) }}" method="POST">
                  @csrf
                  @method('PUT')
                  <button type="submit" class="px-2.5 py-1 rounded-lg text-xs {{ $w->is_approved ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                    {{ $w->is_approved ? '✓ Tampil' : '👁️ Sembunyikan' }}
                  </button>
                </form>

                <form action="{{ route('admin.wishes.delete', $w->id) }}" method="POST" onsubmit="return confirm('Hapus ucapan ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-500/20 text-red-300 hover:bg-red-500/30 text-xs">
                    🗑️ Hapus
                  </button>
                </form>
              </div>
            </div>
          @empty
            <p class="text-center py-6 text-xs text-white/40">Belum ada ucapan masuk.</p>
          @endforelse
        </div>

        <div class="mt-4">
          {{ $wishes->links() }}
        </div>
      </div>
    </div>
  @endif

</x-admin-layout>
