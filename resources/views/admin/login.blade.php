<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — Undangan Nenden & Algyl</title>
  @vite(['resources/css/app.css'])
</head>
<body class="bg-[#161824] text-white min-h-screen flex items-center justify-center p-4">

  <div class="w-full max-w-sm glass-card-dark p-8 rounded-2xl border border-white/10 shadow-2xl">
    <div class="text-center mb-6">
      <span class="text-4xl block mb-2">🌸</span>
      <h1 class="font-display font-bold text-xl text-champagne">Login Admin</h1>
      <p class="text-xs text-white/60 mt-1">Undangan Pernikahan Nenden &amp; Algyl</p>
    </div>

    @if($errors->any())
      <div class="mb-4 p-3 rounded-lg bg-red-500/20 text-red-300 text-xs border border-red-500/30">
        {{ $errors->first() }}
      </div>
    @endif

    <form action="{{ route('admin.login') }}" method="POST" class="space-y-4">
      @csrf

      <div>
        <label class="block text-xs text-white/80 mb-1 font-medium">Email Address</label>
        <input 
          type="email" 
          name="email" 
          value="admin@algylnenden.wedding" 
          required 
          class="w-full px-3.5 py-2.5 rounded-xl bg-white/5 border border-white/10 text-xs text-white placeholder-white/30 focus:border-rose-gold focus:outline-none"
        >
      </div>

      <div>
        <label class="block text-xs text-white/80 mb-1 font-medium">Password</label>
        <input 
          type="password" 
          name="password" 
          value="nendenalgyl2026" 
          required 
          class="w-full px-3.5 py-2.5 rounded-xl bg-white/5 border border-white/10 text-xs text-white placeholder-white/30 focus:border-rose-gold focus:outline-none"
        >
      </div>

      <button 
        type="submit" 
        class="w-full py-3 rounded-xl btn-gold-shimmer text-xs font-semibold mt-2"
      >
        Masuk ke Dashboard Admin
      </button>
    </form>
  </div>

</body>
</html>
