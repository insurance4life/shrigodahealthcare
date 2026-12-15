<?php
require_once __DIR__ . '/company.php';
$active_page = "partner";
$page_title = "Partner With Shrigoda Healthcare | Agents, POSPs, NBFCs & Fintechs";
$page_description = "Become a Shrigoda Healthcare distribution partner. Earn recurring income while offering your clients a high-value daily-use wellness product.";
$wa_number = company_e(COMPANY_WHATSAPP);
$page_scripts = <<<SCRIPTS
<script>
$('#submitPartner').on('click', function(e) {
    e.preventDefault();
    const btn = $(this);
    btn.text('Submitting…').prop('disabled', true);
    setTimeout(function() {
      btn.closest('.form-card').html(`
        <div style="text-align:center; padding:40px 20px;">
          <div style="font-size:3rem; margin-bottom:16px;">🎉</div>
          <h3 style="color:var(--teal-700); margin-bottom:12px;">Application Received!</h3>
          <p style="color:var(--slate-600); margin-bottom:20px;">Our partnerships team will reach out within 48 hours. In the meantime, feel free to WhatsApp us directly.</p>
          <a href="https://wa.me/{$wa_number}" target="_blank" class="btn btn-whatsapp">💬 WhatsApp Us Now</a>
        </div>
      `);
    }, 1200);
  });

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.style.opacity='1'; e.target.style.transform='translateY(0)'; }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.partner-type-card').forEach(el => {
    el.style.opacity='0'; el.style.transform='translateY(24px)';
    el.style.transition='opacity 0.5s ease, transform 0.5s ease';
    observer.observe(el);
  });
</script>
SCRIPTS;
?>

<?php include "includes/header.php"; ?>

<!-- PAGE HERO -->
<section class="page-hero" style="text-align:left; padding: 72px 0 60px;">
  <div class="container">
    <div>
      <span class="eyebrow">For Agents, POSPs, NBFCs & Fintechs</span>
      <h1 style="margin-top:12px; margin-bottom:20px;">Distribute Something Your Customers Will Actually Use Every Day.</h1>
      <p style="font-size:1.1rem; color:var(--slate-600); line-height:1.75; margin-bottom:32px; max-width:none;">Insurance protects against events. Shrigoda Healthcare improves daily life. When you add our membership to your product portfolio, you're not just selling another policy — you're strengthening the relationship you have with every single customer.</p>
      <a href="#register" class="btn btn-primary btn-lg">Register as a Partner &nbsp;→</a>
    </div>
  </div>
</section>

