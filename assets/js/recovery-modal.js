/**
 * Modal ya kuonyesha recovery code MARA MOJA (baada ya register au reset-password).
 * Matumizi: showRecoveryCodeModal('KSH-XXXX-XXXX', () => { window.location.href = 'dashboard.php'; });
 */
function showRecoveryCodeModal(code, onContinue) {
  const wrap = document.createElement('div');
  wrap.innerHTML = `
    <div class="rc-overlay" id="rcOverlay">
      <div class="rc-box">
        <div class="rc-icon">🔑</div>
        <h4>Hifadhi Recovery Code Yako</h4>
        <p class="small text-muted">
          Tumia code hii badala ya barua pepe endapo utasahau nenosiri lako.
          Haitaonekana tena baada ya kufunga dirisha hili — <b>ihifadhi sasa</b>.
        </p>
        <div class="rc-code">
          <span>${code}</span>
          <button type="button" id="rcCopyBtn" class="btn btn-sm btn-light">📋 Nakili</button>
        </div>
        <div class="form-check text-start mb-3">
          <input class="form-check-input" type="checkbox" id="rcConfirm">
          <label class="form-check-label small" for="rcConfirm">Nimeihifadhi recovery code yangu mahali salama</label>
        </div>
        <button type="button" id="rcContinueBtn" class="btn btn-primary w-100" disabled>Endelea</button>
      </div>
    </div>`;
  document.body.appendChild(wrap);

  const confirmBox = wrap.querySelector('#rcConfirm');
  const continueBtn = wrap.querySelector('#rcContinueBtn');
  confirmBox.addEventListener('change', () => { continueBtn.disabled = !confirmBox.checked; });

  wrap.querySelector('#rcCopyBtn').addEventListener('click', (e) => {
    navigator.clipboard?.writeText(code).then(() => {
      e.target.textContent = '✓ Imenakiliwa';
      setTimeout(() => (e.target.textContent = '📋 Nakili'), 2000);
    });
  });

  continueBtn.addEventListener('click', () => {
    wrap.remove();
    if (onContinue) onContinue();
  });
}
