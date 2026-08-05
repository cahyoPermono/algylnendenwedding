<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — Undangan Nenden & Algyl</title>
  
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#161824] text-white min-h-screen font-body antialiased">
  
  <!-- Header Navbar -->
  <header class="border-b border-white/10 bg-[#202436]/80 backdrop-blur-md sticky top-0 z-40">
    <div class="max-w-6xl mx-auto px-4 py-3.5 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <span class="text-2xl">💒</span>
        <div>
          <h1 class="font-display font-bold text-base text-champagne">Nenden &amp; Algyl Admin</h1>
          <p class="text-[11px] text-white/50">Guest CRM &amp; RSVP Management</p>
        </div>
      </div>

      <div class="flex items-center gap-4">
        <a href="{{ route('invitation') }}" target="_blank" class="text-xs text-white/70 hover:text-champagne flex items-center gap-1">
          <span>🌐 Preview Undangan</span>
        </a>

        <form action="{{ route('admin.logout') }}" method="POST">
          @csrf
          <button type="submit" class="text-xs bg-red-500/20 text-red-300 hover:bg-red-500/30 px-3 py-1.5 rounded-lg transition">
            Keluar
          </button>
        </form>
      </div>
    </div>
  </header>

  <!-- Main Container -->
  <main class="max-w-6xl mx-auto px-4 py-6">
    {{ $slot }}
  </main>

</body>
</html>
