<?php
namespace MyApp;

require_once(__DIR__ . '/../app/views/common.php');
require_once(__DIR__ . '/../app/UserLogic.php');
require_once(__DIR__ . '/../app/Token.php');
require_once(__DIR__ . '/../app/Utils.php');

Token::create();
if (UserLogic::checkLogin()) {
  header('Location: ' . \APP_BASE_PATH . '/index.php');
  exit;
}

$signupError = $_SESSION['signup_err'] ?? null;
unset($_SESSION['signup_err']);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>ユーザー登録 | <?= \TODO_APP_TITLE; ?></title>
  <?php include(__DIR__ . '/../app/views/head.php'); ?>
  <script src="<?= \APP_BASE_PATH ?>/js/auth.js" defer></script>
</head>
<body class="auth-page signup-page">
  <header class="topbar">
    <a href="<?= \APP_BASE_PATH ?>/login_form.php" class="brand">Todo App</a>
    <nav class="top-nav" aria-label="Header Navigation">
      <a href="https://github.com" target="_blank" rel="noopener noreferrer">GitHub</a>
      <a href="#signup" class="active" aria-current="page">Sign Up</a>
      <a href="<?= \APP_BASE_PATH ?>/login_form.php">Login</a>
    </nav>
  </header>

  <div class="workspace">
    <main class="auth-stage" id="signup">
      <div class="card-wrapper">
        <div class="bg-shape-tl" aria-hidden="true"></div>
        <div class="bg-shape-tr" aria-hidden="true"></div>
        <div class="bg-shape-bl" aria-hidden="true"></div>

        <section class="auth-card" aria-labelledby="formHeading">
          <div class="card-arc-bl" aria-hidden="true"></div>
          <svg class="card-mcm-motif" viewBox="0 0 240 210" aria-hidden="true">
            <circle class="motif-sand" cx="215" cy="195" r="145"/>
            <circle class="motif-sage" cx="105" cy="105" r="44"/>
            <path class="motif-red" d="M135 62H195Q205 62 205 72V112Q205 128 189 128H149Q135 128 135 114Z"/>
            <circle class="motif-terracotta" cx="105" cy="148" r="44"/>
            <rect class="motif-ochre" x="135" y="114" width="70" height="76" rx="16"/>
          </svg>

          <div class="card-header">
            <div class="form-title-group">
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 4a3 3 0 100 6 3 3 0 000-6zm0 13.2a7.2 7.2 0 01-6-3.22c.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08a7.2 7.2 0 01-6 3.22z"/>
              </svg>
              <h1 class="form-title" id="formHeading">Signup Form</h1>
            </div>
            <a href="<?= \APP_BASE_PATH ?>/login_form.php" class="btn-mode-toggle">Login</a>
          </div>

          <form class="auth-form" id="signupForm" action="<?= \APP_BASE_PATH ?>/register.php" method="POST">
            <div class="field-group">
              <label for="usernameInput" class="field-label">ユーザー名</label>
              <div class="input-wrap">
                <input
                  type="text"
                  id="usernameInput"
                  name="username"
                  class="field-input"
                  autocomplete="username"
                  maxlength="255"
                  required
                >
              </div>
            </div>

            <div class="field-group">
              <label for="emailInput" class="field-label">メールアドレス</label>
              <div class="input-wrap">
                <input
                  type="email"
                  id="emailInput"
                  name="email"
                  class="field-input"
                  autocomplete="email"
                  maxlength="255"
                  required
                >
              </div>
            </div>

            <div class="field-group">
              <label for="passwordInput" class="field-label">パスワード</label>
              <div class="input-wrap">
                <input
                  type="password"
                  id="passwordInput"
                  name="password"
                  class="field-input"
                  autocomplete="new-password"
                  minlength="8"
                  maxlength="100"
                  pattern="[A-Za-z0-9]{8,100}"
                  aria-describedby="passwordHint"
                  required
                >
                <button
                  type="button"
                  class="toggle-pw-btn"
                  id="togglePwBtn"
                  aria-label="パスワードを表示"
                  aria-controls="passwordInput confirmPasswordInput"
                  aria-pressed="false"
                >表示</button>
              </div>
              <p class="field-hint" id="passwordHint">英数字8〜100文字で入力してください。</p>
            </div>

            <div class="field-group">
              <label for="confirmPasswordInput" class="field-label">パスワード確認</label>
              <div class="input-wrap">
                <input
                  type="password"
                  id="confirmPasswordInput"
                  name="password_conf"
                  class="field-input"
                  autocomplete="new-password"
                  minlength="8"
                  maxlength="100"
                  required
                >
              </div>
            </div>

            <input type="hidden" name="token" value="<?= Utils::h($_SESSION['token']); ?>">
            <div class="submit-row">
              <button type="submit" class="btn-submit">Sign up</button>
            </div>
          </form>

          <div class="status-toast<?= $signupError ? ' visible error' : ''; ?>" id="statusToast" role="<?= $signupError ? 'alert' : 'status'; ?>" aria-live="polite">
            <span class="status-dot" aria-hidden="true"></span>
            <span id="statusText"><?= $signupError ? Utils::h($signupError) : ''; ?></span>
          </div>
        </section>
      </div>
    </main>
  </div>
</body>
</html>
