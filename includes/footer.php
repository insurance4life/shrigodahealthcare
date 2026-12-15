<?php require_once __DIR__ . '/../company.php'; ?>
<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="footer-logo">
          <div>
            <div class="footer-tagline">
              <a href="index.php" class="nav-logo">
                <figure class="nav-logo-fig">
                  <img style="filter: brightness(15);" src="assets/healthcare_icon.png" alt="Shrigoda Healthcare">
                </figure>
              </a>
            </div>
          </div>
        </div>
        <p class="footer-desc">Beyond Insurance. Into Wellness.<br><?= company_e(COMPANY_LEGAL_NAME) ?> — making preventive, everyday healthcare accessible to every Indian household through a simple annual membership.</p>
        <p style="font-size:0.75rem; color:var(--slate-500); margin-bottom:16px;">A <strong style="color:var(--teal-400);">BeyondSure Group</strong> Company</p>
        <div class="footer-social">
          <a href="https://www.instagram.com/beyondsure_official/" target="_blank" class="social-btn" title="Instagram">
            <img style="width:15px;" src="assets/instagram.png" alt="">
          </a>
          <a href="https://www.linkedin.com/company/beyondsure" target="_blank" class="social-btn" title="LinkedIn">
            <img style="width:15px;" src="assets/linkedin.png" alt="">
          </a>
        </div>
      </div>

      <div class="footer-col">
        <h4>Company</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="membership.php">Membership Plans</a></li>
          <li><a href="partner.php">Partner With Us</a></li>
          <li><a href="contact.php">Contact Us</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Legal</h4>
        <ul>
          <li><a href="privacy.php">Privacy Policy</a></li>
          <li><a href="terms.php">Terms &amp; Conditions</a></li>
          <li><a href="refund.php">Refund &amp; Cancellation</a></li>
          <li><a href="communication.php">Communication Policy</a></li>
          <li><a href="cookies.php">Cookie Policy</a></li>
          <li><a href="grievance.php">Grievance Redressal</a></li>
          <li><a href="disclaimer.php">Disclaimer</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Contact</h4>
        <div class="footer-contact-item">
          <span class="footer-contact-icon">
            <img style="width: 15px;" src="assets/envelope.png" alt="">
          </span>
          <span><?= company_e(COMPANY_EMAIL) ?></span>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-icon">
            <img style="width: 15px;" src="assets/location.png" alt="">
          </span>
          <span><strong>Registered office:</strong> <?= company_e(COMPANY_REGISTERED_OFFICE) ?></span>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-icon">
            <img style="width: 15px;" src="assets/location.png" alt="">
          </span>
          <span><strong>Corporate office:</strong> <?= company_e(COMPANY_CORPORATE_OFFICE) ?></span>
        </div>
      </div>

      <div class="footer-col">
        <h4>BeyondSure Group</h4>
        <ul>
          <li><a href="#">BeyondSure</a></li>
          <li><a href="#">Shrigoda Insurance Brokers</a></li>
          <li><a href="#">Shrigoda Healthcare</a></li>
          <li><a href="#">Shrigoda EduAi</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> <?= company_e(COMPANY_LEGAL_NAME) ?>. All rights reserved.</span>
      <span>
        <a href="privacy.php">Privacy</a> &nbsp;·&nbsp;
        <a href="terms.php">Terms</a> &nbsp;·&nbsp;
        <a href="refund.php">Refund Policy</a> &nbsp;·&nbsp;
        <a href="communication.php">Communication</a> &nbsp;·&nbsp;
        <a href="cookies.php">Cookies</a> &nbsp;·&nbsp;
        <a href="grievance.php">Grievance</a> &nbsp;·&nbsp;
        <a href="disclaimer.php">Disclaimer</a>
      </span>
    </div>
  </div>
</footer>

<!-- WHATSAPP FLOAT -->
<a href="https://wa.me/<?= company_e(COMPANY_WHATSAPP) ?>" target="_blank" class="whatsapp-float" title="Chat on WhatsApp">💬</a>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
  // Mobile nav toggle (common to all pages)
  $('#navToggle').on('click', function () {
    $('#navLinks').toggleClass('open');
  });
</script>
<?php if (isset($page_scripts)) echo $page_scripts; ?>
</body>
</html>
