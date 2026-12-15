<?php
require_once __DIR__ . '/company.php';
$active_page = "";
$page_title = 'Communication Policy | Shrigoda Healthcare';
$page_description = 'Which messages Shrigoda Healthcare sends on BeyondSure and BeyondSure+, on which channels, and how to stop offers and reminders.';
?>

<?php include "includes/header.php"; ?>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Legal</span>
    <h1>Communication Policy</h1>
    <p>Which messages we send, on which channels, and how to stop offers and reminders.</p>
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

      <h2>1. About this policy</h2>
      <p>This policy explains how <strong><?= company_e(COMPANY_LEGAL_NAME) ?></strong> ("Shrigoda Healthcare", "we" or "us") contacts you through <?= company_e(COMPANY_BRANDS) ?>. Read it with our <a href="privacy.php">Privacy Policy</a>.</p>

      <h2>2. Messages that are part of the service</h2>
      <p>When you use a service, we send the messages needed to deliver it:</p>
      <ul>
        <li>one-time passwords (OTPs) and account and security notices;</li>
        <li>booking confirmations, payment links, receipts and invoices;</li>
        <li>reminders before a consultation, sample collection or appointment;</li>
        <li>updates from doctors, labs and pharmacies, such as a doctor joining, a report being ready or a prescription being issued;</li>
        <li>order updates: packed, shipped, out for delivery, delivered, cancelled or refunded;</li>
        <li>replies to your questions and complaints.</li>
      </ul>
      <p>You agree to these when you tick the box to be contacted about your bookings and orders. While you use a service you cannot switch them off, because they are how the service reaches you. We keep health details out of the message text: reports and prescriptions are sent as secure links that are unique to you and expire.</p>

      <h2>3. Offers and reminders, only with your consent</h2>
      <p>With your consent we may also send:</p>
      <ul>
        <li>offers and news about our services;</li>
        <li>health and wellness tips;</li>
        <li>reminders about items left in your cart or a payment you did not complete.</li>
      </ul>
      <p>You choose separately for each channel: WhatsApp, SMS, email and app notifications. You can turn each on or off at any time in <strong>Profile &rsaquo; Privacy and communication</strong>.</p>

      <h2>4. Channels and who sends them</h2>
      <ul>
        <li><strong>SMS:</strong> from sender IDs and message templates registered under the TRAI regulations.</li>
        <li><strong>WhatsApp:</strong> from our verified BeyondSure business account.</li>
        <li><strong>Email:</strong> from our own email addresses.</li>
        <li><strong>App notifications:</strong> you can also turn these off in your phone's settings.</li>
        <li><strong>Phone calls:</strong> our team may call about a booking or order you made, for example to confirm an address for sample collection.</li>
      </ul>

      <h2>5. When we send them</h2>
      <p>We do not send offers or reminders between 9 pm and 9 am. Updates about something happening now, such as a delivery or a consultation about to start, are sent when they happen.</p>

      <h2>6. Do Not Disturb (DND)</h2>
      <p>Messages that are part of a service you asked for may reach you even if your number is registered on the National Customer Preference Register (DND), as the TRAI regulations allow. Promotional messages are sent to a DND-registered number only with your explicit consent, recorded as TRAI requires.</p>

      <h2>7. How to stop offers and reminders</h2>
      <ul>
        <li>Switch off the channel in <strong>Profile &rsaquo; Privacy and communication</strong>. This applies straight away.</li>
        <li>Use the unsubscribe link in any promotional email.</li>
        <li>Or write to <a href="mailto:<?= company_e(COMPANY_EMAIL) ?>"><?= company_e(COMPANY_EMAIL) ?></a> or WhatsApp us on <?= company_e(COMPANY_PHONE) ?>. We apply requests sent this way within 2 working days.</li>
      </ul>
      <p>Stopping offers does not stop messages that are part of a service you are using.</p>

      <h2>8. Record of your choices</h2>
      <p>We keep a record of each choice you make: which channel, what you agreed to or withdrew, and when and where. This lets us respect your choices and show that we did.</p>

      <h2>9. Stay safe from fraud</h2>
      <ul>
        <li>We never ask for your OTP, password, card PIN or CVV by phone, SMS, email or WhatsApp.</li>
        <li>We never ask you to pay into a personal bank account or UPI ID. Payment links come only from our Platform and our payment gateway.</li>
        <li>If a message claiming to be from us looks wrong, do not act on it. Tell us at <a href="mailto:<?= company_e(COMPANY_EMAIL) ?>"><?= company_e(COMPANY_EMAIL) ?></a>.</li>
      </ul>

      <h2>10. Complaints</h2>
      <p>If you received a message you did not agree to, or we did not respect your choice, raise it under our <a href="grievance.php">Grievance Redressal Policy</a>.</p>

      <h2>11. Changes</h2>
      <p>We publish any change to this policy here with its date, and tell you in advance about significant changes.</p>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
