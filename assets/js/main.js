let dataProduk = [];

async function loadProduk() {
  try {
    const res = await fetch('assets/js/produk.json');
    dataProduk = await res.json();
    render(dataProduk);
  } catch (error) {
    var katalog = document.getElementById('katalog');
    if (katalog) katalog.innerHTML = '<p>Gagal memuat produk. Jalankan lewat localhost / Live Server ya.</p>';
  }
}

function render(list) {
  const container = document.getElementById('katalog');
  if (!container) return;
  container.innerHTML = "";
  var jumlah = document.getElementById('jumlah');
  if (jumlah) jumlah.textContent = `Menampilkan ${list.length} dari ${dataProduk.length} produk`;
  list.forEach(p => {
    container.innerHTML += `
    <article class="bg-white border rounded-xl p-3">
      <img src="${p.gambar}" class="h-48 w-full object-cover rounded-lg">
      <h3 class="font-bold text-sm mt-3">${p.nama}</h3>
      <p class="text-xs opacity-60 mt-1">${p.harga} - ${p.deskripsi}</p>
    </article>`;
  });
}

function olahData() {
  const kata = document.getElementById('search').value.toLowerCase();
  const kategori = document.querySelector('.filter-btn.active')?.dataset.filter || 'semua';
  const urut = document.getElementById('sort').value;
  let hasil = dataProduk.filter(p => p.nama.toLowerCase().includes(kata));
  if (kategori !== 'semua') hasil = hasil.filter(p => p.kategori === kategori);
  if (urut === 'murah') hasil = [...hasil].sort((a,b) => a.hargaAngka - b.hargaAngka);
  if (urut === 'mahal') hasil = [...hasil].sort((a,b) => b.hargaAngka - a.hargaAngka);
  render(hasil);
}

var elSearch = document.getElementById('search');
var elSort = document.getElementById('sort');
if (elSearch) elSearch.addEventListener('input', olahData);
if (elSort) elSort.addEventListener('change', olahData);

document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    olahData();
  });
});

if (document.getElementById('katalog')) {
  loadProduk();
}

const menuBtn = document.getElementById('menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
if (menuBtn && mobileMenu) {
  menuBtn.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
  });
}