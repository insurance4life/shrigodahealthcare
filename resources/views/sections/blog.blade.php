<section id="consolidate" style="font-family: 'DM Sans', sans-serif;">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    #consolidate {
      --lime: #d8f264;
      --lime-dark: #b8d94a;
      --forest: #0e2b1f;
      --forest-mid: #153826;
      --cream: #eef5d6;
      --taupe: #7a6e60;
      --taupe-dark: #5a504a;
    }

    #consolidate .consolidate-wrap {
      display: grid;
      grid-template-columns: 1fr 1fr;
      min-height: 680px;
    }

    /* ── LEFT PANEL ── */
    #consolidate .left-panel {
      background: #d6e4f5;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 80px 64px;
      position: relative;
      overflow: hidden;
    }

    #consolidate .left-panel::before {
      content: '';
      position: absolute;
      bottom: -80px;
      left: -80px;
      width: 320px;
      height: 320px;
      border-radius: 50%;
      background: rgb(154 178 197 / 18%);
      pointer-events: none;
    }

    #consolidate .eyebrow {
      font-family: 'DM Sans', sans-serif;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: #0e2b1fba;
      margin: 0 0 20px;
    }

    #consolidate .eyebrow span {
      color: #000000;
      font-weight: bolder
    }

    #consolidate .left-headline {
      font-family: 'DM Serif Display', serif;
      font-size: clamp(36px, 4vw, 56px);
      line-height: 1.08;
      color: #0e2b1f;
      margin: 0 0 32px;
      letter-spacing: -0.01em;
    }

    #consolidate .left-body p {
      font-family: 'DM Sans', sans-serif;
      font-size: 16px;
      line-height: 1.75;
      color: #2a4a30;
      margin: 0 0 20px;
      max-width: 440px;
    }

    #consolidate .left-body p:last-child {
      margin-bottom: 0;
    }

    /* ── RIGHT PANEL ── */
    #consolidate .right-panel {
      background: #ebebeb;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 72px 56px;
      position: relative;
      overflow: hidden;
    }

    #consolidate .right-panel::before {
      content: '';
      position: absolute;
      top: -120px;
      right: -120px;
      width: 360px;
      height: 360px;
      border-radius: 50%;
      background: rgb(207 207 207 / 60%);
      border: 1px solid rgba(216, 242, 100, 0.08);
      pointer-events: none;
    }

    #consolidate .cards-area {
      display: flex;
      align-items: flex-end;
      gap: 0;
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 600px;
    }

    /* Traditional card */
    #consolidate .card-traditional {
      background: #000000;
      border-radius: 16px 0 0 16px;
      padding: 32px 20px;
      flex: 0 0 46%;
      align-self: center;
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 0;
    }

    #consolidate .card-traditional-label {
      font-family: 'DM Sans', sans-serif;
      font-size: 10px;
      font-weight: 600;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 1);
      margin-bottom: 16px;
    }

    #consolidate .card-traditional-text {
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: rgba(255,255,255,0.82);
      line-height: 1.55;
      margin: 0;
    }

    #consolidate .card-traditional-text em {
      font-style: italic;
      color: #fff;
    }

    /* Shrigoda card */
    #consolidate .card-shrigoda {
      background: #e4e4e4;
      border-radius: 16px;
      padding: 36px 30px 36px 32px;
      flex: 0 0 57%;
      display: flex;
      flex-direction: column;
      box-shadow: -8px 12px 48px rgba(0,0,0,0.35);
      position: relative;
    }

    #consolidate .card-shrigoda-top {
      font-family: 'DM Sans', sans-serif;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: #000000;
      margin-bottom: 4px;
    }

    #consolidate .card-shrigoda-top em {
      font-style: italic;
      font-weight: 700;
    }

    #consolidate .checklist {
      list-style: none;
      margin: 18px 0 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      gap: 9px;
    }

    #consolidate .checklist li {
      display: flex;
      align-items: center;
      gap: 8px;
      font-family: 'DM Sans', sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: #000000;
    }

    #consolidate .checklist li::before {
      content: '✓';
      display: flex;
      align-items: center;
      justify-content: center;
      width: 16px;
      height: 16px;
      border-radius: 50%;
      background: #000000;
      color: #ffffff;
      font-size: 9px;
      font-weight: 700;
      flex-shrink: 0;
    }

    #consolidate .and-more {
      font-family: 'DM Sans', sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: #1a3a0a;
      margin: 10px 0 0 24px;
    }

    #consolidate .card-labels {
      display: flex;
      align-items: flex-end;
      gap: 0;
      width: 100%;
      max-width: 440px;
      margin-top: 14px;
      position: relative;
      z-index: 1;
    }

    #consolidate .label-traditional {
      flex: 0 0 46%;
      font-family: 'DM Sans', sans-serif;
      font-size: 10px;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: rgb(0, 0, 0);
      text-align: center;
      padding-right: 4px;
    }

    #consolidate .label-shrigoda {
      flex: 0 0 57%;
      font-family: 'DM Sans', sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: #000000;
      text-align: center;
    }

    #consolidate .right-inner {
      display: flex;
      flex-direction: column;
      align-items: center;
      width: 100%;
    }

    @media (max-width: 900px) {
      #consolidate .consolidate-wrap {
        grid-template-columns: 1fr;
      }
      #consolidate .left-panel {
        padding: 56px 36px;
      }
      #consolidate .right-panel {
        padding: 56px 36px;
      }
    }
  </style>

  <div class="consolidate-wrap">
    <!-- LEFT -->
    <div class="left-panel">
      <p class="eyebrow">Stop <span>Juggling</span> Multiple Memberships</p>
      <h2 class="left-headline">Consolidate your entire healthcare journey into one single plan.</h2>
      <div class="left-body">
        <p>Paying separately for doctor visits, gym memberships, and diagnostic labs is expensive and exhausting.</p>
        <p> Shrigoda Healthcare unifies it all: one transparent subscription gives you unlimited access to fitness, medicine, and clinical care. Truly seamless health management.</p>
      </div>
    </div>

    <!-- RIGHT -->
    <div class="right-panel">
      <div class="right-inner">
        <div class="cards-area">
          <!-- Traditional -->
          <div class="card-traditional">
            <p class="card-traditional-label">Traditional Providers</p>
            <p class="card-traditional-text">Only covers treatment <em>after</em> something goes wrong</p>
          </div>

          <!-- Shrigoda -->
          <div class="card-shrigoda">
            <p class="card-shrigoda-top">Covers Insurance <em>And Active Care</em></p>
            <ul class="checklist">
              <li>Diagnostics</li>
              <li>Wellness</li>
              <li>Mental Health</li>
              <li>Maternity</li>
              <li>Specialists</li>
              <li>Chronic Care</li>
              <li>Childcare</li>
              <li>Eldercare</li>
              <li>Nutrition</li>
              <li>Pet Care</li>
            </ul>
          </div>
        </div>

        <div class="card-labels">
          <div class="label-traditional">Traditional Providers</div>
          <div class="label-shrigoda"> Shrigoda Healthcare</div>
        </div>
      </div>
    </div>
  </div>
</section>