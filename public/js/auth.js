'use strict';

(() => {
  const passwordInput = document.getElementById('passwordInput');
  const confirmPasswordInput = document.getElementById('confirmPasswordInput');
  const toggleButton = document.getElementById('togglePwBtn');

  if (passwordInput && toggleButton) {
    const passwordFields = [passwordInput, confirmPasswordInput].filter(Boolean);

    toggleButton.addEventListener('click', () => {
      const showPassword = passwordInput.type === 'password';
      passwordFields.forEach((field) => {
        field.type = showPassword ? 'text' : 'password';
      });
      toggleButton.textContent = showPassword ? '非表示' : '表示';
      toggleButton.setAttribute('aria-label', showPassword ? 'パスワードを隠す' : 'パスワードを表示');
      toggleButton.setAttribute('aria-pressed', String(showPassword));
    });
  }

  const signupForm = document.getElementById('signupForm');
  const statusToast = document.getElementById('statusToast');
  const statusText = document.getElementById('statusText');

  if (signupForm && passwordInput && confirmPasswordInput && statusToast && statusText) {
    const showError = (message) => {
      statusText.textContent = message;
      statusToast.classList.add('visible', 'error');
    };

    confirmPasswordInput.addEventListener('input', () => {
      confirmPasswordInput.setCustomValidity('');
      if (passwordInput.value === confirmPasswordInput.value) {
        statusToast.classList.remove('visible', 'error');
        statusText.textContent = '';
      }
    });

    signupForm.addEventListener('submit', (event) => {
      const passwordsMatch = passwordInput.value === confirmPasswordInput.value;
      confirmPasswordInput.setCustomValidity(passwordsMatch ? '' : 'パスワード確認が一致しません。');

      if (!passwordsMatch) {
        event.preventDefault();
        showError('パスワード確認が一致しません。');
        confirmPasswordInput.reportValidity();
      }
    });
  }
})();
