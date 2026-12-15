<?php
$active_page = "membership";
$page_title = "Membership Plans — Silver, Gold & Platinum | Shrigoda Healthcare";
$page_description = "Compare our Silver, Gold, and Platinum annual health memberships. Transparent benefits, no surprise billing. Choose the plan that fits your life.";
$page_scripts = <<<'SCRIPTS'
<script>
function toggleAgent(yes) {
    document.getElementById('agentCodeGroup').style.display = yes ? 'block' : 'none';
    document.getElementById('agentYes').classList.toggle('active', yes);
    document.getElementById('agentNo').classList.toggle('active', !yes);
  }

  function handleSubmit() {
    alert('Thank you! A health advisor will reach out within 24 hours.\n\nFor faster response, WhatsApp us directly.');
  }
</script>
SCRIPTS;
?>

<?php include "includes/header.php"; ?>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <h1>Simple Plans. Transparent Benefits. No Surprises.</h1>
    <p>Choose an annual membership that fits your life. Compare our plans below — and if you're not sure, just talk to us.</p>
  </div>
</section>

<!-- PLANS CARDS -->
<section class="section">
  <div class="container">
    <div class="plans-grid">
      <!-- SILVER -->
      <div class="plan-card">
        <div class="plan-name">Silver</div>
        <div class="plan-tagline">For individuals starting their wellness journey.</div>
        <div class="plan-price">
          <div class="plan-price-label">ANNUAL MEMBERSHIP — INDIVIDUAL</div>
          <div style="font-size:1rem; font-weight:700; color:var(--slate-700); margin-top:4px;">Enquire for Pricing</div>
        </div>
        <div style="font-size:0.78rem; color:var(--slate-500); margin-bottom:16px; padding:10px 14px; background:var(--slate-50); border-radius:8px; line-height:1.55;">You're a young professional or individual who wants 24/7 doctor access and the habit of regular fitness — without overcommitting. Silver gets you started with the essentials.</div>
        <ul class="plan-features">
          <li><span class="feat-check">✓</span> Teleconsultation — Unlimited (GP)</li>
          <li><span class="feat-check">✓</span> Fitness Network Access</li>
          <li><span class="feat-check">✓</span> Preventive Health Advisory</li>
          <li><span class="feat-check">✓</span> 24/7 Doctor Availability</li>
          <li><span class="feat-check">✓</span> Digital Prescriptions</li>
          <li><span class="feat-dash">—</span> Priority Doctor Queue</li>
          <li><span class="feat-dash">—</span> OPD Network Access</li>
          <li><span class="feat-dash">—</span> Lab Test Benefits</li>
          <li><span class="feat-dash">—</span> Medicine Delivery</li>
          <li><span class="feat-dash">—</span> Mental Wellness</li>
          <li><span class="feat-dash">—</span> Dental &amp; Vision</li>
          <li><span class="feat-dash">—</span> Dedicated Health Manager</li>
        </ul>
        <a href="#enquiry-form" class="btn btn-outline" style="width:100%; justify-content:center;">Get Silver</a>
      </div>

      <!-- GOLD -->
      <div class="plan-card popular">
        <div class="popular-badge">⭐ Most Popular</div>
        <div class="plan-name" style="color:var(--teal-700);">Gold</div>
        <div class="plan-tagline">For individuals and couples who want complete coverage.</div>
        <div class="plan-price" style="background:rgba(20,184,160,.1);">
          <div class="plan-price-label">ANNUAL MEMBERSHIP — INDIVIDUAL / COUPLE</div>
          <div style="font-size:1rem; font-weight:700; color:var(--teal-700); margin-top:4px;">Enquire for Pricing</div>
        </div>
        <div style="font-size:0.78rem; color:var(--slate-600); margin-bottom:16px; padding:10px 14px; background:rgba(20,184,160,.06); border-radius:8px; line-height:1.55;">You or your partner want more complete coverage. Gold adds OPD access, lab test benefits, and priority doctor queuing — everything you need as your health requirements grow. Our most popular plan.</div>
        <ul class="plan-features">
          <li><span class="feat-check">✓</span> Everything in Silver</li>
          <li><span class="feat-check">✓</span> Teleconsultation — Unlimited (GP + Specialists)</li>
          <li><span class="feat-check">✓</span> 24/7 + Priority Doctor Queue</li>
          <li><span class="feat-check">✓</span> Fitness Network (Family)</li>
          <li><span class="feat-check">✓</span> OPD Network Access <em style="font-size:0.72rem; color:var(--slate-400);">(coming soon)</em></li>
          <li><span class="feat-check">✓</span> Lab Test Benefits <em style="font-size:0.72rem; color:var(--slate-400);">(coming soon)</em></li>
          <li><span class="feat-dash">—</span> Medicine Delivery</li>
          <li><span class="feat-dash">—</span> Mental Wellness</li>
          <li><span class="feat-dash">—</span> Dental &amp; Vision</li>
          <li><span class="feat-dash">—</span> Dedicated Health Manager</li>
        </ul>
        <a href="#enquiry-form" class="btn btn-primary" style="width:100%; justify-content:center;">Get Gold</a>
      </div>

      <!-- PLATINUM -->
      <div class="plan-card">
        <div class="plan-name">Platinum</div>
        <div class="plan-tagline">For families who want the best of preventive and curative care.</div>
        <div class="plan-price">
          <div class="plan-price-label">ANNUAL MEMBERSHIP — FAMILY (UP TO 4)</div>
          <div style="font-size:1rem; font-weight:700; color:var(--slate-700); margin-top:4px;">Enquire for Pricing</div>
        </div>
        <div style="font-size:0.78rem; color:var(--slate-500); margin-bottom:16px; padding:10px 14px; background:var(--slate-50); border-radius:8px; line-height:1.55;">Your family deserves the complete picture. Platinum covers everyone with consultations, fitness, OPD, labs, medicines, mental wellness, dental, and vision — plus a dedicated health manager.</div>
        <ul class="plan-features">
          <li><span class="feat-check">✓</span> Everything in Gold</li>
          <li><span class="feat-check">✓</span> Teleconsultation — All Specialties Unlimited</li>
          <li><span class="feat-check">✓</span> 24/7 + Dedicated Line</li>
          <li><span class="feat-check">✓</span> OPD Network + Annual Panel</li>
          <li><span class="feat-check">✓</span> Lab Tests + Annual Health Panel <em style="font-size:0.72rem; color:var(--slate-400);">(soon)</em></li>
          <li><span class="feat-check">✓</span> Medicine Delivery <em style="font-size:0.72rem; color:var(--slate-400);">(coming soon)</em></li>
          <li><span class="feat-check">✓</span> Mental Wellness <em style="font-size:0.72rem; color:var(--slate-400);">(coming soon)</em></li>
          <li><span class="feat-check">✓</span> Dental &amp; Vision <em style="font-size:0.72rem; color:var(--slate-400);">(coming soon)</em></li>
          <li><span class="feat-check">✓</span> Dedicated Health Manager</li>
        </ul>
        <a href="#enquiry-form" class="btn btn-outline" style="width:100%; justify-content:center; margin-bottom:10px;">Get Platinum</a>
        <a href="https://wa.me/<?= company_e(COMPANY_WHATSAPP) ?>" target="_blank" class="btn btn-whatsapp btn-sm" style="width:100%; justify-content:center;">💬 Talk to Us First</a>
      </div>
    </div>
  </div>
