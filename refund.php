<?php
require_once __DIR__ . '/company.php';
$active_page = "";
$page_title = 'Refund & Cancellation Policy | Shrigoda Healthcare';
$page_description = 'How to cancel consultations, lab tests, medicine and wellness orders, AI scan packages, dental plans and memberships with Shrigoda Healthcare, and how refunds are paid.';
?>

<?php include "includes/header.php"; ?>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Legal</span>
    <h1>Refund &amp; Cancellation Policy</h1>
    <p>How to cancel, what is refunded, and how long refunds take.</p>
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

      <h2>1. How refunds work</h2>
      <ul>
        <li>Refunds go back to the payment method you paid with.</li>
        <li>Every refund request is first checked by our finance team. Once it is approved, the refund takes 3 to 7 working days to reach you. Your bank may take a little longer to show it.</li>
        <li>When you cancel, we confirm that your refund request has been received, and update you once our team has checked it.</li>
        <li>Packages and plans that you got free (for example, with a free coupon or at no cost) and packages or plans that last one day cannot be cancelled, as nothing was paid for them or they are used straight away.</li>
        <li>If a payment fails but money leaves your account, or you are charged twice, the extra amount is refunded in full.</li>
        <li>We tell you the refund amount before you cancel, and confirm by message when the refund is initiated.</li>
        <li>We do not charge a cancellation fee unless one was shown to you before you paid.</li>
      </ul>

      <h2>2. Doctor consultations</h2>
      <ul>
        <li>You can cancel from My Orders at any time before the consultation starts. You get a full refund.</li>
        <li>You can reschedule up to 2 hours before the start time.</li>
        <li>If the doctor cancels or does not join, you can choose a free rebooking or a full refund.</li>
        <li>If you do not join a consultation you booked, it is not refunded.</li>
        <li>A completed consultation is not refunded. If a technical problem on our side stopped it from happening, we rebook it free or refund you in full.</li>
      </ul>

      <h2>3. Lab tests</h2>
      <ul>
        <li>You can cancel a booking, or any test in it, until the sample is collected. You get a full refund for what you cancel.</li>
        <li>Once the sample has been collected, the booking cannot be cancelled.</li>
        <li>If the lab cancels or cannot collect the sample, you can choose a new slot or a full refund.</li>
        <li>If a sample cannot be tested, for example because it was damaged, the lab collects a fresh sample free or we refund that test.</li>
      </ul>

      <h2>4. Medicines</h2>
      <ul>
        <li>You can cancel an order until it is packed. You get a full refund.</li>
        <li>If an item is not available, or the pharmacist cannot supply it against your prescription, we refund that item.</li>
        <li>For safety, medicines cannot be returned once delivered, unless they are wrong, damaged, leaking, tampered with or expired. Tell us within 48 hours of delivery with photos, and we will replace them or refund you.</li>
      </ul>

      <h2>5. Wellness products</h2>
      <ul>
        <li>You can cancel an order until it is shipped. You get a full refund.</li>
        <li>If a product arrives damaged, defective or wrong, tell us within 48 hours of delivery with photos, keeping the product unopened. We replace it or refund you, including delivery charges.</li>
        <li>For hygiene reasons, opened products cannot be returned.</li>
      </ul>

      <h2>6. AI health scan packages</h2>
      <ul>
        <li>You can cancel a package from My Orders within 3 days of buying it, while it is still valid and before any scan has been started on it. You get a full refund of what you paid.</li>
        <li>Once a scan has been started (a scan link has been created), the package cannot be cancelled or refunded.</li>
        <li>A cancelled package stops straight away and cannot be used.</li>
        <li>If a scan cannot be completed because of a problem on our or our partner's side, it is not counted and you can take it again.</li>
      </ul>

      <h2>7. Dental plans and appointments</h2>
      <ul>
        <li>Dental plans: you can cancel from My Orders within 3 days of buying, if no benefit has been used and no clinic visit is booked. You get a full refund of what you paid. If a visit is booked, cancel the visit first. After 3 days, a plan is not refunded.</li>
        <li>A cancelled plan stops straight away, and its wallet can no longer be used.</li>
        <li>Dental clinic appointments can be cancelled before the appointment time for a full refund.</li>
      </ul>

      <h2>8. Memberships</h2>
      <ul>
        <li>Memberships are delivered by our partners. To cancel, send us a request with your membership details. A cancellation and any refund depend on the partner's approval, and on the membership not having been activated or used with the partner.</li>
        <li>Once the partner approves, our finance team checks the refund and you are told the amount before it is sent.</li>
        <li>Memberships do not renew automatically, so nothing needs to be cancelled to let one end. We remind you before it ends.</li>
        <li>You can move to a different plan when you renew.</li>
        <li>If your membership came through an employer or partner, the same terms apply, unless your employer's agreement with us says otherwise. Contact us directly rather than through the partner.</li>
      </ul>

      <h2>9. How to cancel or ask for a refund</h2>
      <ul>
        <li>Cancel from <strong>My Orders</strong> in the app or website, where the option is shown.</li>
        <li>Or write to <a href="mailto:<?= company_e(COMPANY_EMAIL) ?>"><?= company_e(COMPANY_EMAIL) ?></a>, or WhatsApp us on <?= company_e(COMPANY_PHONE) ?>, with your order or booking number.</li>
      </ul>

      <h2>10. Exceptional circumstances</h2>
      <p>In exceptional situations, such as a bereavement or serious illness that prevented you from using a service, we consider requests case by case. Contact us with supporting documents.</p>

      <h2>11. Not satisfied?</h2>
      <p>If you are unhappy with a refund decision, raise it under our <a href="grievance.php">Grievance Redressal Policy</a>.</p>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
