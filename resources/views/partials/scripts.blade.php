<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
  const nav = document.getElementById('mainNav');
  if (nav) {
    const syncNav = () => nav.classList.toggle('scrolled', window.scrollY > 50);
    window.addEventListener('scroll', syncNav, { passive: true });
    syncNav();
  }

  const revealEls = document.querySelectorAll('.reveal');
  if (revealEls.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    revealEls.forEach((el) => observer.observe(el));
  }

  const statsBar = document.getElementById('statsBar');
  if (statsBar) {
    let counted = false;
    new IntersectionObserver((entries) => {
      if (entries[0].isIntersecting && !counted) {
        counted = true;
        document.querySelectorAll('.stat-num').forEach((el) => {
          const target = el.textContent;
          const num = parseInt(target, 10);
          if (isNaN(num)) return;
          const suffix = target.replace(/[\d]/g, '');
          let cur = 0;
          const step = Math.ceil(num / 60);
          const tick = setInterval(() => {
            cur = Math.min(cur + step, num);
            el.textContent = cur + suffix;
            if (cur >= num) clearInterval(tick);
          }, 20);
        });
      }
    }, { threshold: 0.5 }).observe(statsBar);
  }

  document.addEventListener('DOMContentLoaded', () => {
    const track = document.getElementById('tickerTrack');
    if (track) {
      track.innerHTML += track.innerHTML;
    }
  });

  (function () {
    const canvas = document.getElementById('particleCanvas');
    const hero = document.getElementById('hero');
    if (!canvas || !hero) return;

    const ctx = canvas.getContext('2d');
    let particles = [];

    function resize() {
      canvas.width = hero.offsetWidth;
      canvas.height = hero.offsetHeight;
    }

    resize();
    window.addEventListener('resize', resize);

    for (let i = 0; i < 60; i++) {
      particles.push({
        x: Math.random() * hero.offsetWidth,
        y: Math.random() * hero.offsetHeight,
        r: Math.random() * 2 + .8,
        vx: (Math.random() - .5) * .3,
        vy: -(Math.random() * .25 + .05),
        alpha: Math.random() * .4 + .1,
        color: Math.random() > .5 ? '#4cb0c9' : '#c9a84c'
      });
    }

    function draw() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      particles.forEach((p) => {
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = p.color;
        ctx.globalAlpha = p.alpha;
        ctx.fill();
        p.x += p.vx;
        p.y += p.vy;
        if (p.y < -10) {
          p.y = canvas.height + 10;
          p.x = Math.random() * canvas.width;
        }
      });

      ctx.globalAlpha = 1;
      for (let i = 0; i < particles.length; i++) {
        for (let j = i + 1; j < particles.length; j++) {
          const a = particles[i];
          const b = particles[j];
          const d = Math.hypot(a.x - b.x, a.y - b.y);
          if (d < 90) {
            ctx.beginPath();
            ctx.moveTo(a.x, a.y);
            ctx.lineTo(b.x, b.y);
            ctx.strokeStyle = '#4cb0c9';
            ctx.globalAlpha = (1 - d / 90) * .07;
            ctx.lineWidth = .5;
            ctx.stroke();
            ctx.globalAlpha = 1;
          }
        }
      }

      requestAnimationFrame(draw);
    }

    draw();
  })();

  (function () {
    const c = document.getElementById('heroHB');
    if (!c) return;

    const cx = c.getContext('2d');
    c.width = c.offsetWidth * 2;
    c.height = 64;
    cx.scale(2, 1);

    const W = c.offsetWidth;
    const ecg = [0, .5, .5, .5, .6, .5, .4, .5, .5, .5, .7, 1.4, -.4, .5, .5, .5, .8, .9, .6, .5];
    const buf = new Array(100).fill(.5);

    function draw() {
      const now = performance.now();
      const pos = Math.floor((now % 1400) / 1400 * ecg.length);
      buf.shift();
      buf.push(ecg[pos]);
      cx.clearRect(0, 0, W, 32);
      cx.beginPath();
      cx.strokeStyle = '#4cb0c9';
      cx.lineWidth = 1.5;
      cx.shadowColor = '#4cb0c9';
      cx.shadowBlur = 5;
      buf.forEach((v, i) => {
        const x = i / buf.length * W;
        const y = 16 - (v - .5) * 22;
        i ? cx.lineTo(x, y) : cx.moveTo(x, y);
      });
      cx.stroke();
      cx.shadowBlur = 0;
      requestAnimationFrame(draw);
    }

    draw();
  })();

  (function () {
    const hero = document.getElementById('hero');
    if (!hero) return;

    function count(id, target) {
      const el = document.getElementById(id);
      if (!el) return;
      let n = 0;
      const step = Math.ceil(target / 60);
      const t = setInterval(() => {
        n = Math.min(n + step, target);
        el.textContent = n;
        if (n >= target) clearInterval(t);
      }, 22);
    }

    new IntersectionObserver((entries) => {
      if (entries[0].isIntersecting) {
        count('heroCounter1', 98);
        count('heroCounter2', 200);
      }
    }, { threshold: .3 }).observe(hero);
  })();

  (function () {
    const ecgLine = document.getElementById('bs-ecg-line');
    if (!ecgLine) return;

    const ECG_TEMPLATE = [0, 0, 0, .8, 0, -.25, 0, 0, 2.6, -2.1, .9, .35, .1, 0, 0, 0, 0, 0, 0, 0];
    const SEG = 20;
    const TOTAL = ECG_TEMPLATE.length * SEG;
    const W = 400;
    const H = 52;
    let phase = 0;

    function lerp(a, b, t) {
      return a + (b - a) * t;
    }

    function buildECG(offset) {
      const pts = [];
      for (let i = 0; i < W; i++) {
        const idx = (i + offset) % TOTAL;
        const tIdx = Math.floor(idx / SEG);
        const tNext = (tIdx + 1) % ECG_TEMPLATE.length;
        const t = (idx % SEG) / SEG;
        const v = lerp(ECG_TEMPLATE[tIdx], ECG_TEMPLATE[tNext], t);
        const y = H / 2 - v * (H * .38);
        pts.push(i + ',' + (Math.round(y * 10) / 10));
      }
      return pts.join(' ');
    }

    function tickECG() {
      phase = (phase + 2) % TOTAL;
      ecgLine.setAttribute('points', buildECG(phase));
      requestAnimationFrame(tickECG);
    }

    tickECG();

    const bpmEl = document.getElementById('bs-bpm');
    const spo2El = document.getElementById('bs-spo2');
    const bpmLbl = document.getElementById('bs-ecg-label');
    let bpm = 72;
    let spo2 = 98;

    setInterval(() => {
      bpm = Math.min(85, Math.max(65, bpm + (Math.random() > .5 ? 1 : -1)));
      spo2 = Math.min(99, Math.max(96, spo2 + (Math.random() > .65 ? 1 : -1)));
      if (bpmEl) bpmEl.textContent = bpm;
      if (spo2El) spo2El.textContent = spo2;
      if (bpmLbl) bpmLbl.textContent = bpm + ' bpm \u00a0\u00b7\u00a0 NSR';
    }, 1800);

    const TICK_COUNT = 4;
    let tickIdx = 0;
    setInterval(() => {
      const prev = document.getElementById('bs-t' + tickIdx);
      if (prev) prev.classList.remove('bs-show');
      tickIdx = (tickIdx + 1) % TICK_COUNT;
      const next = document.getElementById('bs-t' + tickIdx);
      if (next) next.classList.add('bs-show');
    }, 3200);
  })();
</script>
