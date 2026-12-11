<?php
namespace MyApp;
require_once(__DIR__ . '/../app/views/common.php');
require_once(__DIR__ . '/../app/UserLogic.php');

$result = UserLogic::checkLogin();
if($result) {
  header('Location: ' . \APP_BASE_PATH . '/index.php');
  return;
}
$err = $_SESSION;

$_SESSION = array();
session_destroy();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>ログイン | <?php echo \TODO_APP_TITLE; ?></title>
  <?php include(__DIR__ . '/../app/views/head.php') ?>
  <script src="<?= \APP_BASE_PATH ?>/js/auth.js" defer></script>
</head>
<body class="auth-page">
  <header class="topbar">
    <a href="<?= \APP_BASE_PATH ?>/login_form.php" class="brand">SYNTHESIS</a>
    <nav class="top-nav" aria-label="Header Navigation">
      <a href="https://github.com" target="_blank" rel="noopener noreferrer">GitHub</a>
      <a href="<?= \APP_BASE_PATH ?>/signup_form.php">Sign Up</a>
      <a href="#login" class="active" aria-current="page">Login</a>
    </nav>
  </header>

  <div class="workspace">
    <aside class="sidebar" aria-label="Workspace Rail">
      <div class="rail-icon active" aria-hidden="true" title="Home">
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path d="M12 3.2L3 10.5v9.5a1 1 0 001 1h5.5v-6h5v6H20a1 1 0 001-1v-9.5L12 3.2z"/>
        </svg>
      </div>
      <div class="rail-icon" aria-hidden="true" title="Schedule">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="4" width="18" height="18" rx="2"></rect>
          <line x1="16" y1="2" x2="16" y2="6"></line>
          <line x1="8" y1="2" x2="8" y2="6"></line>
          <line x1="3" y1="10" x2="21" y2="10"></line>
          <circle cx="15.5" cy="15.5" r="2" fill="currentColor"></circle>
        </svg>
      </div>
      <div class="rail-icon" aria-hidden="true" title="Focus Mode">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
        </svg>
      </div>
      <div class="rail-icon" aria-hidden="true" title="Settings">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="3"></circle>
          <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"></path>
        </svg>
      </div>
    </aside>

    <main class="auth-stage" id="login">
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
              <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"></path>
                <polyline points="10 17 15 12 10 7"></polyline>
                <line x1="15" y1="12" x2="3" y2="12"></line>
              </svg>
              <h1 class="form-title" id="formHeading">Login Form</h1>
            </div>
            <a href="<?= \APP_BASE_PATH ?>/signup_form.php" class="btn-mode-toggle">Sign Up</a>
          </div>

          <?php if (isset($err['msg']) || isset($err['email']) || isset($err['password'])): ?>
            <div class="status-toast visible error" role="alert">
              <span class="status-dot" aria-hidden="true"></span>
              <div>
                <?php foreach (['msg', 'email', 'password'] as $errorKey): ?>
                  <?php if (isset($err[$errorKey])): ?>
                    <p><?= Utils::h($err[$errorKey]); ?></p>
                  <?php endif; ?>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

          <form class="auth-form" id="authForm" action="login.php" method="POST">
            <div class="field-group">
              <label for="emailInput" class="field-label">メールアドレス</label>
              <div class="input-wrap">
                <input
                  type="email"
                  id="emailInput"
                  name="email"
                  class="field-input"
                  autocomplete="email"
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
                  autocomplete="current-password"
                  required
                >
                <button
                  type="button"
                  class="toggle-pw-btn"
                  id="togglePwBtn"
                  aria-label="パスワードを表示"
                  aria-controls="passwordInput"
                  aria-pressed="false"
                >表示</button>
              </div>
            </div>

            <div class="submit-row">
              <button type="submit" class="btn-submit" id="submitBtn">Login</button>
            </div>
          </form>
        </section>
      </div>
    </main>
  </div>
<?php include(__DIR__ . '/../app/views/common_footer.php') ?>
</body>
</html>
