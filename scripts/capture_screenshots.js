const puppeteer = require('puppeteer-core');
const path = require('path');
const fs = require('fs');

const CHROME_PATH = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const BASE_URL = 'http://127.0.0.1:8000';
const OUT_DIR = path.resolve(__dirname, '../docs/screenshots');

if (!fs.existsSync(OUT_DIR)) {
  fs.mkdirSync(OUT_DIR, { recursive: true });
}

async function run() {
  console.log('Launching Chrome from:', CHROME_PATH);
  const browser = await puppeteer.launch({
    executablePath: CHROME_PATH,
    headless: 'new',
    args: ['--no-sandbox', '--disable-setuid-sandbox', '--hide-scrollbars']
  });

  const page = await browser.newPage();
  await page.setViewport({ width: 1440, height: 900 });

  async function snap(url, filename, options = {}) {
    console.log(`Capturing: ${filename} from ${url}`);
    await page.goto(url, { waitUntil: 'networkidle0', timeout: 15000 });
    if (options.waitSelector) {
      await page.waitForSelector(options.waitSelector, { timeout: 5000 }).catch(() => {});
    }
    if (options.before) {
      await options.before(page);
    }
    const filePath = path.join(OUT_DIR, filename);
    await page.screenshot({ path: filePath, fullPage: false });
    console.log(`Saved: ${filePath}`);
  }

  // ── 1. Public Pages ──────────────────────────────────────────
  await snap(`${BASE_URL}/`, '01_public_home.png');
  await snap(`${BASE_URL}/login`, '02_login_page.png');
  await snap(`${BASE_URL}/verify`, '20_public_verification_search.png');
  await snap(`${BASE_URL}/verify/CERT-2026-A1B2C3`, '21_certificate_verification_valid.png');
  await snap(`${BASE_URL}/verify/INVALID-9999-NOTFOUND`, '40_verify_cert_not_found.png');
  await snap(`${BASE_URL}/page-not-found-404`, '39_error_404_not_found.png');

  // ── 2. Admin Login & Pages ───────────────────────────────────
  console.log('Logging in as Admin...');
  await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle0' });
  await page.type('input[name="email"]', 'admin@certiarchive.test');
  await page.type('input[name="password"]', 'Admin@2026');
  await Promise.all([
    page.click('button[type="submit"]'),
    page.waitForNavigation({ waitUntil: 'networkidle0' })
  ]);

  await snap(`${BASE_URL}/admin/dashboard`, '03_admin_dashboard.png');
  await snap(`${BASE_URL}/admin/courses`, '04_courses_list.png');
  await snap(`${BASE_URL}/admin/courses/create`, '05_course_create.png');
  await snap(`${BASE_URL}/admin/courses/1`, '06_course_details.png');
  await snap(`${BASE_URL}/admin/participants`, '07_participants_list.png');
  await snap(`${BASE_URL}/admin/participants/create`, '08_participant_create.png');
  await snap(`${BASE_URL}/admin/participants/1`, '09_participant_details.png');
  await snap(`${BASE_URL}/admin/enrollments`, '10_enrollments_list.png');
  await snap(`${BASE_URL}/admin/enrollments/create`, '11_enrollment_create.png');
  await snap(`${BASE_URL}/admin/certificates`, '12_certificates_management.png');
  await snap(`${BASE_URL}/admin/logs`, '13_activity_logs.png');

  // Logout Admin
  await page.goto(`${BASE_URL}/logout`, { waitUntil: 'networkidle0' });

  // ── 3. Participant Login & Pages ─────────────────────────────
  console.log('Logging in as Participant...');
  await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle0' });
  await page.type('input[name="email"]', 'ahmed.rashidi@example.com');
  await page.type('input[name="password"]', 'Pass@2026');
  await Promise.all([
    page.click('button[type="submit"]'),
    page.waitForNavigation({ waitUntil: 'networkidle0' })
  ]);

  await snap(`${BASE_URL}/participant/dashboard`, '14_student_dashboard.png');
  await snap(`${BASE_URL}/participant/catalog`, '15_student_catalog.png');
  await snap(`${BASE_URL}/participant/courses`, '16_student_courses.png');
  await snap(`${BASE_URL}/participant/enrollments/1`, '17_student_enrollment_details.png');
  await snap(`${BASE_URL}/participant/profile`, '18_student_profile_edit.png');
  await snap(`${BASE_URL}/participant/certificates`, '19_student_certificates.png');

  // Test 403 Forbidden by participant trying to access admin
  await snap(`${BASE_URL}/admin/dashboard`, '38_error_403_forbidden.png');

  // ── 4. Mobile Responsiveness (Viewport 390x844) ───────────────
  console.log('Switching to mobile viewport...');
  await page.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });

  await snap(`${BASE_URL}/participant/dashboard`, '43_mobile_student_dashboard.png');
  await snap(`${BASE_URL}/verify`, '44_mobile_verification.png');

  // Admin on mobile
  await page.goto(`${BASE_URL}/logout`, { waitUntil: 'networkidle0' });
  await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle0' });
  await page.type('input[name="email"]', 'admin@certiarchive.test');
  await page.type('input[name="password"]', 'Admin@2026');
  await Promise.all([
    page.click('button[type="submit"]'),
    page.waitForNavigation({ waitUntil: 'networkidle0' })
  ]);
  // Open mobile drawer
  await page.goto(`${BASE_URL}/admin/dashboard`, { waitUntil: 'networkidle0' });
  const toggle = await page.$('#sidebarToggle');
  if (toggle) {
    await toggle.click();
    await new Promise(r => setTimeout(r, 400));
  }
  const mobileAdminPath = path.join(OUT_DIR, '42_mobile_admin_menu.png');
  await page.screenshot({ path: mobileAdminPath });
  console.log('Saved:', mobileAdminPath);

  await browser.close();
  console.log('All screenshots captured successfully!');
}

run().catch(err => {
  console.error('Error during screenshot capture:', err);
  process.exit(1);
});

