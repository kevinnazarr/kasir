function showNotif(message, type = 'success') {
  const notif = document.getElementById('notif');
  notif.innerText = message;
  notif.className = 'notif ' + (type === 'error' ? 'error' : '');
  notif.style.display = 'block';
  setTimeout(() => {
    notif.style.display = 'none';
  }, 2000);
}

function tambahKeranjang(id_produk) {
  fetch(`../function/keranjang/proses_tambah_keranjang.php?id_produk=${id_produk}`)
    .then(res => res.json())
    .then(data => {
      if (data.status === 'success') {
        showNotif(data.message, 'success');
      } else {
        showNotif(data.message, 'error');
      }
    })
    .catch(err => {
      showNotif('Terjadi kesalahan!', 'error');
      console.error(err);
    });
}

