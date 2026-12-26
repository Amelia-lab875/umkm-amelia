<?php
$judul_halaman = 'Tentang Kami';
$halaman_aktif = 'tentang';
require_once 'includes/header.php';
?>

<main class="max-w-[900px] mx-auto px-6 mt-10">
  <div class="bg-white dark:bg-zinc-800 border rounded-[32px] p-8 shadow-sm">
    <h1 class="text-4xl font-bold">Tentang UMKM Amelia</h1>
    <p class="text-sm opacity-70 mt-4">UMKM Oleh-Oleh Ketapang berdiri sejak 2020. Fokus jajanan lokal khas Ketapang tanpa pengawet. Sudah melayani 500+ pelanggan di Kalbar.</p>
    <p class="text-sm opacity-70 mt-4">Halal, Higienis, Lokal.</p>

    <div class="flex gap-2 mt-8">
      <button data-tab="sejarah" class="tab-btn bg-black text-white px-4 py-2 rounded-full text-xs">Sejarah</button>
      <button data-tab="visi" class="tab-btn bg-zinc-200 text-black px-4 py-2 rounded-full text-xs">Visi</button>
    </div>

    <div data-tab-content="sejarah" class="mt-4 text-sm">Berdiri 2020 dari dapur rumahan di Ketapang.</div>
    <div data-tab-content="visi" class="hidden mt-4 text-sm">Menjadi oleh-oleh khas Ketapang yang dikenal se-Kalimantan Barat, halal dan higienis.</div>
  </div>
</main>

<script>
document.querySelectorAll('.tab-btn').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var nama = btn.getAttribute('data-tab');

    // bikin semua tombol jadi abu-abu dulu
    document.querySelectorAll('.tab-btn').forEach(function(b) {
      b.classList.remove('bg-black', 'text-white');
      b.classList.add('bg-zinc-200', 'text-black');
    });

    // yang diklik jadi hitam (ini bulatannya pindah)
    btn.classList.remove('bg-zinc-200', 'text-black');
    btn.classList.add('bg-black', 'text-white');

    // ganti isi
    document.querySelectorAll('[data-tab-content]').forEach(function(c) {
      c.classList.add('hidden');
    });
    document.querySelector('[data-tab-content="' + nama + '"]').classList.remove('hidden');
  });
});
</script>


<?php require_once 'includes/footer.php'; ?><script>
document.querySelectorAll('[data-tab]').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('[data-tab-content]').forEach(c => c.classList.add('hidden'));
    document.querySelector('[data-tab-content="' + btn.dataset.tab + '"]').classList.remove('hidden');
  });
});
</script>