</section>

<!-- COMPARISON TABLE -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header text-center" style="margin-bottom:32px;">
      <span class="eyebrow">Full Comparison</span>
      <h2>See Every Feature Side by Side</h2>
    </div>
    <div class="plan-table-wrap">
      <table class="plan-table">
        <thead>
          <tr>
            <th style="width:35%;">Feature</th>
            <th>Silver</th>
            <th class="popular-col">Gold ⭐ Most Popular</th>
            <th>Platinum</th>
          </tr>
        </thead>
        <tbody>
          <tr><td><strong>Best For</strong></td><td>Individual</td><td class="popular-col">Individual / Couple</td><td>Family (up to 4)</td></tr>
          <tr><td><strong>Teleconsultation</strong></td><td>Unlimited (GP)</td><td class="popular-col">Unlimited (GP + Specialists)</td><td>Unlimited (All Specialties)</td></tr>
          <tr><td><strong>Doctor Availability</strong></td><td>24/7</td><td class="popular-col">24/7 + Priority Queue</td><td>24/7 + Dedicated Line</td></tr>
          <tr><td><strong>Digital Prescriptions</strong></td><td><span class="check-yes">✓</span></td><td class="popular-col"><span class="check-yes">✓</span></td><td><span class="check-yes">✓</span></td></tr>
          <tr><td><strong>Fitness Network Access</strong></td><td><span class="check-yes">✓</span></td><td class="popular-col"><span class="check-yes">✓</span></td><td><span class="check-yes">✓</span> (Family)</td></tr>
          <tr><td><strong>Preventive Health Advisory</strong></td><td><span class="check-yes">✓</span></td><td class="popular-col"><span class="check-yes">✓</span></td><td><span class="check-yes">✓</span></td></tr>
          <tr><td><strong>OPD Network</strong> <em style="font-size:0.75rem;">(Coming Soon)</em></td><td><span class="check-no">—</span></td><td class="popular-col"><span class="check-yes">✓</span></td><td><span class="check-yes">✓</span></td></tr>
          <tr><td><strong>Lab Test Benefits</strong> <em style="font-size:0.75rem;">(Coming Soon)</em></td><td><span class="check-no">—</span></td><td class="popular-col"><span class="check-yes">✓</span></td><td><span class="check-yes">✓</span> + Annual Panel</td></tr>
          <tr><td><strong>Medicine Delivery</strong> <em style="font-size:0.75rem;">(Coming Soon)</em></td><td><span class="check-no">—</span></td><td class="popular-col"><span class="check-no">—</span></td><td><span class="check-yes">✓</span></td></tr>
          <tr><td><strong>Mental Wellness</strong> <em style="font-size:0.75rem;">(Coming Soon)</em></td><td><span class="check-no">—</span></td><td class="popular-col"><span class="check-no">—</span></td><td><span class="check-yes">✓</span></td></tr>
          <tr><td><strong>Dental &amp; Vision</strong> <em style="font-size:0.75rem;">(Coming Soon)</em></td><td><span class="check-no">—</span></td><td class="popular-col"><span class="check-no">—</span></td><td><span class="check-yes">✓</span></td></tr>
          <tr><td><strong>Dedicated Health Manager</strong></td><td><span class="check-no">—</span></td><td class="popular-col"><span class="check-no">—</span></td><td><span class="check-yes">✓</span></td></tr>
          <tr>
            <td><strong>Annual Price</strong></td>
            <td><a href="#enquiry-form" class="btn btn-outline btn-sm">Get Silver</a></td>
            <td class="popular-col"><a href="#enquiry-form" class="btn btn-primary btn-sm">Get Gold</a></td>
            <td><a href="#enquiry-form" class="btn btn-outline btn-sm">Get Platinum</a></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ENQUIRY FORM -->
