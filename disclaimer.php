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
        <p style="margin:0; color:#991B1B;">For emergency services Call 112 or go to the nearest hospital emergency department. For a mental health crisis, call Tele-MANAS on 14416.</p>
      </div>

      <p><strong><?= company_e(COMPANY_LEGAL_NAME) ?></strong> ("Company", "we", "our" or "us") operates <?= company_e(COMPANY_BRANDS) ?> ("BeyondSure"), a technology platform that facilitates access to healthcare, wellness, fitness, dental care, diagnostic, pharmacy and related services through a network of third-party service providers, partner organisations and vendors.</p>
      <p>By accessing or using our website, apps, plans, memberships or services, you acknowledge that you have read and understood this Disclaimer. It should be read together with our <a href="terms.php">Terms &amp; Conditions</a>, <a href="privacy.php">Privacy Policy</a>, <a href="refund.php">Refund &amp; Cancellation Policy</a> and the terms of the plan, membership or service you use.</p>
      <p><strong>Nothing in this Disclaimer excludes, restricts or limits any right you have, or any responsibility or liability we have, that cannot lawfully be excluded, restricted or limited under applicable Indian law, including the Consumer Protection Act, 2019 and the Consumer Protection (E-Commerce) Rules, 2020.</strong></p>

      <h2 id="our-role">1. Our role as a service facilitation platform</h2>
      <p>BeyondSure connects members and customers with third-party healthcare professionals, clinics, diagnostic laboratories, pharmacies, fitness centres, wellness providers and other service partners.</p>
      <p>Unless expressly stated otherwise, BeyondSure does not itself provide medical treatment, clinical consultations, diagnostic testing, pharmacy dispensing, fitness training, insurance underwriting or other professional services delivered by independent third-party providers.</p>
      <p>Each service provider is responsible for the professional services, treatment, advice, products, reports, facilities and fulfilment it provides, in accordance with applicable laws and its contractual obligations.</p>
      <p>BeyondSure's own role and responsibilities depend on the nature of the service, the applicable agreements, and relevant legal and regulatory requirements.</p>

      <h2 id="consultations">2. Doctor consultations</h2>
      <p>BeyondSure facilitates access to online consultations with registered medical practitioners and other qualified healthcare professionals, including psychologists, through its healthcare partners.</p>
      <p>All consultations, medical advice, diagnoses, prescriptions and treatment recommendations are provided by the consulting doctor or healthcare professional, who exercises independent professional judgment. BeyondSure does not itself diagnose medical conditions, prescribe medicines or provide medical treatment.</p>
      <p>Online consultations suit non-emergency conditions, follow-ups and second opinions. They have limitations compared with an in-person examination, and the doctor may advise an in-person visit, tests or hospital care.</p>
      <p><strong>Online consultations must not be used in a medical emergency.</strong> In an emergency, call 112 or go to the nearest hospital.</p>
      <p>Consultations are subject to applicable medical regulations, including the Telemedicine Practice Guidelines, professional standards and the policies of the healthcare provider.</p>

      <h2 id="dental">3. Dental360 and dental care</h2>
      <!-- LEGAL TO CONFIRM: whether Dental360 is an insurance-backed product or a service plan. Our dental partner issues a "policy" for each Dental360 plan. If it is insurance, name the insurer here and add the policy wording; if not, section 14 applies to it. -->
      <p>Through Dental360, BeyondSure facilitates access to cashless dental care at the partner clinics of its dental care partner, for the eligible services covered by the member's Dental360 plan.</p>
      <p>The services available depend on the benefits included in the plan, its exclusions and the wallet limit available at the time of treatment.</p>
      <p>All dental consultations, examinations, treatment recommendations, treatment decisions and procedures are determined and performed by the treating dentist at the partner clinic, who is responsible for the dental care provided. BeyondSure does not itself examine patients, diagnose dental conditions, prescribe dental treatment or perform dental procedures.</p>
      <p>Any treatment or service not covered by the plan, or above the available wallet limit, may need to be paid for by the member directly. Members should confirm what is covered, the limits that apply and any extra charges with the clinic before treatment begins.</p>

      <h2 id="lab-tests">4. Diagnostic and laboratory services</h2>
      <p>BeyondSure facilitates access to diagnostic tests, health check-up packages and sample collection through third-party diagnostic laboratories and their collection partners.</p>
      <p>Sample collection, testing, processing, analysis and reports are undertaken by the laboratory, which is responsible for the accuracy, quality, processing and delivery of its reports.</p>
      <p>Test availability, prices, collection areas, home collection and report timelines depend on the laboratory's policies and capacity.</p>
      <p>Reports are medical records for information and should be interpreted by a qualified doctor in the context of your medical history. BeyondSure does not itself conduct laboratory tests, analyse samples or provide diagnoses.</p>

      <h2 id="ai-scans">5. AI health scans and digital health tools</h2>
      <p>Some services use artificial intelligence, automated systems or third-party technology to give health-related readings, screening results or wellness insights, for example from a camera video or photographs.</p>
      <p><strong>These tools are not medical devices and are not intended to diagnose, treat, cure or prevent any disease.</strong> Their results are wellness information only.</p>
      <p>Results can be affected by the technology, device, camera, lighting, environment, the way the scan is taken and other factors. BeyondSure does not guarantee that they are accurate, complete or suitable for making medical decisions.</p>
      <p>The results are not a substitute for a medical examination, diagnosis, advice or treatment. Do not start, stop or change any treatment based on them; consult a qualified doctor or dentist.</p>

      <h2 id="mind-gym">6. Mind Gym</h2>
      <p>Mind Gym offers self-guided wellness exercises, such as breathing, relaxation and reflection activities, to support general wellbeing.</p>
      <p><strong>Mind Gym is not therapy, counselling, psychiatric care or a crisis service</strong>, and is not a substitute for diagnosis or treatment by a mental health professional. Consultations with a psychologist or psychiatrist are covered by section 2.</p>
      <p>If you are in crisis or thinking about harming yourself, call Tele-MANAS on 14416 or 112, or go to the nearest hospital.</p>

      <h2 id="memberships">7. Fitness memberships</h2>
      <p>BeyondSure facilitates access to gyms, fitness centres, group classes, yoga, sports facilities and online workouts through its fitness partners.</p>
      <p>All facilities, equipment, trainers, sessions and classes are operated and managed by the fitness partner, which is responsible for them in accordance with applicable laws and its contractual obligations.</p>
      <p>Participation is voluntary. Follow the safety instructions and rules of each facility. If you have a health condition, are pregnant, or are unsure whether an activity is safe for you, consult a doctor before taking part.</p>

      <h2 id="medicines">8. Medicine ordering and delivery</h2>
      <p>BeyondSure facilitates ordering of medicines from third-party licensed pharmacies and their delivery partners.</p>
      <p>Medicines are sold and dispensed by the licensed pharmacy, against a valid prescription wherever the law requires one. The pharmacy is responsible for the authenticity, quality, storage, dispensing, packaging and supply of the medicines, and issues the invoice for them.</p>
      <p>Availability, permitted substitutions, delivery charges, delivery times and delivery areas depend on the pharmacy and its delivery partner.</p>
      <p>BeyondSure does not manufacture, prescribe or dispense medicines. Take medicines only as prescribed, read the label and leaflet, and do not change or stop a prescribed medicine without your doctor's advice.</p>

      <h2 id="store">9. Wellness and health products</h2>
      <p>BeyondSure facilitates the sale of wellness and health-related products, including Ayurvedic and herbal products, from third-party manufacturers, sellers and distributors.</p>
      <p>Product descriptions, specifications, claims, ingredients, quality and packaging come from the manufacturer or seller, who is responsible for the products supplied, subject to applicable consumer protection and product safety laws.</p>
      <p>Wellness products support general wellbeing and are not a substitute for medical treatment. Read the label, ingredients, directions and warnings before use. If you are pregnant, breastfeeding, taking medicines or have a health condition, consult a doctor first.</p>

      <h2 id="other-services">10. Other services, where offered</h2>
      <p>Where BeyondSure offers access to vision and eye care, outpatient (OPD) or hospital services, or insurance products:</p>
      <ul>
        <li>Examinations, diagnoses, prescriptions, treatment and procedures are provided by the qualified professional or facility concerned, who is responsible for them.</li>
        <li>Spectacles, lenses and other products and services are subject to the plan's benefits, the provider's availability and its conditions.</li>
        <li>Insurance is underwritten and issued by an authorised insurer and sold through an authorised intermediary. The insurer decides cover and claims under its policy wording, which governs premiums, exclusions, waiting periods, limits and claims. BeyondSure does not underwrite insurance or decide or guarantee claims.</li>
      </ul>
      <p>These services are offered only where the relevant plan or page says so.</p>

      <h2 id="providers">11. Third-party service providers</h2>
      <p>BeyondSure works with third-party providers, including registered doctors and healthcare professionals, clinics and dental clinics, diagnostic laboratories, pharmacies and delivery partners, fitness centres, technology and payment partners, and other healthcare and wellness providers. They may deliver services through their own facilities, staff, technology and networks.</p>
      <p>Each provider is responsible for the services, products, professional advice, treatment, reports, facilities and fulfilment it provides, subject to applicable laws and its contractual obligations.</p>
      <p>BeyondSure does not guarantee the quality, accuracy, availability, safety, suitability or outcome of every service delivered by a third-party provider. This does not limit any responsibility BeyondSure has under applicable law.</p>

      <h2 id="benefits">12. Plan benefits, wallet limits and eligibility</h2>
      <p>Plans and memberships give access to the services they list, through participating providers. All benefits are subject to the plan's terms, eligibility, location, provider availability, usage limits and exclusions.</p>
      <p>Cashless services, where included, are available only for eligible services under the plan and up to the available wallet balance and usage limits. A wallet balance or benefit value shown is not cash, not an insurance sum insured, and not a right to reimbursement or payment.</p>
      <p>Services outside the plan, excluded by its terms or above the available limit may need to be paid for by the member. Benefits cannot be transferred unless the plan's terms allow it. We may verify eligibility and entitlements before arranging a service.</p>

      <h2 id="not-insurance">13. Plans and memberships are not insurance</h2>
      <p>Unless a product is expressly identified as an insurance policy issued by an authorised insurer, BeyondSure plans and memberships are service-access programmes:</p>
      <ul>
        <li>They are not health insurance or an insurance policy, and the fee paid is not a premium.</li>
        <li>They are not regulated by the Insurance Regulatory and Development Authority of India (IRDAI) as insurance.</li>
        <li>They do not provide reimbursement of medical expenses, hospitalisation cover or claim settlement.</li>
      </ul>
      <p>They complement health insurance and do not replace it. Read the plan's terms, and any policy documents, before buying.</p>

      <h2 id="coming-soon">14. Services marked "Coming soon"</h2>
      <p>Services marked "Coming soon" are not yet available and are not part of your benefits until they launch. Launch dates can change. When a service launches, it is provided as described in the plan's terms at that time.</p>

      <h2 id="availability">15. Service availability</h2>
      <p>Availability depends on location, partner coverage, provider hours, appointment slots, technical systems and eligibility, and a service available in one location may not be available in another.</p>
      <p>Services may be temporarily unavailable because of maintenance, technical issues, partner restrictions or circumstances beyond reasonable control. BeyondSure may add, change, replace or discontinue providers, services or partner networks, in line with its contractual commitments and the law.</p>

      <h2 id="pricing">16. Prices, payments, cancellations and refunds</h2>
      <p>Prices, fees, extra charges, booking conditions, payments, cancellations and refunds are governed by the plan or service terms and our <a href="refund.php">Refund &amp; Cancellation Policy</a>. A provider's own booking, rescheduling and cancellation rules may also apply.</p>
      <p>Check the price, charges and terms before you confirm a booking or purchase. Any amount payable for services outside your plan or above its limit is shown or told to you before the service, as the service's terms set out. Refunds are processed as those policies and the law require.</p>

      <h2 id="website">17. Website and app content</h2>
      <p>Content on our website and apps, including service descriptions, articles, wellness information, FAQs and offers, is for general information and is not medical advice.</p>
      <p>We take reasonable care to keep it accurate and current, but it may not always be complete or up to date. Prices, benefits, offers and partners can change. Check the important details and terms before relying on them.</p>

      <h2 id="external-links">18. External links and third-party platforms</h2>
      <p>Our website and apps may link to or integrate with other websites, apps, payment gateways and technology platforms. These are run by their owners under their own terms and privacy policies, and BeyondSure does not control their content, security, availability or practices. Read their terms and privacy policies before using them.</p>

      <h2 id="privacy">19. Privacy and personal information</h2>
      <p>We process personal information, including health information where needed, to register you, arrange services, take payments and support you. Where a provider delivers a service, we share with it only what is needed to deliver that service.</p>
      <p>We handle personal information in line with the Digital Personal Data Protection Act, 2023, the Information Technology Act, 2000 and the rules under them, and our <a href="privacy.php">Privacy Policy</a>, which sets out what we collect, how we use and share it, and your rights.</p>

      <h2 id="responsibilities">20. Outcomes and responsibilities</h2>
      <p>BeyondSure facilitates access to services through its platform and partner networks. It does not guarantee any particular medical outcome, treatment result, test result, fitness result, product performance or insurance claim decision.</p>
      <p>The professional and operational responsibilities of each provider remain subject to its obligations under applicable law and its agreements.</p>
      <p>Nothing in this Disclaimer excludes, restricts or limits any liability, consumer right, statutory obligation or responsibility that cannot lawfully be excluded, restricted or limited under applicable Indian law. Any limitation is to be read subject to consumer protection, healthcare and data protection laws.</p>

      <h2 id="force-majeure">21. Circumstances beyond reasonable control</h2>
      <p>Services may be interrupted or delayed by circumstances beyond reasonable control, including natural disasters, epidemics, government orders, internet or telecommunications failures, infrastructure failures, strikes or civil unrest. Any resulting change, interruption or delay is handled in line with our contractual obligations and the law.</p>

      <h2 id="changes">22. Changes to this Disclaimer</h2>
      <p>We may update this Disclaimer to reflect changes in our services, partners, technology or the law. The updated version is published on this page with its date. Please check this page from time to time.</p>

      <h2 id="contact">23. Contact and grievances</h2>
      <p>For questions about this Disclaimer or our services, contact us at <a href="mailto:<?= company_e(COMPANY_EMAIL) ?>"><?= company_e(COMPANY_EMAIL) ?></a> or <?= company_e(COMPANY_PHONE) ?>.</p>
      <p>To raise a complaint, write to our <?= company_e(GRIEVANCE_OFFICER_DESIGNATION) ?><?= GRIEVANCE_OFFICER_NAME !== '' ? ', '.company_e(GRIEVANCE_OFFICER_NAME).',' : '' ?> at <a href="mailto:<?= company_e(GRIEVANCE_OFFICER_EMAIL) ?>"><?= company_e(GRIEVANCE_OFFICER_EMAIL) ?></a> (<?= company_e(GRIEVANCE_HOURS) ?>). How complaints are handled is set out in our <a href="grievance.php">Grievance Redressal Policy</a>.</p>
      <p><?= company_e(COMPANY_LEGAL_NAME) ?>. Registered office: <?= company_e(COMPANY_REGISTERED_OFFICE) ?>.</p>

      <p><strong>Important:</strong> If this Disclaimer conflicts with applicable law or with the terms of your plan or service, the law and those terms prevail.</p>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
