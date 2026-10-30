function bukaModal(){
  let modal = document.getElementById("modalHapus");
  modal.style.display = "flex";
}
function tutupModal(){
  document.getElementById("modalHapus").style.display = "none";
}
function hapusYa(){
  alert("Produk berhasil dihapus!");
  tutupModal();
}
function bukaFAQ(id){
  let j = document.getElementById(id);
  if(j.style.display=="none" || j.style.display==""){ j.style.display="block"; } else { j.style.display="none"; }
}