<?php
$active_page = "home";
$page_title = "Shrigoda Healthcare — Health Membership Plans | Teleconsultation, Fitness & Wellness";
$page_description = "Shrigoda Healthcare offers annual wellness memberships with 24/7 teleconsultation, fitness access, and preventive health benefits. One plan for your entire health. Enrol today.";
$og_title = "Shrigoda Healthcare — Beyond Insurance. Into Wellness.";
$og_description = "Annual wellness membership with teleconsultation, fitness access, and preventive care.";
$og_type = "website";
$page_scripts = <<<'SCRIPTS'
<script>
  // FAQ accordion
  $('.faq-question').on('click', function () {
    const $answer = $(this).next('.faq-answer');
    const isOpen = $answer.hasClass('open');

    $('.faq-answer').removeClass('open');
    $('.faq-question').removeClass('active');

    if (!isOpen) {
      $answer.addClass('open');
      $(this).addClass('active');
    }
  });

  // Scroll animation
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.style.opacity = '1';
        e.target.style.transform = 'translateY(0)';
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.service-card, .plan-card, .pillar-card, .testimonial-card, .step-item').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(24px)';
    el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    observer.observe(el);
  });
</script>
SCRIPTS;
?>

<?php include "includes/header.php"; ?>

<!-- INFO BAND -->
<div class="info-band">
  🌿 Now Live: 24/7 Teleconsultation + Fitness Network Access &nbsp;·&nbsp; OPD, Labs & more
</div>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="hero-inner">
      <div class="hero-content">
        <span class="eyebrow">Beyond Insurance. Into Wellness.</span>
        <h1>Your Health Deserves More Than<br><span>a Claim Form.</span></h1>
        <p class="hero-subtitle">Shrigoda Healthcare is your all-in-one wellness membership — connecting you to doctors, diagnostics, fitness, and preventive care, before you ever need a hospital.</p>
        <p class="hero-body">Most people only think about health when something goes wrong. We built Shrigoda Healthcare for the other 364 days — the daily choices, the early check-ins, the conversations that prevent crises.</p>
        <div class="hero-ctas">
          <a href="membership.php" class="btn btn-primary btn-lg">Explore Membership Plans</a>
          <a href="https://wa.me/<?= company_e(COMPANY_WHATSAPP) ?>" target="_blank" class="btn btn-whatsapp btn-lg">
            <span>💬</span> Talk to Us on WhatsApp
          </a>
        </div>
        <div class="trust-bar">
          <div class="trust-item">Teleconsultation</div>
          <div class="trust-item">Fitness Access</div>
          <div class="trust-item">Annual Memberships</div>
          <div class="trust-item">Preventive Health</div>
          <div class="trust-item">Partner-Distributed</div>
        </div>
      </div>

      <div class="hero-visual">
        <div class="hero-card">
          <div class="hero-card-badge">✦ Your Wellness Dashboard</div>
          <div class="hero-stat-grid" style="margin-top:20px;">
            <div class="hero-stat">
              <div class="hero-stat-num">24/7</div>
              <div class="hero-stat-label">Doctor Access</div>
            </div>
            <div class="hero-stat">
              <div class="hero-stat-num">1,000+</div>
              <div class="hero-stat-label">Members Enrolled</div>
            </div>
            <div class="hero-stat">
              <div class="hero-stat-num">3</div>
              <div class="hero-stat-label">Cities & Growing</div>
            </div>
            <div class="hero-stat">
              <div class="hero-stat-num">1</div>
              <div class="hero-stat-label">Plan, All Wellness</div>
            </div>
          </div>
          <div style="margin-top:18px; display:flex; gap:10px; flex-wrap:wrap;">
            <div class="hero-pill">
              <div class="pulse-dot"></div>
              Teleconsultation Live
            </div>
            <div class="hero-pill" style="background:#DCFCE7; color:#166534;">
              <div class="pulse-dot" style="background:#16a34a;"></div>
              Fitness Network Active
            </div>
          </div>
          <div style="margin-top:20px; padding:14px 16px; background:var(--slate-50); border-radius:10px; border:1px solid var(--slate-200);">
            <div style="font-size:0.8rem; font-weight:600; color:var(--slate-500); margin-bottom:8px;">ANNUAL MEMBERSHIP TIERS</div>
            <div style="display:flex; gap:8px;">
              <span style="flex:1; text-align:center; padding:8px; background:var(--white); border-radius:8px; border:1px solid var(--slate-200); font-size:0.8rem; font-weight:700; color:var(--slate-600);">Silver</span>
              <span style="flex:1; text-align:center; padding:8px; background:var(--teal-600); border-radius:8px; font-size:0.8rem; font-weight:700; color:white;">Gold ⭐</span>
              <span style="flex:1; text-align:center; padding:8px; background:var(--white); border-radius:8px; border:1px solid var(--slate-200); font-size:0.8rem; font-weight:700; color:var(--slate-600);">Platinum</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS BAR -->
