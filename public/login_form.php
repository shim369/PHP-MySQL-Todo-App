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

unset($_SESSION['msg'], $_SESSION['email'], $_SESSION['password']);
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
    <a href="<?= \APP_BASE_PATH ?>/login_form.php" class="brand">Todo App</a>
    <nav class="top-nav" aria-label="Header Navigation">
      <a href="https://github.com" target="_blank" rel="noopener noreferrer">GitHub</a>
      <a href="<?= \APP_BASE_PATH ?>/signup_form.php">Sign Up</a>
      <a href="#login" class="active" aria-current="page">Login</a>
    </nav>
  </header>

  <div class="workspace">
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
