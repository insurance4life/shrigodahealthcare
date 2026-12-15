<?php
require_once __DIR__ . '/company.php';
$active_page = "contact";
$page_title = "Contact Shrigoda Healthcare | " . COMPANY_EMAIL;
$page_description = "Get in touch with Shrigoda Healthcare for membership queries, partner enquiries, or member support. We respond within 4 business hours.";
$wa_number = company_e(COMPANY_WHATSAPP);
$page_scripts = <<<SCRIPTS
<script>
$('#submitContact').on('click', function(e) {
    e.preventDefault();
    const btn = $(this);
    btn.text('Sending…').prop('disabled', true);
    setTimeout(function() {
      btn.closest('.form-card').html(`
        <div style="text-align:center; padding:40px 20px;">
          <div style="font-size:3rem; margin-bottom:16px;">✅</div>
          <h3 style="color:var(--teal-700); margin-bottom:12px;">Message Sent!</h3>
          <p style="color:var(--slate-600); margin-bottom:20px;">We've received your message and will respond within 4 business hours. Need a faster response?</p>
          <a href="https://wa.me/{$wa_number}" target="_blank" class="btn btn-whatsapp">💬 WhatsApp Us Now</a>
        </div>
      `);
    }, 1200);
  });
</script>
SCRIPTS;
?>

<?php include "includes/header.php"; ?>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">We're Here</span>
    <h1>We're Real People. Talk to Us.</h1>
    <p>Whether you have a question about a membership plan, need help as an existing member, or want to explore a partnership — we're here and we respond fast.</p>
  </div>
</section>

<!-- QUICK WHATSAPP BAND -->
<div style="background:linear-gradient(135deg, #25D366, #128C7E); padding:16px 0; text-align:center;">
  <div class="container" style="display:flex; align-items:center; justify-content:center; gap:16px; flex-wrap:wrap;">
    <span style="color:white; font-size:0.95rem; font-weight:600;">💬 Fastest response: WhatsApp us directly</span>
    <a href="https://wa.me/<?= company_e(COMPANY_WHATSAPP) ?>" target="_blank" class="btn btn-white btn-sm" style="color:#128C7E;">Open WhatsApp Chat →</a>
  </div>
</div>

