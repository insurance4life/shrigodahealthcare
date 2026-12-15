<?php
require_once __DIR__ . '/company.php';
$active_page = "";
$page_title = 'Grievance Redressal Policy | Shrigoda Healthcare';
$page_description = 'How to raise a complaint with Shrigoda Healthcare about BeyondSure and BeyondSure+, our Grievance Officer, timelines, and where else you can go.';
?>

<?php include "includes/header.php"; ?>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Legal</span>
    <h1>Grievance Redressal Policy</h1>
    <p>How to raise a complaint, who handles it, and how quickly.</p>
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

      <h2>1. Our commitment</h2>
      <p><strong><?= company_e(COMPANY_LEGAL_NAME) ?></strong> wants to put things right when they go wrong. This policy explains how to raise a complaint about <?= company_e(COMPANY_BRANDS) ?>: a booking, an order, a refund, a message you received, or how we handled your personal data.</p>

      <h2>2. How to raise a complaint</h2>
      <ul>
        <li><strong>Email:</strong> <a href="mailto:<?= company_e(COMPANY_EMAIL) ?>"><?= company_e(COMPANY_EMAIL) ?></a></li>
        <li><strong>Phone / WhatsApp:</strong> <?= company_e(COMPANY_PHONE) ?></li>
        <li><strong>Post:</strong> Grievance Officer, <?= company_e(COMPANY_LEGAL_NAME) ?>, <?= company_e(COMPANY_CORPORATE_OFFICE) ?></li>
      </ul>
      <p>Please include your name, registered mobile number, your order or booking number if there is one, what happened, and what you would like us to do. Attach photos or documents if they help.</p>

      <h2>3. Grievance Officer</h2>
      <ul>
        <li><strong>Name:</strong> <?= GRIEVANCE_OFFICER_NAME !== '' ? company_e(GRIEVANCE_OFFICER_NAME) : '[To be named before publishing]' ?></li>
        <li><strong>Designation:</strong> <?= company_e(GRIEVANCE_OFFICER_DESIGNATION) ?></li>
        <li><strong>Email:</strong> <a href="mailto:<?= company_e(GRIEVANCE_OFFICER_EMAIL) ?>"><?= company_e(GRIEVANCE_OFFICER_EMAIL) ?></a></li>
        <li><strong>Phone:</strong> <?= company_e(COMPANY_PHONE) ?></li>
        <li><strong>Address:</strong> <?= company_e(COMPANY_LEGAL_NAME) ?>, <?= company_e(COMPANY_CORPORATE_OFFICE) ?></li>
        <li><strong>Hours:</strong> <?= company_e(GRIEVANCE_HOURS) ?></li>
      </ul>

      <h2>4. Timelines</h2>
      <ul>
        <li>We acknowledge your complaint within <strong>48 hours</strong>, with a reference number.</li>
        <li>We aim to resolve it within <strong>15 days</strong>, and always within <strong>one month</strong> of receiving it.</li>
        <li>Requests about your personal data (access, correction, erasure, nomination, withdrawing consent) are answered within the time the Digital Personal Data Protection Rules, 2025 allow, and at most <strong>90 days</strong>.</li>
        <li>If we need more information from you, we ask straight away; the time starts again when we receive it.</li>
      </ul>

      <h2>5. Complaints about a doctor, lab or pharmacy</h2>
      <p>Raise complaints about a Provider's service with us in the same way. We take them up with the Provider and keep you informed until they are resolved.</p>

      <h2>6. If you are not satisfied</h2>
      <p>If you are unhappy with our reply, write back asking for your complaint to be reviewed by our senior management. You can also go to:</p>
      <ul>
        <li><strong>Data Protection Board of India</strong>, for complaints about your personal data, after using our process first.</li>
        <li><strong>National Consumer Helpline</strong>: call 1915 or visit consumerhelpline.gov.in.</li>
        <li><strong>Consumer Commission</strong>: file online through e-Daakhil (edaakhil.nic.in).</li>
        <li><strong>State Medical Council</strong>, for complaints about a doctor's professional conduct.</li>
        <li><strong>State Drugs Control Department</strong>, for complaints about the quality of a medicine.</li>
      </ul>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
