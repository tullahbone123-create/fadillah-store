/**
 * Script Interaksi UI — FADILLAH STORE
 * Lokasi: public/js/app.js
 */

document.addEventListener('DOMContentLoaded', function () {
  // 1. Toggle tampil / sembunyikan kata sandi
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targetId = btn.getAttribute('data-toggle-password');
      var input = document.getElementById(targetId);
      var icon = btn.querySelector('i');
      if (!input) return;

      if (input.type === 'password') {
        input.type = 'text';
        if (icon) {
          icon.classList.remove('bi-eye');
          icon.classList.add('bi-eye-slash');
        }
        btn.setAttribute('aria-label', 'Sembunyikan kata sandi');
      } else {
        input.type = 'password';
        if (icon) {
          icon.classList.remove('bi-eye-slash');
          icon.classList.add('bi-eye');
        }
        btn.setAttribute('aria-label', 'Tampilkan kata sandi');
      }
    });
  });

  // 2. Loading state saat form dikirim (mencegah klik ganda)
  document.querySelectorAll('form[data-loading-form]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var submitBtn = form.querySelector('[data-loading-btn]');
      if (!submitBtn) return;

      var loadingText = submitBtn.getAttribute('data-loading-text') || 'Memproses...';
      submitBtn.disabled = true;
      submitBtn.innerHTML =
        '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
        loadingText;
    });
  });

  // 3. Animasi klik & simpan posisi scroll sidebar antar perpindahan halaman
  var sidebar = document.querySelector('.fs-sidebar');
  if (sidebar) {
    try {
      var savedScroll = sessionStorage.getItem('fs_sidebar_scroll');
      if (savedScroll !== null) {
        sidebar.scrollTop = parseInt(savedScroll, 10) || 0;
      }
    } catch (e) {}

    sidebar.querySelectorAll('.fs-nav-link').forEach(function (link) {
      link.addEventListener('click', function () {
        link.classList.add('is-navigating');
        try {
          sessionStorage.setItem('fs_sidebar_scroll', String(sidebar.scrollTop));
        } catch (e) {}
      });
    });
  }
});
