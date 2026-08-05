<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>The Wedding of Nenden & Algyl — 05 September 2026</title>
  <meta name="description" content="Kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri pernikahan Nenden Alfaini Sholihah & Algyl Pamungkas pada Sabtu, 05 September 2026 di Kediri, Jawa Timur.">
  
  <!-- Open Graph / Meta WhatsApp -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="💒 The Wedding of Nenden & Algyl">
  <meta property="og:description" content="Sabtu, 05 September 2026 | Kediri, Jawa Timur. Mohon doa restu & kehadiran Anda.">
  <meta property="og:image" content="{{ asset('images/couple/cover-hero.jpeg') }}">

  <!-- Fonts & Styles -->
  @vite(['resources/css/app.css', 'resources/css/animations.css', 'resources/js/app.js'])
  @livewireStyles
</head>
<body class="bg-ivory text-charcoal antialiased selection:bg-rose-gold selection:text-white" x-data="{ opened: false }">

  <!-- Cherry Blossom Petals Container -->
  <div id="petal-container"></div>

  <!-- Main Content Wrapper -->
  <div class="relative min-h-screen max-w-md mx-auto bg-ivory shadow-2xl overflow-hidden border-x border-champagne/20">
    {{ $slot }}
  </div>

  @livewireScripts
</body>
</html>
