<?php
$judul_halaman = 'Beranda';
$halaman_aktif = 'beranda';
require_once 'includes/header.php';
?>

<main id="main" class="max-w-[900px] mx-auto px-6 md:px-8">
  <section class="bg-white dark:bg-zinc-800 border rounded-[32px] px-8 py-20 md:py-28 mt-12 md:mt-20 shadow-sm text-center">
    <h2 class="text-4xl md:text-5xl font-bold leading-tight">Selamat Datang di<br>Oleh-Oleh Ketapang</h2>
    <p class="text-sm mt-6 opacity-70 max-w-xl mx-auto leading-relaxed">Pusat Jajanan Lokal, Oleh-Oleh Khas, Tanpa Pengawet<br>Asli dari Ketapang, Kalimantan Barat.<br>Dibuat dengan resep tradisional.</p>
    <div class="mt-10 flex gap-4 justify-center">
      <a href="katalog.php" class="px-7 py-3 rounded-full bg-black dark:bg-white text-white dark:text-black text-sm">Lihat Katalog 5 Produk &#8594;</a>
      <a href="https://wa.me/6281234567890" class="px-7 py-3 rounded-full border text-sm">Pesan WA</a>
    </div>
  </section>

  <section class="bg-white dark:bg-zinc-800 border rounded-[24px] p-8 md:p-10 mt-16 shadow-sm">
    <h2 class="font-bold text-base">Hubungi / Pesan Tempat</h2>
    <p class="text-xs opacity-60 mt-1 mb-6">Isi form di bawah untuk pemesanan</p>
    <form class="border rounded-xl p-6 max-w-md bg-gray-50 dark:bg-zinc-700/50 space-y-4">
      <div><label class="text-[11px]">Nama Lengkap *</label><input type="text" required class="mt-1 w-full border rounded-lg p-2.5 text-sm dark:bg-zinc-800"></div>
      <div><label class="text-[11px]">Email *</label><input type="email" required class="mt-1 w-full border rounded-lg p-2.5 text-sm dark:bg-zinc-800"></div>
      <div><label class="text-[11px]">Pesan / Catatan *</label><textarea required class="mt-1 w-full border rounded-lg p-2.5 text-sm h-28 dark:bg-zinc-800"></textarea></div>
      <button type="submit" class="bg-black dark:bg-white text-white dark:text-black text-sm px-4 py-2.5 rounded-lg w-full">Kirim Pesan</button>
    </form>
  </section>

  <section class="max-w-[600px] mx-auto my-10 p-4">
    <h3 class="font-bold">FAQ - Tanya Jawab</h3>
    <button data-accordion class="w-full p-3 text-left bg-gray-100 dark:bg-zinc-700 mt-2 rounded">1. Jual apa aja?</button>
    <div data-accordion-content class="hidden p-3 border bg-white dark:bg-zinc-800 rounded">Jual keripik pisang, kue lapis, stik bawang dan lainnya.</div>
    <button data-accordion class="w-full p-3 text-left bg-gray-100 dark:bg-zinc-700 mt-2 rounded">2. Cara pesannya gimana?</button>
    <div data-accordion-content class="hidden p-3 border bg-white dark:bg-zinc-800 rounded">Chat WA admin</div>
    <button data-accordion class="w-full p-3 text-left bg-gray-100 dark:bg-zinc-700 mt-2 rounded">3. Bisa kirim luar Ketapang?</button>
    <div data-accordion-content class="hidden p-3 border bg-white dark:bg-zinc-800 rounded">Bisa dong! Kirim ke Pontianak & seluruh Indonesia via JNE/J&T</div>
  </section>
</main>

<?php require_once 'includes/footer.php'; ?>