<!-- MAIN CONTACT SECTION -->
<section class="section">
  <div class="container">
    <div class="contact-grid">
      <!-- Left: Contact Info -->
      <div>
        <h2 style="margin-bottom:8px;">Get In Touch</h2>
        <p style="margin-bottom:32px;">We typically respond within 4 business hours. For urgent queries, WhatsApp is fastest.</p>

        <div class="contact-info-item">
          <div class="contact-info-icon">✉️</div>
          <div class="contact-info-text">
            <strong>Email Us</strong>
            <a href="mailto:<?= company_e(COMPANY_EMAIL) ?>"><?= company_e(COMPANY_EMAIL) ?></a>
          </div>
        </div>

        <div class="contact-info-item">
          <div class="contact-info-icon">📞</div>
          <div class="contact-info-text">
            <strong>Call Us</strong>
            <a href="tel:<?= company_e(preg_replace('/\s+/', '', COMPANY_PHONE)) ?>"><?= company_e(COMPANY_PHONE) ?></a>
          </div>
        </div>

        <div class="contact-info-item">
          <div class="contact-info-icon">💬</div>
          <div class="contact-info-text">
            <strong>WhatsApp</strong>
            <a href="https://wa.me/<?= company_e(COMPANY_WHATSAPP) ?>" target="_blank" style="color:var(--teal-600); font-weight:600;">Chat with us on WhatsApp →</a>
            <span style="display:block; margin-top:4px; font-size:0.8rem; color:var(--slate-400);">Fastest path for most queries in India</span>
          </div>
        </div>

        <div class="contact-info-item">
          <div class="contact-info-icon">📍</div>
          <div class="contact-info-text">
            <strong>Registered Office</strong>
            <span><?= company_e(COMPANY_REGISTERED_OFFICE) ?></span>
          </div>
        </div>

        <div class="contact-info-item">
          <div class="contact-info-icon">🏢</div>
          <div class="contact-info-text">
            <strong>Corporate Office</strong>
            <span><?= company_e(COMPANY_CORPORATE_OFFICE) ?></span>
          </div>
        </div>

        <div class="contact-info-item">
          <div class="contact-info-icon">⏱️</div>
          <div class="contact-info-text">
            <strong>Response Time</strong>
            <span>We typically respond within <strong style="color:var(--teal-600);">4 business hours</strong></span>
          </div>
        </div>

        <!-- Department Routing -->
        <div style="margin-top:40px;">
          <h3 style="font-size:1rem; margin-bottom:16px;">Reach the Right Team Directly</h3>
          <div style="display:flex; flex-direction:column; gap:12px;">
            <div class="dept-card" style="background:var(--teal-50); border-radius:10px; padding:18px 20px; border:1px solid var(--teal-100);">
              <h4 style="font-size:0.875rem; font-weight:700; color:var(--teal-700); margin-bottom:4px;">🩺 Member Support</h4>
              <p style="font-size:0.8rem; color:var(--slate-600); margin-bottom:6px;">For existing members with queries about their plan, teleconsultation access, or membership benefits.</p>
              <a href="mailto:support@shrigodahealthcare.com" style="font-size:0.8rem; color:var(--teal-600); font-weight:600;">support@shrigodahealthcare.com</a>
            </div>
            <div class="dept-card" style="background:var(--teal-50); border-radius:10px; padding:18px 20px; border:1px solid var(--teal-100);">
              <h4 style="font-size:0.875rem; font-weight:700; color:var(--teal-700); margin-bottom:4px;">🤝 Partnerships &amp; Business</h4>
              <p style="font-size:0.8rem; color:var(--slate-600); margin-bottom:6px;">For agents, NBFCs, fintechs, and organisations interested in becoming distribution partners.</p>
              <a href="mailto:partners@shrigodahealthcare.com" style="font-size:0.8rem; color:var(--teal-600); font-weight:600;">partners@shrigodahealthcare.com</a>
            </div>
            <div class="dept-card" style="background:var(--teal-50); border-radius:10px; padding:18px 20px; border:1px solid var(--teal-100);">
              <h4 style="font-size:0.875rem; font-weight:700; color:var(--teal-700); margin-bottom:4px;">📰 Media &amp; Press</h4>
              <p style="font-size:0.8rem; color:var(--slate-600); margin-bottom:6px;">For journalists, analysts, and media professionals.</p>
              <a href="mailto:media@shrigodahealthcare.com" style="font-size:0.8rem; color:var(--teal-600); font-weight:600;">media@shrigodahealthcare.com</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: Contact Form -->
      <div class="form-card">
        <h3 style="margin-bottom:6px;">Send Us a Message</h3>
        <p style="font-size:0.875rem; color:var(--slate-500); margin-bottom:28px;">We'll route your message to the right team and respond within 4 business hours.</p>

        <div class="form-row">
          <div class="form-group">
            <label for="cFullName">Full Name</label>
            <input type="text" id="cFullName" placeholder="Your full name" />
          </div>
          <div class="form-group">
            <label for="cMobile">Mobile Number</label>
            <input type="tel" id="cMobile" placeholder="+91 XXXXX XXXXX" />
          </div>
        </div>

        <div class="form-group">
          <label for="cEmail">Email Address</label>
          <input type="email" id="cEmail" placeholder="you@example.com" />
        </div>

        <div class="form-group">
          <label for="cType">I am a:</label>
          <select id="cType">
            <option value="" disabled selected>Select category</option>
            <option>Individual / Family Member</option>
            <option>Existing Member with a Query</option>
            <option>Insurance Agent / POSP</option>
            <option>NBFC / Fintech Partner</option>
            <option>Media / Press</option>
            <option>Other</option>
          </select>
        </div>

        <div class="form-group">
          <label for="cSubject">Subject</label>
          <input type="text" id="cSubject" placeholder="What's this about?" />
        </div>

        <div class="form-group">
          <label for="cMessage">Message</label>
          <textarea id="cMessage" rows="5" placeholder="Tell us how we can help…" style="resize:vertical;"></textarea>
        </div>

        <button class="btn btn-primary" style="width:100%; justify-content:center; padding:14px;" id="submitContact">
          Send Message
        </button>

        <div style="margin-top:16px; padding:14px 16px; background:var(--slate-50); border-radius:8px; border:1px solid var(--slate-200); text-align:center;">
          <p style="font-size:0.8rem; color:var(--slate-500); margin:0;">Or reach us directly on WhatsApp for an instant response.<br>
          <a href="https://wa.me/<?= company_e(COMPANY_WHATSAPP) ?>" target="_blank" style="color:#25D366; font-weight:600;">💬 Open WhatsApp →</a></p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
