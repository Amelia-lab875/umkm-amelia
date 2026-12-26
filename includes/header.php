<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $judul_halaman ?? 'Oleh-Oleh Ketapang' ?> - Oleh-Oleh Ketapang</title>
<link rel="icon" href="data:,[STRIPPED]">
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config = { darkMode: 'class' }</script>
</head>
<body class="bg-[#fafafa] dark:bg-zinc-900 text-zinc-800 dark:text-zinc-100 transition duration-300">
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 bg-black text-white px-3 py-1 rounded text-xs z-[100]">Skip to content</a>

<header class="bg-white dark:bg-zinc-800 border-b sticky top-0 z-50">
  <nav class="flex justify-between items-center p-4">
    <a href="index.php" class="font-bold">Oleh Oleh Ketapang</a>
    <div class="flex items-center gap-2">
      <button id="btn-gelap" class="px-3 py-1 rounded-full border text-xs">🌙</button>
      <button onclick="let m=document.getElementById('mobile-menu'); m.style.display = (m.style.display==='block' ? 'none' : 'block')" class="text-2xl">☰</button>
    </div>
  </nav>
  <div id="mobile-menu" style="display:none; padding:16px;" class="bg-yellow-200 dark:bg-zinc-800">
    <a href="index.php" style="display:block; <?= ($halaman_aktif ?? '') === 'beranda' ? 'font-weight:bold;' : '' ?>">Beranda</a>
    <a href="katalog.php" style="display:block; <?= ($halaman_aktif ?? '') === 'katalog' ? 'font-weight:bold;' : '' ?>">Katalog</a>
    <a href="tentang.php" style="display:block; <?= ($halaman_aktif ?? '') === 'tentang' ? 'font-weight:bold;' : '' ?>">Tentang</a>
    <a href="kontak.php" style="display:block; <?= ($halaman_aktif ?? '') === 'kontak' ? 'font-weight:bold;' : '' ?>">Kontak</a>
  </div>
</header>

<script>
document.getElementById('btn-gelap').addEventListener('click', function() {
  document.documentElement.classList.toggle('dark');
  this.textContent = document.documentElement.classList.contains('dark') ? '☀️' : '🌙';
});
</script>