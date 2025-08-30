// assets/js/main.js

// Animasi "reveal" (muncul dengan efek fade-up) menggunakan IntersectionObserver
const revealEls = document.querySelectorAll('.reveal');
if ('IntersectionObserver' in window) {
  const io = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add('fade-up');
    });
  }, { threshold: .2 });
  revealEls.forEach(el => io.observe(el));
} else {
  // Jika browser tidak mendukung IntersectionObserver
  revealEls.forEach(el => el.classList.add('fade-up'));
}

// Penanganan form kontak dengan validasi sisi-klien (client-side) + pengiriman via Axios
const contactForm = document.getElementById('contactForm');
if (contactForm) {
  contactForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const submitBtn = contactForm.querySelector('button[type="submit"]');
    submitBtn.disabled = true;

    const formData = new FormData(contactForm);
    // Validasi sederhana di sisi-klien
    const name = formData.get('name')?.trim();
    const email = formData.get('email')?.trim();
    const subject = formData.get('subject')?.trim();
    const message = formData.get('message')?.trim();
    if (!name || !email || !subject || !message) {
      showToast('error', 'Harap lengkapi semua kolom!');
      submitBtn.disabled = false;
      return;
    }
    // Validasi format email sederhana
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      showToast('error', 'Format email tidak valid.');
      submitBtn.disabled = false;
      return;
    }

    try {
      const res = await axios.post(`${BASE_PATH}/php/contact_process.php`, formData, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });
      if (res.data && res.data.success) {
        showToast('success', res.data.message || 'Pesan berhasil dikirim.');
        contactForm.reset();
      } else {
        showToast('error', res.data?.message || 'Terjadi kesalahan.');
      }
    } catch (err) {
      showToast('error', err?.response?.data?.message || 'Gagal mengirim data.');
    } finally {
      submitBtn.disabled = false;
    }
  });
}

// Fungsi menampilkan notifikasi (toast) sederhana mirip Bootstrap
function showToast(type, message) {
  let container = document.querySelector('.toast-container');
  if (!container) {
    container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
  }
  const toast = document.createElement('div');
  toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} shadow`;
  toast.textContent = message;
  container.appendChild(toast);
  setTimeout(() => toast.remove(), 3500);
}
