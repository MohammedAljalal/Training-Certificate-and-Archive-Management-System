<?php
// app/Views/public/home.php
$title = 'Home — CertiArchive';
ob_start();
?>
<div style="text-align:center;padding:2rem 0 3rem">
  <div style="display:inline-flex;align-items:center;gap:.5rem;background:rgba(56, 189, 248, 0.12);color:var(--primary);border:1px solid rgba(56, 189, 248, 0.25);padding:.35rem .9rem;border-radius:20px;font-size:.8125rem;font-weight:600;margin-bottom:1.5rem">
    <span>University of Tabuk — CIT1303 Advanced Web Technology</span>
  </div>
  <h1 style="font-size:2.5rem;font-weight:800;color:var(--text-bright);line-height:1.2;margin-bottom:1rem;letter-spacing:-.02em">
    Training Certificate Management<br>&amp; Archive System
  </h1>
  <p class="text-muted" style="font-size:1.1rem;max-width:640px;margin:0 auto 2rem;line-height:1.7">
    A secure, enterprise-grade institutional platform for training course delivery, participant tracking, digital certificate generation with PDF issuance, and instant public credential verification.
  </p>
  <div class="d-flex gap-3 justify-center" style="justify-content:center;flex-wrap:wrap">
    <a href="<?= base_url('verify') ?>" class="btn btn-secondary btn-lg" style="gap:.5rem">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      Verify a Certificate
    </a>
    <a href="<?= base_url('login') ?>" class="btn btn-primary btn-lg" style="gap:.5rem">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
      Portal Login
    </a>
  </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:1.5rem;margin-top:1.5rem">
  <div class="card" style="padding:1.5rem">
    <div class="stat-icon icon-primary" style="margin-bottom:1rem">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
    </div>
    <h3 style="font-size:1.1rem;margin-bottom:.5rem">Course Management</h3>
    <p class="text-muted" style="font-size:.875rem">Full curriculum lifecycle administration: course codes, schedules, enrollment capacities, and completion workflows.</p>
  </div>

  <div class="card" style="padding:1.5rem">
    <div class="stat-icon icon-secondary" style="margin-bottom:1rem">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    </div>
    <h3 style="font-size:1.1rem;margin-bottom:.5rem">Participant Directory</h3>
    <p class="text-muted" style="font-size:.875rem">Comprehensive participant profiles with institutional affiliation, multi-course enrollment tracking, and audit logging.</p>
  </div>

  <div class="card" style="padding:1.5rem">
    <div class="stat-icon icon-info" style="margin-bottom:1rem">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
    </div>
    <h3 style="font-size:1.1rem;margin-bottom:.5rem">PDF Certificate Generation</h3>
    <p class="text-muted" style="font-size:.875rem">Automated high-resolution Dompdf certificate generation in A4 landscape format with unique cryptographic identifiers.</p>
  </div>

  <div class="card" style="padding:1.5rem">
    <div class="stat-icon icon-success" style="margin-bottom:1rem">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
    </div>
    <h3 style="font-size:1.1rem;margin-bottom:.5rem">Archive &amp; Revocation</h3>
    <p class="text-muted" style="font-size:.875rem">Dedicated archive with complete historical integrity and transparent online revocation tracking.</p>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/public.php'; ?>
