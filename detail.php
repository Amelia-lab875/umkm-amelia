<?php
$judul_halaman = 'Detail Produk';
$halaman_aktif = 'katalog';
require_once 'includes/header.php';
require_once 'functions.php';
require_once 'data-produk.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$produk_terpilih = null;
foreach ($produk as $p) {
  if ($p['id'] === $id) {
    $produk_terpilih = $p;
    break;
  }
}
if (!$produk_terpilih) {
  echo '<main class="max-w-[900px] mx-auto px-6 mt-10"><p>Produk tidak ditemukan.</p><a href="katalog.php" class="underline">Kembali ke Katalog</a></main>';
  require_once 'includes/footer.php';
  exit;
}
?>

<main class="max-w-[900px] mx-auto px-6 mt-10">
 <div class="flex gap-2">
  <?php if ($produk_terpilih['id'] == 2): ?>
    <span class="bg-red-500 text-white text-[10px] px-3 py-1 rounded-full font-bold">BEST SELLER</span>
  <?php endif; ?>
  <span class="bg-green-100 text-green-700 text-[10px] px-3 py-1 rounded-full">Ready Stock</span>
</div>
    <img src="<?= $produk_terpilih['gambar'] ?>" class="w-full rounded-2xl mt-4" alt="<?= $produk_terpilih['nama'] ?>">
    <h1 class="text-4xl font-bold mt-4"><?= $produk_terpilih['nama'] ?></h1>
    <p class="text-amber-600 font-bold text-2xl mt-2"><?= formatRupiah($produk_terpilih['harga']) ?></p>
   <p class="text-sm opacity-70 mt-4"><?= $produk_terpilih['deskripsi'] ?></p>
    <div class="bg-amber-50 dark:bg-zinc-700 p-4 rounded-xl mt-6 border border-amber-200"><p class="text-sm font-bold">&#128293; Beli 2 Gratis 1 - Hari Ini Saja!</p></div>
    <div class="flex gap-2 mt-8"><button data-tab="deskripsi" class="bg-black text-white px-4 py-2 rounded-full text-xs">Deskripsi</button><button data-tab="review" class="px-4 py-2 rounded-full border text-xs">Review</button><button data-tab="pengiriman" class="px-4 py-2 rounded-full border text-xs">Pengiriman</button></div>
    <div data-tab-content="deskripsi" class="mt-4 text-sm"><?= $produk_terpilih['deskripsi'] ?></div>
    <div data-tab-content="review" class="hidden mt-4 text-sm">"Enak banget! Wajib beli kalau ke Ketapang" - Ibu Siti &#11088;&#11088;&#11088;&#11088;&#11088;</div>
    <div data-tab-content="pengiriman" class="hidden mt-4 text-sm">Kirim via JNE/J&T ke Pontianak & seluruh Indonesia.</div>
    <a href="kontak.php" class="block text-center mt-6 w-full py-3 rounded-full bg-black dark:bg-white text-white dark:text-black text-sm font-bold">Pesan Sekarang via WA</a>
    <a href="katalog.php" class="block text-center mt-3 text-sm underline">Kembali ke Katalog</a>
  </div>
</main>

<?php require_once 'includes/footer.php'; ?>