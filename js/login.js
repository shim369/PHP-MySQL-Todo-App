'use strict';

(() => {
  const passwordInput = document.getElementById('passwordInput');
  const toggleButton = document.getElementById('togglePwBtn');

  if (!passwordInput || !toggleButton) return;

  toggleButton.addEventListener('click', () => {
    const showPassword = passwordInput.type === 'password';
    passwordInput.type = showPassword ? 'text' : 'password';
    toggleButton.textContent = showPassword ? '非表示' : '表示';
    toggleButton.setAttribute('aria-label', showPassword ? 'パスワードを隠す' : 'パスワードを表示');
    toggleButton.setAttribute('aria-pressed', String(showPassword));
  });
})();
