document.addEventListener('DOMContentLoaded', function () {
  const inputBayar = document.getElementById('bayar');
  const previewBayar = document.getElementById('preview-bayar');
  const previewKembalian = document.getElementById('preview-kembalian');
  const totalHidden = document.getElementById('total-hidden');

  if (!inputBayar || !previewBayar || !previewKembalian || !totalHidden) return;

  const total = parseInt(totalHidden.value, 10) || 0;

  inputBayar.addEventListener('input', function () {
    const bayar = parseInt(this.value, 10) || 0;
    const kembalian = bayar - total;

    previewBayar.textContent = 'Rp' + bayar.toLocaleString('id-ID');
    previewKembalian.textContent = 'Rp' + (kembalian > 0 ? kembalian.toLocaleString('id-ID') : '0');

    previewKembalian.style.color = kembalian < 0 ? '#e74c3c' : '#27ae60';
  });
});