<section class="section" id="enquiry-form">
  <div class="container">
    <div style="display:grid; grid-template-columns:1fr 1.4fr; gap:60px; align-items:start;" class="partner-benefits tab-repo">
      <div>
        <span class="eyebrow">Get in Touch</span>
        <h2>Not Sure Which Plan Is Right? Let's Talk.</h2>
        <p style="margin-top:16px; margin-bottom:24px;">Fill in your details and a health advisor will reach out within 24 hours to help you choose the right plan for your needs and budget.</p>
        <div style="background:var(--teal-50); border-radius:12px; padding:24px; border:1px solid var(--teal-100);">
          <h4 style="font-size:0.9rem; color:var(--teal-700); margin-bottom:14px;">Prefer WhatsApp?</h4>
          <a href="https://wa.me/<?= company_e(COMPANY_WHATSAPP) ?>" target="_blank" class="btn btn-whatsapp" style="width:100%; justify-content:center;">💬 Chat with Us Directly →</a>
        </div>
      </div>
      <div class="form-card">
        <h3 style="margin-bottom:24px; font-size:1.2rem;">Request a Callback</h3>
        <div class="form-row">
          <div class="form-group">
            <label>Full Name *</label>
            <input type="text" placeholder="Your full name" required />
          </div>
          <div class="form-group">
            <label>Mobile Number *</label>
            <input type="tel" placeholder="+91 XXXXX XXXXX" required />
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" placeholder="you@email.com" />
          </div>
          <div class="form-group">
            <label>City</label>
            <select>
              <option value="">Select your city</option>
              <option>Mumbai</option>
              <option>Bengaluru</option>
              <option>Delhi</option>
              <option>Pune</option>
              <option>Other</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label>Plan Interest</label>
          <select>
            <option value="">Which plan interests you?</option>
            <option>Silver</option>
            <option>Gold</option>
            <option>Platinum</option>
            <option>Not Sure</option>
          </select>
        </div>
        <div class="form-group">
          <label>Referred by an agent?</label>
          <div class="toggle-group">
            <button class="toggle-btn" id="agentYes" type="button" onclick="toggleAgent(true)">Yes</button>
            <button class="toggle-btn active" id="agentNo" type="button" onclick="toggleAgent(false)">No</button>
          </div>
        </div>
        <div class="form-group" id="agentCodeGroup" style="display:none;">
          <label>Agent Code</label>
          <input type="text" placeholder="Enter your agent's code" />
        </div>
        <button type="button" onclick="handleSubmit()" class="btn btn-primary btn-lg" style="width:100%; justify-content:center;">Request a Callback</button>
        <p style="font-size:0.78rem; color:var(--slate-400); text-align:center; margin-top:12px;">We'll reach out within 24 hours. Your details are safe with us.</p>
      </div>
    </div>
  </div>
</section>

<section class="cta-banner">
  <div class="container" style="position:relative;z-index:1;">
    <h2>Your Healthiest Year Starts Today.</h2>
    <p>Join thousands of members who've made the shift from reactive to proactive health.</p>
    <div class="cta-buttons">
      <a href="#enquiry-form" class="btn btn-white btn-lg">Choose My Plan →</a>
      <a href="partner.php" class="btn btn-outline btn-lg join_now" style="color:white; border-color:rgba(255,255,255,.5);">Become a Partner →</a>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