<div class="stats-bar">
  <div class="container">
    <div class="stats-inner">
      <div class="stat-item">
        <div class="stat-num">1,000+</div>
        <div class="stat-label">Members Enrolled</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">24/7</div>
        <div class="stat-label">Doctor Access</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">3 Cities</div>
        <div class="stat-label">Active & Growing</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">1 Plan</div>
        <div class="stat-label">Total Wellness</div>
      </div>
    </div>
  </div>
</div>

<!-- WHAT WE OFFER -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header text-center">
      <span class="eyebrow">What's Included</span>
      <h2>One Membership. Everything Your Health Needs.</h2>
      <p class="section-subtext" style="margin-top:12px;">We've brought together the most-needed health services under a single annual plan — so you spend less time managing healthcare, and more time living.</p>
    </div>
    <div class="service-grid">
      <!-- LIVE -->
      <div class="service-card">
        <span class="service-badge badge-live">✦ Live Now</span>
        <div class="service-icon">✈️</div>
        <h3>Travel Worry-Free, Anywhere</h3>
        <p>Comprehensive travel insurance covering medical emergencies, trip cancellations, lost baggage, and more — so every journey is protected from the moment you leave home.</p>
        <a href="https://travel.shrigodahealthcare.com/login" target="_blank" rel="noopener noreferrer" class="service-link">Explore Travel Insurance →</a>
      </div>
      <div class="service-card">
        <span class="service-badge badge-live">✦ Live Now</span>
        <div class="service-icon">📱</div>
        <h3>Talk to a Doctor in Minutes</h3>
        <p>Get prescriptions, second opinions, and specialist advice from certified doctors — anytime, anywhere. Available 24 hours, 7 days a week.</p>
        <a href="https://healthcare.beyondsure.in/doctors" target="_blank" rel="noopener" class="service-link">Consult a Doctor →</a>
      </div>
      <div class="service-card">
        <span class="service-badge badge-live">✦ Live Now</span>
        <div class="service-icon">🏋️</div>
        <h3>Stay Fit, Stay Ahead</h3>
        <p>Access a curated network of fitness centres and wellness facilities included in your membership. Because prevention starts with movement.</p>
      </div>
      <div class="service-card">
        <span class="service-badge badge-live">✦ Live Now</span>
        <div class="service-icon">🛡️</div>
        <h3>Your Entire Health Life, Planned</h3>
        <p>One annual plan that bundles consultations, fitness, and preventive benefits — so you stop paying piecemeal and start living proactively.</p>
      </div>
      <div class="service-card">
        <span class="service-badge badge-live">✦ Live Now</span>
        <div class="service-icon">🔬</div>
        <h3>Lab Tests, At Your Doorstep</h3>
        <p>Book from 500+ diagnostic tests with home sample collection from NABL-certified labs, in the BeyondSure app. Digital reports in hours.</p>
        <a href="https://play.google.com/store/apps/details?id=com.beyondsure" target="_blank" rel="noopener" class="service-link">Download our app →</a>
      </div>
      <div class="service-card">
        <span class="service-badge badge-live">✦ Live Now</span>
        <div class="service-icon">💊</div>
        <h3>Medicines Delivered to Your Door</h3>
        <p>Order prescribed medicines with verified pharmacies and get them delivered across India. Never run out again.</p>
        <a href="https://healthcare.beyondsure.in/medicines" target="_blank" rel="noopener" class="service-link">Order Medicines →</a>
      </div>
      <div class="service-card">
        <span class="service-badge badge-live">✦ Live Now</span>
        <div class="service-icon">🧠</div>
        <h3>Mind Matters Too</h3>
        <p>Guided exercises for stress, sleep and focus in Mind Gym — because complete health includes your mental wellbeing.</p>
        <a href="https://healthcare.beyondsure.in/patient/mind-gym" target="_blank" rel="noopener" class="service-link">Open Mind Gym →</a>
      </div>
      <div class="service-card">
        <span class="service-badge badge-live">✦ Live Now</span>
        <div class="service-icon">🦷</div>
        <h3>Dental Care, Cashless</h3>
        <p>Dental check-ups, cleanings and treatment, cashless at partner clinics with a Dental360 plan. Vision tests are coming soon.</p>
        <a href="https://healthcare.beyondsure.in/dental" target="_blank" rel="noopener" class="service-link">Explore Dental360 →</a>
      </div>
      <!-- COMING SOON -->
      <div class="service-card coming-soon">
        <span class="service-badge badge-soon">Coming Soon</span>
        <div class="service-icon" style="background:var(--coming-soon-bg);">🏥</div>
        <h3>Cashless OPD at Top Hospitals</h3>
        <p>Walk into partnered hospitals and clinics near you without upfront payments. OPD network expansion in progress.</p>
      </div>
    </div>
    <div style="text-align:center; margin-top:36px;">
      <a href="services.php" class="btn btn-outline">View All Services →</a>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section">
  <div class="container">
    <div class="section-header text-center">
      <span class="eyebrow">Simple. Clear. Yours.</span>
      <h2>Getting Started Takes Less Than 5 Minutes.</h2>
    </div>
    <div class="steps-grid">
      <div class="step-item">
        <div class="step-num">1</div>
        <h3>Choose Your Plan</h3>
        <p>Browse our Silver, Gold, or Platinum membership tiers and pick the one that fits your life stage and family needs.</p>
      </div>
      <div class="step-item">
        <div class="step-num">2</div>
        <h3>Enrol in Minutes</h3>
        <p>Fill in your details, complete a simple KYC, and make your annual payment online. No paperwork. No waiting.</p>
      </div>
      <div class="step-item">
        <div class="step-num">3</div>
        <h3>Get Your Member Card</h3>
        <p>Receive your digital membership card instantly. Share it with your family members covered under the plan.</p>
      </div>
      <div class="step-item">
        <div class="step-num">4</div>
        <h3>Use Anytime, All Year</h3>
        <p>Call a doctor, book a fitness session, or access your benefits — all from our app or website. Your health, on your terms.</p>
      </div>
    </div>
  </div>
