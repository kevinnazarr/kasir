document.getElementById('foto').addEventListener('change', function (e) {
  const file = e.target.files[0];
  const preview = document.getElementById('file-preview');

  if (file) {
    if (file.size > 2 * 1024 * 1024) {
      alert('Ukuran file terlalu besar. Maksimal 2MB.');
      this.value = '';
      preview.innerHTML = '';
      return;
    }

    const reader = new FileReader();
    reader.onload = function (e) {
      preview.innerHTML = `
            <div class="preview-image">
              <img src="${e.target.result}" alt="Preview">
              <span>${file.name}</span>
            </div>
          `;
    }
    reader.readAsDataURL(file);
  } else {
    preview.innerHTML = '';
  }
});