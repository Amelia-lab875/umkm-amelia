<?php
$judul_halaman = 'Katalog';
$halaman_aktif = 'katalog';
require_once 'includes/header.php';
require_once 'functions.php';

$pdo = new PDO("mysql:host=localhost;dbname=umkm_amelia", "root", "");
$kategori = $_GET['kategori'] ?? '';

if ($kategori != '') {
    $stmt = $pdo->prepare("SELECT * FROM produk WHERE LOWER(kategori) = LOWER(?)");
    $stmt->execute([$kategori]);
} else {
    $stmt = $pdo->query("SELECT * FROM produk");
}
$produk = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="max-w-[1100px] mx-auto p-4 md:p-8">
 <h2 class="font-bold text-lg mb-2">Produk Lengkap - Klik produk untuk lihat detail</h2>
 <p class="text-sm mt-3">Menampilkan <?= count($produk) ?> produk</p>
 <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-3">
  <?php foreach ($produk as $p): ?>
    <div class="bg-white border rounded-xl p-4">
      <img src="<?= $p['gambar'] ?? $p['foto'] ?? $p['image'] ?? '' ?>" class="w-full rounded mb-3">
      <h3 class="font-bold"><?= $p['nama'] ?></h3>
      <p class="text-sm opacity-70 mt-1"><?= $p['deskripsi'] ?></p>
      <p class="font-bold mt-2"><?= formatRupiah($p['harga']) ?></p>
      <a href="detail.php?id=<?= $p['id'] ?>" class="inline-block mt-3 text-sm px-4 py-2 rounded-full bg-black text-white">Lihat Detail</a>
    </div>
  <?php endforeach; ?>
 </div>
</main>
<?php require_once 'includes/footer.php'; ?>