</section>

<!-- MEMBERSHIP PLANS PREVIEW -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header text-center">
      <span class="eyebrow">Built for Real Life</span>
      <h2>Pick the Plan That Fits Your World.</h2>
      <p class="section-subtext" style="margin-top:12px;">All plans are annual memberships. No monthly renewals. No surprise billing. Just one simple investment in your health, every year.</p>
    </div>
    <div class="plans-grid">
      <!-- SILVER -->
      <div class="plan-card">
        <div class="plan-name">Silver</div>
        <div class="plan-tagline">For individuals starting their wellness journey.</div>
        <div class="plan-price">
          <div class="plan-price-label">ANNUAL MEMBERSHIP</div>
          <div style="font-size:1.1rem; font-weight:700; color:var(--slate-700); margin-top:4px;">Enquire for Pricing</div>
        </div>
        <ul class="plan-features">
          <li><span class="feat-check">✓</span> Teleconsultation (Unlimited GP)</li>
          <li><span class="feat-check">✓</span> Fitness Network Access</li>
          <li><span class="feat-check">✓</span> Preventive Health Advisory</li>
          <li><span class="feat-check">✓</span> 24/7 Doctor Availability</li>
          <li><span class="feat-dash">—</span> OPD Discounts</li>
          <li><span class="feat-dash">—</span> Lab Test Benefits</li>
          <li><span class="feat-dash">—</span> Mental Wellness</li>
        </ul>
        <a href="membership.php" class="btn btn-outline" style="width:100%; justify-content:center;">Get Silver</a>
      </div>

      <!-- GOLD -->
      <div class="plan-card popular">
        <div class="popular-badge">⭐ Most Popular</div>
        <div class="plan-name" style="color:var(--teal-700);">Gold</div>
        <div class="plan-tagline">For individuals and couples who want complete coverage.</div>
        <div class="plan-price" style="background:rgba(20,184,160,.1);">
          <div class="plan-price-label">ANNUAL MEMBERSHIP</div>
          <div style="font-size:1.1rem; font-weight:700; color:var(--teal-700); margin-top:4px;">Enquire for Pricing</div>
        </div>
        <ul class="plan-features">
          <li><span class="feat-check">✓</span> Everything in Silver</li>
          <li><span class="feat-check">✓</span> Unlimited GP + Specialists</li>
          <li><span class="feat-check">✓</span> Priority Doctor Access</li>
          <li><span class="feat-check">✓</span> OPD Discounts <em style="font-size:0.75rem; color:var(--slate-400);">(coming soon)</em></li>
          <li><span class="feat-check">✓</span> Lab Test Benefits <em style="font-size:0.75rem; color:var(--slate-400);">(coming soon)</em></li>
          <li><span class="feat-check">✓</span> Family Coverage (Couple)</li>
          <li><span class="feat-dash">—</span> Mental Wellness</li>
        </ul>
        <a href="membership.php" class="btn btn-primary" style="width:100%; justify-content:center;">Get Gold</a>
      </div>

      <!-- PLATINUM -->
      <div class="plan-card">
        <div class="plan-name">Platinum</div>
        <div class="plan-tagline">For families who want the best of preventive and curative care.</div>
        <div class="plan-price">
          <div class="plan-price-label">ANNUAL MEMBERSHIP</div>
          <div style="font-size:1.1rem; font-weight:700; color:var(--slate-700); margin-top:4px;">Enquire for Pricing</div>
        </div>
        <ul class="plan-features">
          <li><span class="feat-check">✓</span> Everything in Gold</li>
          <li><span class="feat-check">✓</span> All Specialties Unlimited</li>
          <li><span class="feat-check">✓</span> Family (up to 4) Coverage</li>
          <li><span class="feat-check">✓</span> Mental Wellness <em style="font-size:0.75rem; color:var(--slate-400);">(coming soon)</em></li>
          <li><span class="feat-check">✓</span> Dental & Vision <em style="font-size:0.75rem; color:var(--slate-400);">(coming soon)</em></li>
          <li><span class="feat-check">✓</span> Medicine Delivery <em style="font-size:0.75rem; color:var(--slate-400);">(coming soon)</em></li>
          <li><span class="feat-check">✓</span> Dedicated Health Manager</li>
        </ul>
        <a href="membership.php" class="btn btn-outline" style="width:100%; justify-content:center; margin-bottom:10px;">Get Platinum</a>
        <a href="https://wa.me/<?= company_e(COMPANY_WHATSAPP) ?>" target="_blank" class="btn btn-whatsapp btn-sm" style="width:100%; justify-content:center;">💬 Talk to Us First</a>
      </div>
    </div>
    <div style="text-align:center; margin-top:32px; padding:24px; background:var(--teal-50); border-radius:12px; border:1px solid var(--teal-100);">
      <p style="font-size:1rem; font-weight:600; color:var(--slate-800); margin-bottom:12px;">Not sure which plan is right for you?</p>
      <a href="https://wa.me/<?= company_e(COMPANY_WHATSAPP) ?>" target="_blank" class="btn btn-whatsapp">💬 Talk to a Health Advisor →</a>
    </div>
  </div>
