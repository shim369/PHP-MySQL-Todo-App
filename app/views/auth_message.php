<?php
/** @var string $authPageTitle */
/** @var string $authHeading */
/** @var list<string> $authMessages */
/** @var bool $authError */
/** @var string $authActionLabel */
/** @var string $authActionUrl */
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title><?= \MyApp\Utils::h($authPageTitle); ?> | <?= \TODO_APP_TITLE; ?></title>
  <?php include(__DIR__ . '/head.php'); ?>
</head>
<body class="auth-page">
  <header class="topbar">
    <a href="<?= \APP_BASE_PATH ?>/login_form.php" class="brand">Todo App</a>
    <nav class="top-nav" aria-label="Header Navigation">
      <a href="https://github.com" target="_blank" rel="noopener noreferrer">GitHub</a>
      <a href="<?= \APP_BASE_PATH ?>/signup_form.php">Sign Up</a>
      <a href="<?= \APP_BASE_PATH ?>/login_form.php">Login</a>
    </nav>
  </header>

  <div class="workspace">
    <main class="auth-stage">
      <div class="card-wrapper auth-message-wrapper">
        <div class="bg-shape-tl" aria-hidden="true"></div>
        <div class="bg-shape-tr" aria-hidden="true"></div>
        <div class="bg-shape-bl" aria-hidden="true"></div>

        <section class="auth-card auth-message-card" aria-labelledby="formHeading">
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
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <?php if ($authError): ?>
                  <circle cx="12" cy="12" r="9"/>
                  <path d="M12 8v5m0 3h.01"/>
                <?php else: ?>
                  <path d="m5 12 4 4L19 6"/>
                <?php endif; ?>
              </svg>
              <h1 class="form-title" id="formHeading"><?= \MyApp\Utils::h($authHeading); ?></h1>
            </div>
          </div>

          <div class="status-toast visible<?= $authError ? ' error' : ''; ?>" role="<?= $authError ? 'alert' : 'status'; ?>" aria-live="polite">
            <span class="status-dot" aria-hidden="true"></span>
            <div>
              <?php foreach ($authMessages as $message): ?>
                <p><?= \MyApp\Utils::h($message); ?></p>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="submit-row auth-message-actions">
            <a class="btn-submit auth-message-link" href="<?= \MyApp\Utils::h($authActionUrl); ?>"><?= \MyApp\Utils::h($authActionLabel); ?></a>
          </div>
        </section>
      </div>
    </main>
  </div>
</body>
</html>
