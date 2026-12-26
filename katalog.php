<?php
$judul_halaman = 'Katalog';
$halaman_aktif = 'katalog';
require_once 'includes/header.php';
require_once 'functions.php';
require_once 'data-produk.php';
?>

<main class="max-w-[1100px] mx-auto p-4 md:p-8">
 <h2 class="font-bold text-lg mb-2">Produk Lengkap - Klik produk untuk lihat detail</h2>

<input id="search" type="text" placeholder="Cari produk..." class="border p-2 rounded w-full">
<div class="flex gap-2 mt-3">
  <button data-filter="semua" class="filter-btn border px-3 py-1 rounded">Semua</button>
  <button data-filter="cemilan" class="filter-btn border px-3 py-1 rounded">Cemilan</button>
  <button data-filter="kue" class="filter-btn border px-3 py-1 rounded">Kue</button>
  <button data-filter="sambal" class="filter-btn border px-3 py-1 rounded">Sambal</button>
  <select id="sort" class="border px-3 py-1 rounded">
    <option value="default">Urutkan</option>
    <option value="murah">Harga Murah</option>
    <option value="mahal">Harga Mahal</option>
  </select>
</div>
<p id="jumlah" class="text-sm mt-3">Menampilkan <?= count($produk) ?> produk</p>

<div id="katalog" class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-3">
  <?php foreach ($produk as $p): ?>
    <div class="produk-card bg-white dark:bg-zinc-800 border rounded-xl p-4" data-kategori="<?= $p['kategori'] ?>" data-harga="<?= $p['harga'] ?>" data-nama="<?= strtolower($p['nama']) ?>">
      <img src="<?= $p['gambar'] ?>" class="w-full rounded mb-3" alt="<?= $p['nama'] ?>">
      <h3 class="font-bold"><?= $p['nama'] ?></h3>
      <p class="text-sm opacity-70 mt-1"><?= singkatDeskripsi($p['deskripsi'], 80) ?></p>
      <p class="font-bold mt-2"><?= formatRupiah($p['harga']) ?></p>
      <a href="detail.php?id=<?= $p['id'] ?>" class="inline-block mt-3 text-sm px-4 py-2 rounded-full bg-black dark:bg-white text-white dark:text-black">Lihat Detail</a>
    </div>
  <?php endforeach; ?>
</div>
</main>

<div id="modal-galeri" class="hidden fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50">
  <div class="bg-white dark:bg-zinc-800 p-6 rounded-lg max-w-sm w-full relative mx-4"><button id="btn-tutup" class="absolute -top-2 -right-2 bg-black text-white w-8 h-8 rounded-full text-xl">&#215;</button><img id="modal-gambar" src="" class="w-full rounded mb-3"><h3 id="modal-nama" class="font-bold text-lg"></h3><p id="modal-harga" class="text-gray-500"></p></div>
</div>
<script>
const searchInput = document.getElementById('search');
const filterBtns = document.querySelectorAll('.filter-btn');
const sortSelect = document.getElementById('sort');
const container = document.getElementById('katalog');
const jumlah = document.getElementById('jumlah');
let filterAktif = 'semua';
function tampilkan(){
  let cards = [...document.querySelectorAll('.produk-card')];
  let keyword = searchInput.value.toLowerCase();
  cards.forEach(c => {
    let cocokKategori = filterAktif === 'semua' || c.dataset.kategori === filterAktif;
    let cocokCari = c.dataset.nama.includes(keyword);
    c.style.display = (cocokKategori && cocokCari) ? '' : 'none';
  });
  let tampil = cards.filter(c => c.style.display !== 'none').length;
  jumlah.textContent = 'Menampilkan ' + tampil + ' dari ' + cards.length + ' produk';
}
searchInput.addEventListener('input', tampilkan);
filterBtns.forEach(btn => btn.addEventListener('click', () => { filterAktif = btn.dataset.filter; tampilkan(); }));
sortSelect.addEventListener('change', () => {
  let cards = [...document.querySelectorAll('.produk-card')];
  if(sortSelect.value === 'murah') cards.sort((a,b) => a.dataset.harga - b.dataset.harga);
  if(sortSelect.value === 'mahal') cards.sort((a,b) => b.dataset.harga - a.dataset.harga);
  cards.forEach(c => container.appendChild(c));
});
</script>

<?php require_once 'includes/footer.php'; ?>