</section>

<!-- FOR INDIVIDUALS -->
<section class="section">
  <div class="container">
    <div class="partner-benefits">
      <div>
        <span class="eyebrow">For You. For Your Family.</span>
        <h2>Stop Waiting for Something to Go Wrong.</h2>
        <p style="margin-top:16px; margin-bottom:20px;">Most health plans kick in when you're already sick. Shrigoda Healthcare is built around a different idea — that the most powerful thing you can do for your health is act before you need to.</p>
        <p style="margin-bottom:28px;">With teleconsultations available round the clock, fitness access baked into your membership, and preventive health benefits that grow with you, we're the health partner you use every week — not just when something hurts.</p>
        <div style="background:var(--teal-50); border-left:4px solid var(--teal-500); border-radius:0 10px 10px 0; padding:20px 24px; margin-bottom:28px;">
          <p style="font-size:0.875rem; font-style:italic; margin-bottom:8px; color:var(--slate-600);">"You've skipped a doctor's appointment because getting one felt like a project."</p>
          <p style="font-size:0.875rem; font-style:italic; margin-bottom:8px; color:var(--slate-600);">"You've paid full price for a test that your plan should have covered."</p>
          <p style="font-size:0.875rem; font-style:italic; margin-bottom:0; color:var(--slate-600);">"You've meant to 'start taking health seriously' for three years running."</p>
        </div>
        <p style="font-weight:700; color:var(--teal-700); font-size:1rem; margin-bottom:24px;">Shrigoda Healthcare is for people who are done with all of that.</p>
        <a href="membership.php" class="btn btn-primary btn-lg">Explore Plans for Individuals →</a>
      </div>
      <div>
        <div style="background:linear-gradient(135deg, var(--teal-50), #F0FDF4); border-radius:20px; padding:30px; text-align:center;">
          <div style="font-size:4rem; margin-bottom:10px;">🏃‍♂️</div>
          <h3 style="color:var(--teal-700); margin-bottom:8px;">Your Health, Every Day</h3>
          <p style="font-size:0.9rem; margin-bottom:24px;">Not just when you're sick. Every single day of your membership.</p>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div style="background:white; border-radius:10px; padding:16px; border:1px solid var(--teal-100);">
              <div style="font-size:1.5rem;">📞</div>
              <div style="font-size:0.8rem; font-weight:600; margin-top:6px; color:var(--slate-700);">Doctor in 10 mins</div>
            </div>
            <div style="background:white; border-radius:10px; padding:16px; border:1px solid var(--teal-100);">
              <div style="font-size:1.5rem;">🏋️</div>
              <div style="font-size:0.8rem; font-weight:600; margin-top:6px; color:var(--slate-700);">Fitness included</div>
            </div>
            <div style="background:white; border-radius:10px; padding:16px; border:1px solid var(--teal-100);">
              <div style="font-size:1.5rem;">🧾</div>
              <div style="font-size:0.8rem; font-weight:600; margin-top:6px; color:var(--slate-700);">No hidden costs</div>
            </div>
            <div style="background:white; border-radius:10px; padding:16px; border:1px solid var(--teal-100);">
              <div style="font-size:1.5rem;">👨‍👩‍👧</div>
              <div style="font-size:0.8rem; font-weight:600; margin-top:6px; color:var(--slate-700);">Family coverage</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOR PARTNERS -->
