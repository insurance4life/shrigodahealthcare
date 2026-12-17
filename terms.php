<?php
require_once __DIR__ . '/company.php';
$active_page = "";
$page_title = 'Terms & Conditions | Shrigoda Healthcare';
$page_description = 'The terms for using BeyondSure and BeyondSure+ by Shrigoda Healthcare: doctor consultations, medicines, lab tests, AI scans, dental, Mind Gym, wellness products and memberships.';
?>

<?php include "includes/header.php"; ?>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Legal</span>
    <h1>Terms &amp; Conditions</h1>
    <p>The terms for using BeyondSure, BeyondSure+ and our health services.</p>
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

      <h2>1. About these terms</h2>
      <p>These Terms &amp; Conditions ("Terms") are an agreement between you and <strong><?= company_e(COMPANY_LEGAL_NAME) ?></strong> ("Shrigoda Healthcare", "we", "us" or "our"), registered office <?= company_e(COMPANY_REGISTERED_OFFICE) ?>, corporate office <?= company_e(COMPANY_CORPORATE_OFFICE) ?>. They apply to <?= company_e(COMPANY_BRANDS) ?>, our website and mobile apps, and shrigodahealthcare.com (together, the "Platform").</p>
      <p>You accept these Terms when you tick the box to agree to them while signing up or booking. Our <a href="privacy.php">Privacy Policy</a>, <a href="refund.php">Refund &amp; Cancellation Policy</a>, <a href="communication.php">Communication Policy</a>, <a href="cookies.php">Cookie Policy</a> and <a href="disclaimer.php">Disclaimer</a> form part of these Terms.</p>

      <div style="background:#FEF2F2; border-left:4px solid #DC2626; border-radius:0 10px 10px 0; padding:18px 22px; margin:24px 0;">
        <p style="margin:0; font-weight:600; color:#991B1B;">Not for emergencies. If you or someone near you has a medical emergency, call 112 or go to the nearest hospital now. For a mental health crisis, call Tele-MANAS on 14416.</p>
      </div>

      <h2>2. Your account</h2>
      <ul>
        <li>You must be 18 or older and able to enter into a contract under Indian law.</li>
        <li>Give accurate details and keep them up to date. Keep your password and OTPs to yourself: you are responsible for what is done with your account.</li>
        <li>You may book for family members only if you are their parent or lawful guardian, or they have agreed. You confirm the details you give for them are accurate.</li>
        <li>Tell us straight away at <a href="mailto:<?= company_e(COMPANY_EMAIL) ?>"><?= company_e(COMPANY_EMAIL) ?></a> if you think someone else has used your account.</li>
      </ul>

      <h2>3. Our role</h2>
      <p>We run the Platform that connects you with independent doctors, diagnostic laboratories, pharmacies, dental clinics and other providers ("Providers"). We are not a hospital, clinic, laboratory or pharmacy, and we do not practise medicine.</p>
      <ul>
        <li>Each Provider is responsible for the service it gives you: the doctor for the medical advice and prescription, the lab for the test and report, the pharmacy for dispensing the medicines.</li>
        <li>We check that doctors listed on the Platform are registered medical practitioners, and show their qualifications and registration numbers on their profiles.</li>
        <li>We are responsible for the Platform: bookings, payments, your records, and helping you when something goes wrong.</li>
      </ul>

      <h2>4. Doctor consultations</h2>
      <ul>
        <li>Consultations are held by video, audio or chat under the Telemedicine Practice Guidelines, 2020. By booking, you agree to be consulted this way.</li>
        <li>The doctor decides whether your condition can be handled online, and may ask you to see a doctor in person or go for tests.</li>
        <li>Give the doctor complete and honest information. Join from a private place, on time, with a working camera and microphone.</li>
        <li>Prescriptions are issued by the doctor in line with the Guidelines. Some medicines, such as narcotic and psychotropic drugs and those in Schedule X, cannot be prescribed through teleconsultation.</li>
        <li>Do not record a consultation without the doctor's permission. We do not record consultations.</li>
        <li>Treat doctors and staff with respect. Abuse or misuse can lead to your account being suspended.</li>
      </ul>

      <h2>5. Medicines</h2>
      <ul>
        <li>Medicine orders are fulfilled by licensed pharmacies. Prescription medicines are supplied only against a valid prescription, which the pharmacist checks. The pharmacist may refuse or change an order if the prescription is unclear, invalid or unsafe.</li>
        <li>A medicine is substituted only with your agreement.</li>
        <li>Product images are for illustration. Check the medicine, its batch and expiry date when it is delivered.</li>
        <li>Delivery times are estimates and depend on stock and your location.</li>
      </ul>

      <h2>6. Lab tests</h2>
      <ul>
        <li>Tests are carried out by the partner laboratory you choose. Its staff collect samples at home or you visit its centre.</li>
        <li>Follow the preparation instructions, such as fasting, or the results may not be reliable.</li>
        <li>Reports are issued by the laboratory. Discuss your results with a doctor.</li>
      </ul>

      <h2>7. AI health scans</h2>
      <ul>
        <li>An AI health scan estimates wellness indicators from a short video taken with your phone or computer camera, run by our scan partner.</li>
        <li>Readings are estimates for general wellness. They are not a medical device reading or a diagnosis, and must not be used on their own to make medical decisions.</li>
        <li>Lighting, movement and your device affect the readings.</li>
      </ul>

      <h2>8. Dental services</h2>
      <ul>
        <li>Dental screening uses AI to read photos of your teeth. Results are indicative; a dentist decides on any treatment.</li>
        <li>Dental plans and clinic appointments are subject to the benefits and conditions shown when you buy or book them.</li>
      </ul>

      <h2>9. Mind Gym</h2>
      <p>Mind Gym offers wellness exercises and check-ins. It is not therapy, counselling or crisis care. If you are in distress or thinking of harming yourself, call Tele-MANAS on 14416 or 112 straight away.</p>

      <h2>10. Wellness products</h2>
      <ul>
        <li>Wellness products, including Ayurvedic and herbal products, are not a substitute for medical treatment. If you are pregnant, breastfeeding, taking medicines or have a health condition, ask a doctor before using them.</li>
        <li>Product descriptions come from their manufacturers. Read the label before use.</li>
      </ul>

      <h2>11. Memberships</h2>
      <ul>
        <li>A membership gives access to the benefits of its plan, as shown on the plan page when you buy it, for the period of that plan (for example, 3 or 12 months) from enrolment.</li>
        <li>Memberships do not renew automatically. We remind you before yours ends.</li>
        <li>Benefits are for the named member and the family members covered by the plan, and cannot be transferred or resold.</li>
        <li>A membership is not insurance. It gives access to services, not cover or claims.</li>
        <li>Services marked "Coming soon" are not part of your benefits until they launch.</li>
      </ul>

      <h2>12. Prices and payment</h2>
      <ul>
        <li>Prices are in Indian rupees and include applicable taxes unless shown otherwise. The amount you pay is shown before you pay.</li>
        <li>Payments are made through our payment gateway. We do not see or store your card, UPI or bank details.</li>
        <li>A payment link expires after the time shown on it. A booking is confirmed only once payment is received.</li>
        <li>We send a tax invoice or receipt for every payment.</li>
      </ul>

      <h2>13. Cancellations and refunds</h2>
      <p>How to cancel, what is refunded and how long it takes are set out in our <a href="refund.php">Refund &amp; Cancellation Policy</a>.</p>

      <h2>14. Using the Platform properly</h2>
      <p>You agree not to:</p>
      <ul>
        <li>use the Platform for anything unlawful, or for anyone without their permission;</li>
        <li>upload false information, or someone else's prescription or records;</li>
        <li>try to get into accounts or systems that are not yours, or disrupt the Platform;</li>
        <li>copy, scrape or resell content or services from the Platform;</li>
        <li>harass or abuse doctors, Providers or our staff.</li>
      </ul>

      <h2>15. Our content and brands</h2>
      <p>BeyondSure, BeyondSure+, our logos, software and content belong to <?= company_e(COMPANY_LEGAL_NAME) ?> or its licensors. You may use them only to use the Platform for yourself.</p>

      <h2>16. Liability</h2>
      <ul>
        <li>We take reasonable care in running the Platform, but cannot promise it will always be available or free of errors.</li>
        <li>We are not responsible for a Provider's medical advice, tests, products or services, but we will help you raise and resolve any complaint about them.</li>
        <li>Where the law allows, our liability for a service is limited to the amount you paid for that service.</li>
        <li>Nothing in these Terms limits any right you have under the Consumer Protection Act, 2019 or any liability that cannot be limited by law.</li>
      </ul>

      <h2>17. Suspending or closing an account</h2>
      <ul>
        <li>You can close your account from your profile or by writing to us. Records we must keep by law are kept as our <a href="privacy.php">Privacy Policy</a> explains.</li>
        <li>We may suspend or close an account that breaks these Terms, for example for fraud, abuse or misuse. Except where there is a risk to others or the law prevents it, we will tell you why and give you a chance to respond.</li>
      </ul>

      <h2>18. Changes to these terms</h2>
      <p>We may update these Terms. We publish the new version here with its date and, for significant changes, tell you in the app or by email beforehand. Where needed, we will ask you to agree again before the new Terms apply to you.</p>

      <h2>19. Complaints, law and courts</h2>
      <ul>
        <li>Raise any complaint with us first, as described in our <a href="grievance.php">Grievance Redressal Policy</a>.</li>
        <li>These Terms are governed by the laws of India. Subject to your rights as a consumer, the courts of Kolkata, West Bengal have jurisdiction.</li>
        <li>As a consumer you may also approach the National Consumer Helpline or a Consumer Commission.</li>
      </ul>

      <h2>20. Contact</h2>
      <p><?= company_e(COMPANY_LEGAL_NAME) ?><br>Registered office: <?= company_e(COMPANY_REGISTERED_OFFICE) ?><br>Corporate office: <?= company_e(COMPANY_CORPORATE_OFFICE) ?><br>Email: <a href="mailto:<?= company_e(COMPANY_EMAIL) ?>"><?= company_e(COMPANY_EMAIL) ?></a> &middot; Phone / WhatsApp: <?= company_e(COMPANY_PHONE) ?></p>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
