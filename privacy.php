<?php
require_once __DIR__ . '/company.php';
$active_page = "";
$page_title = 'Privacy Policy | Shrigoda Healthcare';
$page_description = 'How Shrigoda Healthcare collects, uses, shares and protects your personal and health information on BeyondSure and BeyondSure+.';
?>

<?php include "includes/header.php"; ?>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Legal</span>
    <h1>Privacy Policy</h1>
    <p>How we collect, use, share and protect your personal and health information.</p>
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

      <h2>1. Who we are</h2>
      <p>This Privacy Policy is issued by <strong><?= company_e(COMPANY_LEGAL_NAME) ?></strong> ("Shrigoda Healthcare", "we", "us" or "our"). We run <?= company_e(COMPANY_BRANDS) ?>, our website and mobile apps, and the website shrigodahealthcare.com (together, the "Platform"). Through the Platform you can consult doctors online, order medicines, book lab tests, take AI health scans, use dental services and Mind Gym, buy wellness products and buy memberships.</p>
      <ul>
        <li><strong>Registered office:</strong> <?= company_e(COMPANY_REGISTERED_OFFICE) ?></li>
        <li><strong>Corporate office:</strong> <?= company_e(COMPANY_CORPORATE_OFFICE) ?></li>
        <?php if (COMPANY_CIN !== ''): ?><li><strong>CIN:</strong> <?= company_e(COMPANY_CIN) ?></li><?php endif; ?>
        <?php if (COMPANY_GSTIN !== ''): ?><li><strong>GSTIN:</strong> <?= company_e(COMPANY_GSTIN) ?></li><?php endif; ?>
      </ul>
      <p>For the personal data described here we are the <strong>Data Fiduciary</strong> under the Digital Personal Data Protection Act, 2023 (the "DPDP Act"): we decide why and how it is used. This policy is our notice to you under the DPDP Act and the Digital Personal Data Protection Rules, 2025, and our privacy policy under the Information Technology Act, 2000 and the rules on sensitive personal data made under it.</p>

      <h2>2. The short version</h2>
      <ul>
        <li>We collect what we need to give you the service you ask for.</li>
        <li>Your health details go only to the doctor, lab, pharmacy or clinic handling your booking, and only what they need.</li>
        <li>We never sell your personal data, and never use your health details for advertising or to price insurance.</li>
        <li>Offers and promotional messages are sent only with your consent, separately for each channel, and you can switch them off at any time.</li>
        <li>You can see, correct and delete your data, withdraw consent, nominate someone to act for you, and complain to us and to the Data Protection Board of India.</li>
      </ul>

      <h2>3. What we collect and why</h2>
      <div class="table-responsive">
      <table class="table table-bordered align-top">
        <thead><tr><th>What</th><th>For example</th><th>Why we use it</th></tr></thead>
        <tbody>
          <tr><td><strong>Account details</strong></td><td>Name, mobile number, email, date of birth, gender, profile photo, password (stored only in scrambled form)</td><td>To create your account, sign you in, and identify you to the providers you book.</td></tr>
          <tr><td><strong>Family members you add</strong></td><td>Name, relationship, date of birth, gender, and health details you share for them</td><td>To book services for them and keep their records.</td></tr>
          <tr><td><strong>Health information</strong></td><td>Symptoms and medical history you share, consultation notes, prescriptions, lab bookings and reports, AI scan readings, dental screening images and results, Mind Gym check-ins and progress, medicines ordered</td><td>To provide the consultation, test, scan, order or programme you asked for, and to show you your own records.</td></tr>
          <tr><td><strong>Online consultations</strong></td><td>Live audio and video, chat messages during the consultation</td><td>To connect you with the doctor. We do not record consultations.</td></tr>
          <tr><td><strong>Addresses and location</strong></td><td>Saved addresses, delivery and sample-collection address, your device's location when you allow it</td><td>To show services near you, deliver orders and collect samples. Your device's location is read only when you choose to use it.</td></tr>
          <tr><td><strong>Payments</strong></td><td>Amount, order, payment status and the payment gateway's reference</td><td>To take payment, issue invoices and process refunds. Card, UPI and bank details are entered on our payment partner's page; we do not see or store them.</td></tr>
          <tr><td><strong>Device and usage</strong></td><td>IP address, device and browser type, app version, notification token, pages and features used, error logs</td><td>To keep the Platform secure, send app notifications, fix problems and improve the service.</td></tr>
          <tr><td><strong>Communications</strong></td><td>Messages to support, call notes, feedback and ratings, your communication choices</td><td>To help you, improve our services and respect your choices.</td></tr>
          <tr><td><strong>Membership enrolment</strong></td><td>If your employer or a partner bought your membership: your name, contact details and enrolment status</td><td>To activate your membership. We do not share your health details with them.</td></tr>
        </tbody>
      </table>
      </div>
      <p>Most of this comes from you. Some comes from the providers you use (a lab sends your report, a doctor writes your prescription, our AI scan partner sends your readings) or from the employer or partner who enrolled you.</p>
      <p>If you do not give information a service needs, for example an address for home sample collection, we may not be able to provide that service.</p>

      <h2>4. Your consent, and when we do not need it</h2>
      <p>We ask for your consent with a clear action, such as ticking a box when you sign up or book, or switching on a channel in your profile. We ask you to agree:</p>
      <ul>
        <li>to our <a href="terms.php">Terms &amp; Conditions</a> and this Privacy Policy, and to your health details being shared with the doctors, labs, pharmacies and clinics who handle your bookings;</li>
        <li>to be contacted about your bookings and orders by phone, SMS, email or WhatsApp, as described in our <a href="communication.php">Communication Policy</a>;</li>
        <li>if you wish, to receive offers and reminders, separately for each channel.</li>
      </ul>
      <p>We use personal data without consent only where the DPDP Act allows it, for example to respond to a medical emergency, to comply with a law or a court order, or to use information you gave us voluntarily for the purpose you gave it for.</p>
      <p>We keep a record of each consent: what you agreed to, which version, and when and where you agreed.</p>

      <h2>5. How we look after health information</h2>
      <ul>
        <li>It is shared only with the provider handling your booking, and only what they need for it.</li>
        <li>It is never sold, never used for advertising, and never shared with insurers, including companies in our group, unless you ask us to.</li>
        <li>Within our team, only the people who need it to help you can see it.</li>
        <li>Prescriptions carry a secure QR code so a pharmacist can check them. Report and download links we send you are unique to you and expire.</li>
      </ul>

      <h2>6. Who we share it with</h2>
      <div class="table-responsive">
      <table class="table table-bordered align-top">
        <thead><tr><th>Who</th><th>What they receive</th><th>Why</th></tr></thead>
        <tbody>
          <tr><td><strong>Doctors</strong> (independent registered medical practitioners)</td><td>Your details, the reason for the consultation, the history and earlier records you choose to share</td><td>To consult and prescribe</td></tr>
          <tr><td><strong>Diagnostic laboratories</strong> (the lab you choose at booking)</td><td>Name, age, gender, contact, collection address, tests booked</td><td>To collect samples, run the tests and send the report</td></tr>
          <tr><td><strong>Pharmacies</strong> (licensed pharmacies that fulfil your order) and their delivery partners</td><td>Name, contact, delivery address, medicines ordered, prescription</td><td>To check the prescription, dispense and deliver</td></tr>
          <tr><td><strong>Dental partners</strong> (our dental screening partner and partner clinics)</td><td>Name, contact, dental images, screening results, plan details</td><td>Dental screening, plans and appointments</td></tr>
          <tr><td><strong>AI health scan partner</strong></td><td>Name, age, gender and the details the scan needs. The scan runs on the partner's page using your camera; we receive only the readings, not the video.</td><td>To run the scan and prepare your report</td></tr>
          <tr><td><strong>Couriers</strong></td><td>Name, phone number, delivery address</td><td>To deliver wellness products</td></tr>
          <tr><td><strong>Payment gateway</strong> (Razorpay)</td><td>Amount, order reference, contact details</td><td>To take payments and make refunds</td></tr>
          <tr><td><strong>Service providers who work for us</strong>: cloud hosting, video consultation (100ms, Daily), email delivery, SMS and WhatsApp messaging, app notifications (Google Firebase), maps and address search (Google Maps Platform), website analytics (Google Analytics)</td><td>Only what each needs to do its job</td><td>To run the Platform. They act only on our instructions and may not use your data for themselves.</td></tr>
          <tr><td><strong>Your employer or the partner who enrolled you</strong></td><td>Enrolment and activation status only, never health details</td><td>To administer the membership</td></tr>
          <tr><td><strong>Government authorities, courts and regulators</strong></td><td>What the law requires</td><td>To meet legal obligations</td></tr>
          <tr><td><strong>A buyer or successor of our business</strong></td><td>The data needed to continue the service</td><td>If our business is merged or sold, under the same protections</td></tr>
        </tbody>
      </table>
      </div>
      <p>On request we will tell you the names of the organisations we have shared your personal data with (see section 10).</p>

      <h2>7. AI features</h2>
      <ul>
        <li><strong>AI health scans</strong> estimate wellness indicators from a short camera video. They are estimates, not a diagnosis.</li>
        <li><strong>Dental screening</strong> uses AI to read photos of your teeth. Results are indicative; a dentist decides on any treatment.</li>
        <li><strong>Mind Gym</strong> may show tips written with the help of an AI service. We send it only a mood word and activity counts, nothing that identifies you.</li>
        <li>Decisions about your medical care are made by doctors, never by AI alone.</li>
      </ul>

      <h2>8. Where your data is stored</h2>
      <p>Our systems are hosted in India. Some of the service providers listed above, such as email, video or analytics providers, may process data outside India. The DPDP Act allows this except to countries the Government of India restricts, and we use contracts that require those providers to protect your data.</p>

      <h2>9. How long we keep it</h2>
      <div class="table-responsive">
      <table class="table table-bordered align-top">
        <thead><tr><th>Data</th><th>How long</th></tr></thead>
        <tbody>
          <tr><td>Account and profile</td><td>While your account is open. When you close it, we delete it or make it anonymous, except for the records below.</td></tr>
          <tr><td>Consultation records, prescriptions and reports</td><td>For the period that medical record-keeping rules require, so that they are available to you, your doctor or a regulator.</td></tr>
          <tr><td>Invoices, payment and tax records</td><td>Eight years, as tax and company law require.</td></tr>
          <tr><td>Consent records and your communication choices</td><td>As long as we need to show what you agreed to. If you opt out, we keep a note of it so that we do not contact you again.</td></tr>
          <tr><td>Security and access logs</td><td>At least one year, as the DPDP Rules, 2025 require.</td></tr>
        </tbody>
      </table>
      </div>

      <h2>10. Your rights</h2>
      <p>Under the DPDP Act you can:</p>
      <ul>
        <li><strong>Know:</strong> get a summary of the personal data we hold about you, what we do with it, and who we have shared it with.</li>
        <li><strong>Correct and update:</strong> most details can be changed in your profile; for anything else, write to us.</li>
        <li><strong>Erase:</strong> ask us to delete data we no longer need. We keep only what the law requires, and tell you what we kept and why.</li>
        <li><strong>Withdraw consent</strong> as easily as you gave it. Offers and reminders: switch them off in Profile &rsaquo; Privacy and communication. Health-data sharing or the Terms: close your account from your profile or, if you have consultation records, write to us. Withdrawing does not affect what was done before, and we may no longer be able to provide services that depend on it.</li>
        <li><strong>Nominate</strong> a person to exercise these rights for you if you die or become unable to.</li>
        <li><strong>Complain</strong> to our Grievance Officer and, if you are not satisfied, to the Data Protection Board of India.</li>
      </ul>
      <p>To use any of these rights, email <a href="mailto:<?= company_e(COMPANY_EMAIL) ?>"><?= company_e(COMPANY_EMAIL) ?></a> with the subject "Privacy request", from your registered email address or quoting your registered mobile number. We may need to confirm your identity first. We reply as soon as we can, and always within the time the DPDP Rules allow (at most 90 days).</p>
      <p>You also have duties under the DPDP Act: give us accurate information, do not pretend to be someone else, and do not make false complaints.</p>

      <h2>11. Children and family members</h2>
      <ul>
        <li>You must be 18 or older to open an account.</li>
        <li>We hold a child's data only when a parent or lawful guardian adds them, and that parent or guardian gives consent for them. We use it only to provide the health service asked for. We do not track children, monitor their behaviour or show them targeted advertising.</li>
        <li>Add an adult family member only if they have agreed. They can contact us directly to use their own rights.</li>
      </ul>

      <h2>12. Security</h2>
      <ul>
        <li>Data travels encrypted (HTTPS). Passwords are stored only in scrambled form, and sign-in is verified by OTP.</li>
        <li>Medical documents are stored privately and opened only through links that expire.</li>
        <li>Payments are handled on a PCI-DSS compliant payment gateway.</li>
        <li>Only staff who need data to help you can see it.</li>
      </ul>
      <p>If a personal data breach happens, we will inform the people affected and the Data Protection Board of India as the DPDP Act and Rules require: what happened, its likely effect, what we are doing about it, and what you can do.</p>

      <h2>13. Cookies</h2>
      <p>How we use cookies and similar technologies is explained in our <a href="cookies.php">Cookie Policy</a>.</p>

      <h2>14. Messages we send</h2>
      <p>Which messages we send, on which channels, and how to stop offers and reminders is explained in our <a href="communication.php">Communication Policy</a>.</p>

      <h2>15. Changes to this policy</h2>
      <p>When we change this policy we publish the new version here with its date. For significant changes we tell you in the app or by email beforehand and, where the law requires it, ask for your consent again before the change applies to you.</p>

      <h2>16. Contact and Grievance Officer</h2>
      <ul>
        <li><strong>Name:</strong> <?= GRIEVANCE_OFFICER_NAME !== '' ? company_e(GRIEVANCE_OFFICER_NAME) : '[To be named before publishing]' ?></li>
        <li><strong>Designation:</strong> <?= company_e(GRIEVANCE_OFFICER_DESIGNATION) ?></li>
        <li><strong>Email:</strong> <a href="mailto:<?= company_e(GRIEVANCE_OFFICER_EMAIL) ?>"><?= company_e(GRIEVANCE_OFFICER_EMAIL) ?></a></li>
        <li><strong>Phone:</strong> <?= company_e(COMPANY_PHONE) ?></li>
        <li><strong>Address:</strong> <?= company_e(COMPANY_LEGAL_NAME) ?>, <?= company_e(COMPANY_CORPORATE_OFFICE) ?></li>
        <li><strong>Hours:</strong> <?= company_e(GRIEVANCE_HOURS) ?></li>
      </ul>
      <p>How complaints are handled, and the timelines, are set out in our <a href="grievance.php">Grievance Redressal Policy</a>.</p>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