<section class="section section-alt">
  <div class="container">
    <div class="partner-benefits">
      <div style="background:linear-gradient(135deg, #98e9d6 0%, #EEF9F7 40%, #FFF8F5 100%);border-radius:20px;padding:20px;border: 1px solid #ade6cb;">
        <div style="font-size:2.5rem; margin-bottom:10px;">🤝</div>
        <h3 style="font-size:1.4rem; margin-bottom:12px; color:var(--teal-700);">Built for Distributors</h3>
        <p style="font-size:0.9rem; margin-bottom:10px;">Insurance agents, POSPs, IFAs, NBFCs, and Fintechs — this is your next product.</p>
        <ul class="partner-benefit-list">
          <li class="partner-benefit-item">
            <div class="benefit-icon">💰</div>
            <div class="benefit-text"><strong>New revenue line</strong><span>Earn on every membership you distribute</span></div>
          </li>
          <li class="partner-benefit-item">
            <div class="benefit-icon">🔗</div>
            <div class="benefit-text"><strong>Stronger relationships</strong><span>A daily-use product keeps you top of mind</span></div>
          </li>
          <li class="partner-benefit-item">
            <div class="benefit-icon">🎨</div>
            <div class="benefit-text"><strong>Easy co-branded setup</strong><span>Your identity, our infrastructure</span></div>
          </li>
          <li class="partner-benefit-item">
            <div class="benefit-icon">🚀</div>
            <div class="benefit-text"><strong>Simple onboarding</strong><span>No complex licensing required</span></div>
          </li>
        </ul>
      </div>
      <div>
        <span class="eyebrow">Built for Distributors</span>
        <h2>Add a Product Your Customers Will Thank You For.</h2>
        <p style="margin-top:16px; margin-bottom:20px;">If you distribute insurance, manage financial portfolios, or serve customers through an NBFC or fintech, Shrigoda Healthcare gives you a high-value, daily-use product to offer alongside your core services.</p>
        <p style="margin-bottom:28px;">Unlike insurance — which customers hope they never need — a health membership is something people use every single month. That means more touchpoints, stronger retention, and a reason to stay in your customers' lives all year long.</p>
        <a href="partner.php" class="btn btn-primary btn-lg">Become a Distribution Partner →</a>
      </div>
    </div>
  </div>
