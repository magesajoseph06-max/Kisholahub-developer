/**
 * Loading splash inayoonekana mwanzoni mwa kila ukurasa: background
 * ya rangi zinazobadilika + "Welcome to Kishola Developer Hub" +
 * code ikiandikwa moja kwa moja (typewriter effect).
 * Ukurasa unahitaji tu: <div id="kisholaBoot"></div> mwanzoni mwa body.
 */
(function () {
  const mount = document.getElementById('kisholaBoot');
  if (!mount) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    mount.remove();
    return;
  }

  mount.innerHTML = `
    <div class="boot-overlay" id="bootOverlay">
      <div class="boot-orb boot-orb-a"></div>
      <div class="boot-orb boot-orb-b"></div>
      <div class="boot-orb boot-orb-c"></div>
      <div class="boot-content">
        <div class="boot-mark">KD</div>
        <h1 class="boot-title">
          <span class="boot-wipe">Welcome to</span>
          <span class="boot-wipe boot-grad" style="animation-delay:.35s">Kishola Developer Hub</span>
        </h1>
        <div class="boot-code">
          <div class="boot-code-head"><i></i><i></i><i></i><span>kishola.php</span></div>
          <pre class="boot-code-body"><code id="bootTyped"></code><span class="boot-caret"></span></pre>
        </div>
        <div class="boot-bar"><i id="bootBarFill"></i></div>
        <p class="boot-hint">Learn . Build . Share . Deploy</p>
      </div>
    </div>`;

  const lines = [
    { text: 'class KisholaHub {', cls: 'kw' },
    { text: "  connect('MySQL');", cls: '' },
    { text: "  requireAuth('deploy');", cls: '' },
    { text: "  publish('materials');  // public", cls: 'cm' },
    { text: '  ready(); // Karibu!', cls: 'cm' },
    { text: '}', cls: 'kw' },
  ];
  const typedEl = document.getElementById('bootTyped');
  const barEl = document.getElementById('bootBarFill');
  const overlayEl = document.getElementById('bootOverlay');

  function esc(s) { return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
  function colorize(text, cls) {
    if (!cls) return esc(text);
    const color = cls === 'kw' ? '#f472b6' : '#64748b';
    return `<span style="color:${color}">${esc(text)}</span>`;
  }

  let html = '';
  let typingTimer;
  function typeLine(li, ci) {
    if (li >= lines.length) return;
    const line = lines[li];
    if (ci <= line.text.length) {
      typedEl.innerHTML = html + colorize(line.text.slice(0, ci), line.cls);
      typingTimer = setTimeout(() => typeLine(li, ci + 1), 18);
    } else {
      html += colorize(line.text, line.cls) + '\n';
      typingTimer = setTimeout(() => typeLine(li + 1, 0), 90);
    }
  }
  typeLine(0, 0);

  const start = Date.now();
  const minMs = 850;
  (function tick() {
    const pct = Math.min(100, Math.round(((Date.now() - start) / minMs) * 100));
    barEl.style.width = pct + '%';
    if (pct >= 100) {
      setTimeout(() => {
        overlayEl.classList.add('boot-fade-out');
        setTimeout(() => {
          clearTimeout(typingTimer);
          mount.remove();
        }, 220);
      }, 150);
      return;
    }
    setTimeout(tick, 60);
  })();
})();
