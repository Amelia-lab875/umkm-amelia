document.addEventListener("DOMContentLoaded", () => {
  // DARK MODE
  const btnDarkList = document.querySelectorAll("#btn-darkmode");
  if (localStorage.getItem("dark") === "true") document.documentElement.classList.add("dark");
  btnDarkList.forEach(btn => btn.addEventListener("click", () => {
    document.documentElement.classList.toggle("dark");
    localStorage.setItem("dark", document.documentElement.classList.contains("dark"));
  }));

  // MENU MOBILE - garis tiga
  const btnMenu = document.getElementById("btn-menu");
  const menuMobile = document.getElementById("menu-mobile");
  if (btnMenu && menuMobile) {
    btnMenu.addEventListener('click', () => menuMobile.classList.toggle("hidden"));
  }

  // MODAL
  const modal = document.getElementById("modal-galeri");
  const btnTutup = document.getElementById("btn-tutup");
  function tutupModal(){ if(modal) modal.classList.add("hidden"); }
  if (btnTutup) btnTutup.addEventListener("click", tutupModal);
  if (modal) modal.addEventListener("click", e => { if(e.target===modal) tutupModal(); });
  document.querySelectorAll("[data-produk]").forEach(card => {
    card.addEventListener("click", () => {
      document.getElementById("modal-nama").textContent = card.dataset.nama;
      document.getElementById("modal-harga").textContent = card.dataset.harga;
      document.getElementById("modal-gambar").src = card.dataset.gambar;
      modal.classList.remove("hidden");
    });
  });

  // TAB
  const btnTabs = document.querySelectorAll("[data-tab]");
  const isiTabs = document.querySelectorAll("[data-tab-content]");
  btnTabs.forEach(btn => btn.addEventListener("click", () => {
    isiTabs.forEach(c => c.classList.add("hidden"));
    document.querySelector(`[data-tab-content="${btn.dataset.tab}"]`)?.classList.remove("hidden");
    btnTabs.forEach(b => b.classList.remove("bg-black","text-white"));
    btn.classList.add("bg-black","text-white");
  }));

  // ACCORDION EKSKLUSIF
  document.querySelectorAll("[data-accordion]").forEach(acc => {
    acc.addEventListener("click", () => {
      const content = acc.nextElementSibling;
      const isHidden = content.classList.contains("hidden");
      document.querySelectorAll("[data-accordion-content]").forEach(c => c.classList.add("hidden"));
      if (isHidden) content.classList.remove("hidden");
    });
  });

  // BACK TO TOP
  const btnAtas = document.getElementById('btn-atas');
  if (btnAtas) {
    window.addEventListener('scroll', () => btnAtas.style.display = window.scrollY > 300 ? 'block' : 'none');
    btnAtas.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  // SALIN WA
  const btnSalin = document.querySelector("[data-copy-wa]");
  if (btnSalin) btnSalin.addEventListener("click", () => {
    navigator.clipboard.writeText(document.getElementById("nomorWA").textContent);
    const p = document.getElementById("pesanSalin");
    p.style.display = "inline";
    setTimeout(()=> p.style.display="none", 2000);
  });
});