</section>

<!-- BEYONDSURE SECTION -->
<section class="section beyondsure-section">
  <div class="container">
    <div style="max-width:700px; margin:0 auto; text-align:center;">
      <span class="eyebrow">Already a BeyondSure Member?</span>
      <h2>Your Insurance Just Got a Wellness Layer.</h2>
      <p style="margin-top:16px; margin-bottom:28px;">Shrigoda Healthcare is available as a bundled wellness benefit for select BeyondSure policyholders. If your agent has enrolled you, or if you're looking to add proactive health management to your insurance, this is your next step.</p>
      <a href="contact.php" class="btn btn-primary btn-lg">Check Your Eligibility →</a>
    </div>
  </div>
</section>

<!-- WHY SHRIGODA -->
<section class="section">
  <div class="container">
    <div class="section-header text-center">
      <span class="eyebrow">Our Commitment</span>
      <h2>We're Not a Hospital. We're Your Health Habit.</h2>
      <p class="section-subtext" style="margin-top:12px;">Shrigoda Healthcare was built on one conviction: that healthcare in India is overwhelmingly reactive, and that needs to change. We are an aggregator — bringing together the best doctors, fitness networks, and health services under one annual fee.</p>
    </div>
    <div class="pillars-grid">
      <div class="pillar-card">
        <div class="pillar-icon">🩺</div>
        <h3>Preventive First</h3>
        <p>We measure success not by the number of claims processed, but by the number of hospital visits prevented. Every feature is designed to catch problems early.</p>
      </div>
      <div class="pillar-card">
        <div class="pillar-icon">💎</div>
        <h3>No Hidden Costs</h3>
        <p>One transparent annual fee. No co-pays buried in the fine print, no surprise charges when you actually use the service.</p>
      </div>
      <div class="pillar-card">
        <div class="pillar-icon">⚡</div>
        <h3>Access, Not Paperwork</h3>
        <p>Booking a doctor or a fitness session should take 30 seconds. Our model is built around reducing friction, not creating it.</p>
      </div>
      <div class="pillar-card">
        <div class="pillar-icon">🌱</div>
        <h3>Built to Grow With You</h3>
        <p>Start with teleconsultation and fitness today. As we expand, your membership automatically gains access to labs, OPD, medicines, mental wellness, and more — without switching plans.</p>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header text-center">
      <h2>What Our Members Are Saying</h2>
    </div>
    <div class="testimonials-grid">
      <div class="testimonial-card">
        <p class="testimonial-text">I used to put off doctor visits for weeks because booking one felt like a project. With Shrigoda, I just open the app and I'm talking to a doctor in 10 minutes. It's changed how I think about my health entirely.</p>
        <div class="testimonial-author">
          <strong>Priya M.</strong>
          <span>Mumbai · Gold Member</span>
        </div>
      </div>
      <div class="testimonial-card">
        <p class="testimonial-text">My parents are in their 60s and I was constantly worried about small health questions turning into big problems. The 24/7 teleconsultation has been a game-changer — they call, get answers, and I stop panicking.</p>
        <div class="testimonial-author">
          <strong>Rahul S.</strong>
          <span>Bengaluru · Platinum Member</span>
        </div>
      </div>
      <div class="testimonial-card">
        <p class="testimonial-text">I've been distributing insurance for 11 years. Shrigoda Healthcare is the first product I've offered that customers actually thank me for after they buy it. The daily utility is unlike anything in our category.</p>
        <div class="testimonial-author">
          <strong>Anand K.</strong>
          <span>Pune · Independent Insurance Agent</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section">
  <div class="container">
    <div class="section-header text-center" style="margin-bottom:40px;">
      <h2>Questions We Hear All the Time</h2>
    </div>
    <div class="faq-list">
      <div class="faq-item">
        <button class="faq-question">Is Shrigoda Healthcare the same as health insurance? <span class="faq-icon">+</span></button>
        <div class="faq-answer">No. Health insurance covers hospitalisation costs after an event — it's a financial product. Shrigoda Healthcare is a wellness membership that covers everyday health: consultations, fitness, preventive care, and more. The two are complementary, not competing.</div>
      </div>
      <div class="faq-item">
        <button class="faq-question">What services can I use right now? <span class="faq-icon">+</span></button>
        <div class="faq-answer">From Day 1, your membership gives you unlimited teleconsultations with certified doctors and access to our fitness partner network. Diagnostic labs, OPD, medicine delivery, mental wellness, and dental/vision benefits and more.</div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Can I cover my family under one membership? <span class="faq-icon">+</span></button>
        <div class="faq-answer">Yes. Our Gold and Platinum plans include family coverage. Please check the Membership Plans page for exact member counts per plan.</div>
      </div>
      <div class="faq-item">
        <button class="faq-question">How do I access teleconsultation? <span class="faq-icon">+</span></button>
        <div class="faq-answer">Once enrolled, you receive your member credentials via email and SMS. Log in to our app or web portal, choose 'Consult a Doctor', and you'll be connected within minutes. Available 24/7, including weekends and holidays.</div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Can my insurance agent or NBFC enrol me? <span class="faq-icon">+</span></button>
        <div class="faq-answer">Yes. Shrigoda Healthcare is distributed through a wide partner network including insurance agents, POSPs, and financial institutions. If your advisor has recommended a plan, they can complete your enrolment directly.</div>
      </div>
      <div class="faq-item">
        <button class="faq-question">What happens at renewal? <span class="faq-icon">+</span></button>
        <div class="faq-answer">Memberships are annual. You'll receive a renewal reminder 30 days before your plan expires. You can upgrade, downgrade, or continue on the same plan at renewal.</div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Is there a refund policy? <span class="faq-icon">+</span></button>
        <div class="faq-answer">Please refer to our Refund &amp; Cancellation Policy page for full details. In general, memberships are non-refundable after the first 7-day cooling-off period.</div>
      </div>
    </div>
  </div>
</section>

<!-- CLOSING CTA BANNER -->
<section class="cta-banner">
  <div class="container" style="position:relative; z-index:1;">
    <h2>Your Healthiest Year Starts Today.</h2>
    <p>Join thousands of members who've made the shift from reactive to proactive health.</p>
    <div class="cta-buttons">
      <a href="membership.php" class="btn btn-white btn-lg">Choose My Membership Plan →</a>
      <a href="partner.php" class="btn btn-outline btn-lg become_dp" style="color:white; border-color:rgba(255,255,255,.5);">Become a Distribution Partner →</a>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