<!-- THE PARTNERSHIP CASE -->
<section class="section section-alt">
  <div class="container">
    <div class="tab-repo" style="display:grid; grid-template-columns:1fr 1fr; gap:64px; align-items:center;">
      <div>
        <span class="eyebrow">The Business Case</span>
        <h2 style="margin-bottom:24px;">Why Your Customers Need This (And Why It's Good for Your Business)</h2>
        <p style="margin-bottom:20px;">Consider what a typical customer interaction looks like today: they buy insurance once a year, receive a policy document, and then you don't hear from them until renewal. One touchpoint. One chance to add value.</p>
        <p style="margin-bottom:20px;">With Shrigoda Healthcare in your portfolio, that changes. A health membership is used every month — sometimes every week. That means more touchpoints, stronger relationships, and dramatically higher retention.</p>
        <p style="margin-bottom:0;">Every time your customer books a teleconsultation or visits a gym using their membership, they're reminded that you recommended this to them. That's the kind of recall that builds trust and drives referrals.</p>
      </div>
      <div>
        <div style="display:grid; gap:16px;">
          <div style="background:var(--white); border-radius:14px; padding:28px 24px; border:1px solid var(--slate-200); display:flex; gap:18px; align-items:flex-start;">
            <div style="width:52px;height:52px;background:var(--teal-50);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0;">📅</div>
            <div>
              <div style="font-size:1rem; font-weight:700; color:var(--slate-800); margin-bottom:6px;">Insurance: 1 touchpoint/year</div>
              <div style="font-size:0.875rem; color:var(--slate-500);">Policy document at purchase. Nothing until renewal.</div>
            </div>
          </div>
          <div style="background:linear-gradient(135deg,var(--teal-600),var(--teal-700)); border-radius:14px; padding:28px 24px; display:flex; gap:18px; align-items:flex-start;">
            <div style="width:52px;height:52px;background:rgba(255,255,255);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0;">📲</div>
            <div>
              <div style="font-size:1rem; font-weight:700; color:white; margin-bottom:6px;">Shrigoda Healthcare: 12–52 touchpoints/year</div>
              <div style="font-size:0.875rem; color:rgba(255,255,255,.8);">Every consultation, every gym visit — they remember you recommended this.</div>
            </div>
          </div>
          <div style="background:var(--white); border-radius:14px; padding:28px 24px; border:1px solid var(--slate-200); display:flex; gap:18px; align-items:flex-start;">
            <div style="width:52px;height:52px;background:#dff4ff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0;">🔄</div>
            <div>
              <div style="font-size:1rem; font-weight:700; color:var(--slate-800); margin-bottom:6px;">Result: Stronger retention & more referrals</div>
              <div style="font-size:0.875rem; color:var(--slate-500);">Trust built week by week, not transaction by transaction.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PARTNER BENEFITS -->
<section class="section">
  <div class="container">
    <div class="section-header text-center">
      <span class="eyebrow">Partner Advantages</span>
      <h2>What You Get as a Shrigoda Healthcare Partner</h2>
    </div>
    <div class="tab-repo" style="display:grid; grid-template-columns:repeat(2,1fr); gap:10px;">

      <!-- Revenue -->
      <div style="background:var(--white); border:1px solid var(--slate-200); border-radius:var(--card-radius); padding:16px 28px;">
        <div style="display:flex; align-items:center; gap:14px; margin-bottom:22px;">
          <div style="width:48px;height:48px;background:var(--teal-50);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">💰</div>
          <h3 style="margin:0; font-size:1.1rem;">Revenue &amp; Earnings</h3>
        </div>
        <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:12px;">
          <li style="display:flex; align-items:flex-start; gap:10px; font-size:0.875rem; color:var(--slate-600); padding-bottom:12px; border-bottom:1px solid var(--slate-100);">
            <span style="color:var(--teal-600); font-weight:800; flex-shrink:0; margin-top:1px;">✓</span>
            Attractive commission on every membership you distribute
          </li>
          <li style="display:flex; align-items:flex-start; gap:10px; font-size:0.875rem; color:var(--slate-600); padding-bottom:12px; border-bottom:1px solid var(--slate-100);">
            <span style="color:var(--teal-600); font-weight:800; flex-shrink:0; margin-top:1px;">✓</span>
            Commission paid on both new enrolments and annual renewals
          </li>
          <li style="display:flex; align-items:flex-start; gap:10px; font-size:0.875rem; color:var(--slate-600);">
            <span style="color:var(--teal-600); font-weight:800; flex-shrink:0; margin-top:1px;">✓</span>
            Volume bonuses for high-performing partners
          </li>
        </ul>
      </div>

      <!-- Business Tools -->
      <div style="background:var(--white); border:1px solid var(--slate-200); border-radius:var(--card-radius); padding:16px 28px;">
        <div style="display:flex; align-items:center; gap:14px; margin-bottom:22px;">
          <div style="width:48px;height:48px;background:var(--teal-50);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">🛠️</div>
          <h3 style="margin:0; font-size:1.1rem;">Business Tools</h3>
        </div>
        <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:12px;">
          <li style="display:flex; align-items:flex-start; gap:10px; font-size:0.875rem; color:var(--slate-600); padding-bottom:12px; border-bottom:1px solid var(--slate-100);">
            <span style="color:var(--teal-600); font-weight:800; flex-shrink:0; margin-top:1px;">✓</span>
            Dedicated partner dashboard to track enrolments, commission, and renewals
          </li>
          <li style="display:flex; align-items:flex-start; gap:10px; font-size:0.875rem; color:var(--slate-600); padding-bottom:12px; border-bottom:1px solid var(--slate-100);">
            <span style="color:var(--teal-600); font-weight:800; flex-shrink:0; margin-top:1px;">✓</span>
            Unique partner code for attribution of every sale
          </li>
          <li style="display:flex; align-items:flex-start; gap:10px; font-size:0.875rem; color:var(--slate-600);">
            <span style="color:var(--teal-600); font-weight:800; flex-shrink:0; margin-top:1px;">✓</span>
            Co-branded collateral — digital and print materials with your branding
          </li>
        </ul>
      </div>

      <!-- Support & Training -->
      <div style="background:var(--white); border:1px solid var(--slate-200); border-radius:var(--card-radius); padding:16px 28px;">
        <div style="display:flex; align-items:center; gap:14px; margin-bottom:22px;">
          <div style="width:48px;height:48px;background:var(--teal-50);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">🎓</div>
          <h3 style="margin:0; font-size:1.1rem;">Support &amp; Training</h3>
        </div>
        <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:12px;">
          <li style="display:flex; align-items:flex-start; gap:10px; font-size:0.875rem; color:var(--slate-600); padding-bottom:12px; border-bottom:1px solid var(--slate-100);">
            <span style="color:var(--teal-600); font-weight:800; flex-shrink:0; margin-top:1px;">✓</span>
            Onboarding training on product, process, and pitch
          </li>
          <li style="display:flex; align-items:flex-start; gap:10px; font-size:0.875rem; color:var(--slate-600); padding-bottom:12px; border-bottom:1px solid var(--slate-100);">
            <span style="color:var(--teal-600); font-weight:800; flex-shrink:0; margin-top:1px;">✓</span>
            Dedicated relationship manager from our team
          </li>
          <li style="display:flex; align-items:flex-start; gap:10px; font-size:0.875rem; color:var(--slate-600); padding-bottom:12px; border-bottom:1px solid var(--slate-100);">
            <span style="color:var(--teal-600); font-weight:800; flex-shrink:0; margin-top:1px;">✓</span>
            WhatsApp support group for partners
          </li>
          <li style="display:flex; align-items:flex-start; gap:10px; font-size:0.875rem; color:var(--slate-600);">
            <span style="color:var(--teal-600); font-weight:800; flex-shrink:0; margin-top:1px;">✓</span>
            Regular product updates and training sessions
          </li>
        </ul>
      </div>

      <!-- Customer Experience -->
      <div style="background:var(--white); border:1px solid var(--slate-200); border-radius:var(--card-radius); padding:16px 28px;">
        <div style="display:flex; align-items:center; gap:14px; margin-bottom:22px;">
          <div style="width:48px;height:48px;background:var(--teal-50);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">⭐</div>
          <h3 style="margin:0; font-size:1.1rem;">Customer Experience</h3>
        </div>
        <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:12px;">
          <li style="display:flex; align-items:flex-start; gap:10px; font-size:0.875rem; color:var(--slate-600); padding-bottom:12px; border-bottom:1px solid var(--slate-100);">
            <span style="color:var(--teal-600); font-weight:800; flex-shrink:0; margin-top:1px;">✓</span>
            Seamless enrolment flow — you share a link, customer enrols directly
          </li>
          <li style="display:flex; align-items:flex-start; gap:10px; font-size:0.875rem; color:var(--slate-600); padding-bottom:12px; border-bottom:1px solid var(--slate-100);">
            <span style="color:var(--teal-600); font-weight:800; flex-shrink:0; margin-top:1px;">✓</span>
            Customer support handled by Shrigoda Healthcare — not your team
          </li>
          <li style="display:flex; align-items:flex-start; gap:10px; font-size:0.875rem; color:var(--slate-600);">
            <span style="color:var(--teal-600); font-weight:800; flex-shrink:0; margin-top:1px;">✓</span>
            Digital member cards and welcome kits sent on your behalf
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- WHO CAN PARTNER -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header text-center">
      <span class="eyebrow">Who Can Partner</span>
      <h2>If You Serve Customers, You Can Partner With Us.</h2>
    </div>
    <div class="partner-types-grid">
      <div class="partner-type-card">
        <div class="partner-type-icon">🧑‍💼</div>
        <h3>Insurance Agents &amp; POSPs</h3>
        <p>Add a wellness membership to your insurance portfolio. Perfect for agents looking to deepen relationships and earn additional income between renewals.</p>
      </div>
      <div class="partner-type-card">
        <div class="partner-type-icon">📊</div>
        <h3>IFAs &amp; Wealth Managers</h3>
        <p>Your clients protect their wealth. Now help them protect their health. A natural, non-competing add-on to your financial services practice.</p>
      </div>
      <div class="partner-type-card">
        <div class="partner-type-icon">🏦</div>
        <h3>NBFCs &amp; Lending Institutions</h3>
        <p>Offer a health membership as a value-added product to loan customers. Differentiate your product, reduce churn, and create a new revenue line from your existing base.</p>
      </div>
      <div class="partner-type-card">
        <div class="partner-type-icon">🏛️</div>
        <h3>Cooperative Banks &amp; Credit Societies</h3>
        <p>Your members trust you with their money. Extend that trust to their health. Shrigoda Healthcare is ideal for cooperative societies looking to add member benefits.</p>
      </div>
      <div class="partner-type-card">
        <div class="partner-type-icon">📱</div>
        <h3>App Platforms &amp; Fintechs</h3>
        <p>Embed Shrigoda Healthcare into your platform as a subscription benefit. Our API-ready architecture makes integration straightforward.</p>
      </div>
      <div class="partner-type-card">
        <div class="partner-type-icon">🏢</div>
        <h3>HR &amp; Corporate Benefit Aggregators</h3>
        <p>Add a health membership to your employee benefit packages. A product that improves productivity, reduces sick days, and gives your corporate clients something employees actually value.</p>
      </div>
    </div>
  </div>
</section>

<!-- HOW TO GET STARTED -->
<section class="section">
  <div class="container">
    <div class="section-header text-center">
      <span class="eyebrow">Simple Process</span>
      <h2>Partner Onboarding in 3 Steps</h2>
    </div>
    <div class="tab-repo" style="display:grid; grid-template-columns:repeat(3,1fr); gap:32px; position:relative;">
      <!-- connector line -->
      <div class="connector-line">

      </div>

      <div style="text-align:center; position:relative; z-index:1;">
        <div class="step-num" style="margin:0 auto 20px;">1</div>
        <h3>Register</h3>
        <p style="font-size:0.875rem; color:var(--slate-500);">Fill in the partner registration form below. We'll review your profile and get back within 48 hours.</p>
      </div>
      <div style="text-align:center; position:relative; z-index:1;">
        <div class="step-num" style="margin:0 auto 20px;">2</div>
        <h3>Training &amp; Onboarding</h3>
        <p style="font-size:0.875rem; color:var(--slate-500);">A short onboarding call with your relationship manager. Receive your partner code, dashboard access, and pitch materials.</p>
      </div>
      <div style="text-align:center; position:relative; z-index:1;">
        <div class="step-num" style="margin:0 auto 20px;">3</div>
        <h3>Distribute &amp; Earn</h3>
        <p style="font-size:0.875rem; color:var(--slate-500);">Share your unique partner link or enrol customers directly through your dashboard. Track everything in real time. Commissions paid monthly.</p>
      </div>
    </div>
  </div>
</section>

<!-- REGISTRATION FORM -->
<section class="section section-alt" id="register">
  <div class="container">
    <div class="tab-repo" style="display:grid; grid-template-columns:1fr 1.4fr; gap:64px; align-items:start;">
      <!-- Left: pitch -->
      <div>
        <span class="eyebrow">Ready to Begin?</span>
        <h2 style="margin-bottom:20px;">Register as a Partner</h2>
        <p style="margin-bottom:28px;">Our partnerships team reviews every application personally. You'll hear back within 48 hours with next steps and onboarding details.</p>

        <div style="display:flex; flex-direction:column; gap:16px; margin-bottom:32px;">
          <div style="display:flex; gap:14px; align-items:flex-start;">
            <div style="width:40px;height:40px;background:var(--teal-50);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;">⏱️</div>
            <div>
              <strong style="display:block;font-size:0.875rem;color:var(--slate-800);">48-hour turnaround</strong>
              <span style="font-size:0.82rem;color:var(--slate-500);">We review and respond to every application</span>
            </div>
          </div>
          <div style="display:flex; gap:14px; align-items:flex-start;">
            <div style="width:40px;height:40px;background:var(--teal-50);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;">🎯</div>
            <div>
              <strong style="display:block;font-size:0.875rem;color:var(--slate-800);">Dedicated relationship manager</strong>
              <span style="font-size:0.82rem;color:var(--slate-500);">A real person from our team, assigned to you</span>
            </div>
          </div>
          <div style="display:flex; gap:14px; align-items:flex-start;">
            <div style="width:40px;height:40px;background:var(--teal-50);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;">💬</div>
            <div>
              <strong style="display:block;font-size:0.875rem;color:var(--slate-800);">WhatsApp us directly</strong>
              <span style="font-size:0.82rem;color:var(--slate-500);">Want to speak sooner? <a href="https://wa.me/<?= company_e(COMPANY_WHATSAPP) ?>" style="color:var(--teal-600); font-weight:600;">Chat with us →</a></span>
            </div>
          </div>
        </div>

        <div style="background:var(--teal-50); border-radius:12px; padding:20px 22px; border:1px solid var(--teal-100);">
          <p style="font-size:0.82rem; color:var(--teal-700); font-weight:600; margin:0;">💡 No IRDAI license required to get started. We'll guide you through what's needed based on your partner type.</p>
        </div>
      </div>

      <!-- Right: form -->
      <div class="form-card">
        <h3 style="margin-bottom:24px; font-size:1.2rem;">Partnership Application</h3>
        <div class="form-row">
          <div class="form-group">
            <label for="fullName">Full Name <span style="color:#e53e3e;">*</span></label>
            <input type="text" id="fullName" placeholder="Your full name" required />
          </div>
          <div class="form-group">
            <label for="mobile">Mobile Number <span style="color:#e53e3e;">*</span></label>
            <input type="tel" id="mobile" placeholder="+91 XXXXX XXXXX" required />
          </div>
        </div>
        <div class="form-group">
          <label for="email">Email Address <span style="color:#e53e3e;">*</span></label>
          <input type="email" id="email" placeholder="you@example.com" required />
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="city">City / Location <span style="color:#e53e3e;">*</span></label>
            <input type="text" id="city" placeholder="Your city" required />
          </div>
          <div class="form-group">
            <label for="partnerType">Partner Type <span style="color:#e53e3e;">*</span></label>
            <select id="partnerType" required>
              <option value="" disabled selected>Select type</option>
              <option>Insurance Agent</option>
              <option>POSP</option>
              <option>IFA / Wealth Manager</option>
              <option>NBFC</option>
              <option>Cooperative Bank</option>
              <option>Fintech / App</option>
              <option>Corporate / HR</option>
              <option>Other</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label for="baseSize">Current Customer Base Size</label>
          <select id="baseSize">
            <option value="" disabled selected>Select range</option>
            <option>Under 100</option>
            <option>100–500</option>
            <option>500–2000</option>
            <option>2000+</option>
          </select>
        </div>
        <div class="form-group">
          <label for="license">IRDAI / ARN / AMFI License Number <span style="font-weight:400; color:var(--slate-400);">(optional, if applicable)</span></label>
          <input type="text" id="license" placeholder="License number if you have one" />
        </div>
        <div class="form-group">
          <label for="source">How did you hear about us?</label>
          <select id="source">
            <option value="" disabled selected>Select source</option>
            <option>Insurance Agent / Colleague</option>
            <option>Social Media</option>
            <option>Google Search</option>
            <option>WhatsApp</option>
            <option>Event / Seminar</option>
            <option>BeyondSure</option>
            <option>Other</option>
          </select>
        </div>
        <button class="btn btn-primary" style="width:100%; justify-content:center; padding:14px;" id="submitPartner">
          Submit Partnership Application
        </button>
        <p style="font-size:0.8rem; color:var(--slate-400); text-align:center; margin-top:14px; margin-bottom:0;">
          Our partnerships team will reach out within 48 hours. If you'd like to speak to someone sooner, <a href="https://wa.me/<?= company_e(COMPANY_WHATSAPP) ?>" target="_blank" style="color:var(--teal-600); font-weight:600;display:block;">WhatsApp us directly →</a>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- CTA BANNER -->
<section class="cta-banner">
  <div class="container" style="position:relative; z-index:1;">
    <h2>Your Customers Deserve Better Than One Touchpoint a Year.</h2>
    <p>Join our partner network and start distributing India's most daily-use health membership.</p>
    <div class="cta-buttons">
      <a href="#register" class="btn btn-white btn-lg">Register as a Partner →</a>
      <a href="https://wa.me/<?= company_e(COMPANY_WHATSAPP) ?>" target="_blank" class="btn btn-whatsapp btn-lg">💬 Talk to Us First</a>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
