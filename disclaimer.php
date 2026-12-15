<?php
require_once __DIR__ . '/company.php';
$active_page = "";
$page_title = 'Disclaimer | Shrigoda Healthcare';
$page_description = 'Important notices about the nature and limits of the health services offered by Shrigoda Healthcare on BeyondSure and BeyondSure+.';
?>

<?php include "includes/header.php"; ?>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Legal</span>
    <h1>Disclaimer</h1>
    <p>Important notices about what our services are, and what they are not.</p>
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

      <div style="background:#FEF2F2; border-left:4px solid #DC2626; border-radius:0 10px 10px 0; padding:18px 22px; margin-bottom:32px;">
        <h3 style="margin-top:0; color:#991B1B;">Medical emergency</h3>
        <p style="margin:0; color:#991B1B;">Do not use our services in an emergency. Call 112 or go to the nearest hospital emergency department now. For a mental health crisis, call Tele-MANAS on 14416.</p>
      </div>

      <h2>1. We are a platform, not a healthcare provider</h2>
      <p><strong><?= company_e(COMPANY_LEGAL_NAME) ?></strong> runs <?= company_e(COMPANY_BRANDS) ?>, a platform that connects you with independent registered doctors, diagnostic laboratories, licensed pharmacies, dental clinics and other providers. We are not a hospital, clinic, laboratory or pharmacy, and we do not practise medicine. Medical advice and prescriptions come from the doctor you consult; tests and reports from the laboratory; medicines from the pharmacy.</p>

      <h2>2. Online consultations</h2>
      <p>Online consultations suit non-emergency conditions, follow-ups, second opinions and general health advice. They do not replace a physical examination where one is needed, and the doctor may ask you to see someone in person or have tests.</p>

      <h2>3. AI health scans and dental screening</h2>
      <p>AI health scan readings are wellness estimates made from a camera video. Dental screening results come from AI analysis of photos. Neither is a medical device reading or a diagnosis. Do not start, stop or change any treatment based on them alone; speak to a doctor or dentist.</p>

      <h2>4. Lab reports</h2>
      <p>Reports are issued by the laboratory that ran the tests. Reference ranges and interpretation vary; discuss your results with a doctor.</p>

      <h2>5. Mind Gym</h2>
      <p>Mind Gym offers wellness exercises. It is not therapy, counselling or a crisis service.</p>

      <h2>6. Wellness products</h2>
      <p>Wellness products, including Ayurvedic and herbal products, support general wellbeing and are not a substitute for medical treatment. Product information and claims come from the manufacturer. If you are pregnant, breastfeeding, taking medicines or have a health condition, ask a doctor before use.</p>

      <h2>7. Memberships are not insurance</h2>
      <ul>
        <li>A membership is not an insurance policy, and the fee is not a premium.</li>
        <li>Memberships are not regulated by the Insurance Regulatory and Development Authority of India (IRDAI) or covered by the Insurance Act, 1938.</li>
        <li>A membership gives access to services. There is no claims process and no financial cover.</li>
      </ul>
      <p>Memberships complement health insurance; they do not replace it. For insurance, speak to a licensed insurance adviser.</p>

      <h2>8. Services marked "Coming soon"</h2>
      <p>Services marked "Coming soon" are not yet available and are not part of your benefits until they launch. Launch dates can change. When a service launches, eligible members get it as described in their plan, at no extra charge for the current membership year.</p>

      <h2>9. Website content</h2>
      <p>Health information on our website and apps is for general information only and is not medical advice. We keep it accurate and up to date, but you should always seek a doctor's advice about your own health.</p>

      <h2>10. Links to other websites</h2>
      <p>Links to other websites are for convenience. We are not responsible for their content or privacy practices.</p>

      <h2>11. Contact</h2>
      <p>Questions about this Disclaimer: <a href="mailto:<?= company_e(COMPANY_EMAIL) ?>"><?= company_e(COMPANY_EMAIL) ?></a>.</p>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
