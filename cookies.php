<?php
require_once __DIR__ . '/company.php';
$active_page = "";
$page_title = 'Cookie Policy | Shrigoda Healthcare';
$page_description = 'How Shrigoda Healthcare uses cookies and similar technologies on BeyondSure, BeyondSure+ and shrigodahealthcare.com, and how to control them.';
?>

<?php include "includes/header.php"; ?>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Legal</span>
    <h1>Cookie Policy</h1>
    <p>How we use cookies and similar technologies, and how to control them.</p>
  </div>
</section>

<!-- CONTENT -->
<section class="section">
  <div class="container">
    <div class="legal-content">
      <p class="last-updated">Last updated: <?= POLICIES_LAST_UPDATED !== '' ? company_e(POLICIES_LAST_UPDATED) : '[Date to be set on publishing]' ?></p>

      <?php if (POLICIES_DRAFT): ?>
      <div style="background:var(--amber-100); border-left:4px solid var(--amber-500); border-radius:0 10px 10px 0; padding:18px 22px; margin-bottom:36px;">
        <p style="font-size:0.875rem; color:#92400E; font-weight:600; margin:0;">Draft for legal review. Not yet in force. Set POLICIES_DRAFT to false in company.php when approved.</p>
      </div>
      <?php endif; ?>

      <h2>1. What cookies are</h2>
      <p>Cookies are small files a website stores in your browser. Similar technologies, such as your browser's local storage, keep small pieces of information on your device. This policy explains how <strong><?= company_e(COMPANY_LEGAL_NAME) ?></strong> uses them on <?= company_e(COMPANY_BRANDS) ?> and shrigodahealthcare.com.</p>

      <h2>2. Cookies we always need</h2>
      <p>These make the Platform work and keep it secure. They cannot be switched off.</p>
      <div class="table-responsive">
      <table class="table table-bordered align-top">
        <thead><tr><th>Cookie</th><th>What it does</th><th>How long</th></tr></thead>
        <tbody>
          <tr><td>Session cookie (<code>beyondsure-session</code>)</td><td>Keeps you signed in and remembers what you are doing from one page to the next</td><td>Until you sign out or it times out</td></tr>
          <tr><td>Security token (<code>XSRF-TOKEN</code>)</td><td>Makes sure forms are really sent by you</td><td>Until the session ends</td></tr>
          <tr><td>Remember me (<code>remember_web_…</code>)</td><td>Keeps you signed in, only if you tick "Remember me"</td><td>Until you sign out</td></tr>
        </tbody>
      </table>
      </div>

      <h2>3. Settings kept on your device</h2>
      <p>We keep your chosen location and your recent location searches in your browser's local storage, so we can show services near you, and your answer in our cookie banner, so we do not ask again on every visit. They stay on your device and are not cookies. You can clear them by clearing your browser's site data.</p>

      <h2>4. Analytics cookies, only if you accept</h2>
      <p>On our public pages (home page, doctor listings, wellness products, sign-in and sign-up) we use Google Analytics to understand how visitors use the site, for example which pages are visited and how people arrive. It sets cookies such as <code>_ga</code> and <code>_ga_…</code>, which give your browser a random identifier. Your IP address is shortened before it is stored.</p>
      <ul>
        <li>These cookies are set only if you accept them in our cookie banner. You can change your choice at any time.</li>
        <li>We never use Google Analytics on your account, health records, bookings, orders or payment pages.</li>
        <li>You can also stop Google Analytics on all websites with Google's opt-out browser add-on.</li>
      </ul>
      <p>We do not use advertising cookies.</p>

      <h2>5. Cookies set by others</h2>
      <p>Some features load services from other companies, which may set their own cookies under their own policies:</p>
      <ul>
        <li>our payment gateway (Razorpay), on the payment page;</li>
        <li>Google Maps, when you search for an address or view a map;</li>
        <li>our video consultation provider, during an online consultation;</li>
        <li>our AI health scan partner, on its scan page.</li>
      </ul>

      <h2>6. Mobile apps</h2>
      <p>Our apps do not use browser cookies. They use a notification token to send app notifications, which you can switch off in your phone's settings.</p>

      <h2>7. Controlling cookies</h2>
      <p>Your browser lets you block or delete cookies. If you block the cookies we always need, you will not be able to sign in or book. Blocking analytics cookies does not affect how the Platform works.</p>

      <h2>8. Changes and contact</h2>
      <p>We publish any change to this policy here with its date. For questions, write to <a href="mailto:<?= company_e(COMPANY_EMAIL) ?>"><?= company_e(COMPANY_EMAIL) ?></a> or see our <a href="privacy.php">Privacy Policy</a>.</p>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
