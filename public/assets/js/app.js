// app.js — CertiArchive Frontend

// Sidebar toggle
(function () {
  const toggle  = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');

  function openSidebar() {
    if (!sidebar) return;
    sidebar.classList.add('open');
    overlay && overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeSidebar() {
    if (!sidebar) return;
    sidebar.classList.remove('open');
    overlay && overlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  toggle  && toggle.addEventListener('click', openSidebar);
  overlay && overlay.addEventListener('click', closeSidebar);

  // ESC key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeSidebar();
  });
})();

// Auto-dismiss alerts
(function () {
  const alerts = document.querySelectorAll('.alert[data-auto-dismiss]');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity .4s';
      alert.style.opacity    = '0';
      setTimeout(() => alert.remove(), 400);
    }, 4500);
  });
})();

// Confirm delete / destructive modals
(function () {
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-confirm]');
    if (!btn) return;
    const msg = btn.getAttribute('data-confirm') || 'Are you sure?';
    if (!confirm(msg)) e.preventDefault();
  });
})();

// Modal open/close
(function () {
  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-modal]');
    if (trigger) {
      const modalId = trigger.getAttribute('data-modal');
      const modal   = document.getElementById(modalId);
      if (modal) modal.classList.add('active');
    }
    const closeBtn = e.target.closest('[data-modal-close]');
    if (closeBtn) {
      const overlay = closeBtn.closest('.modal-overlay');
      if (overlay) overlay.classList.remove('active');
    }
    // Click on overlay backdrop
    if (e.target.classList.contains('modal-overlay')) {
      e.target.classList.remove('active');
    }
  });
})();

// Active sidebar link highlight
(function () {
  const links    = document.querySelectorAll('.sidebar-nav a');
  const current  = window.location.pathname;
  links.forEach(link => {
    if (link.getAttribute('href') === current ||
        (link.getAttribute('href') !== '/' && current.startsWith(link.getAttribute('href')))) {
      link.classList.add('active');
    }
  });
})();
