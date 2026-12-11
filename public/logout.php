<?php

namespace MyApp;

require_once(__DIR__ . '/../app/views/common.php');
require_once(__DIR__ . '/../app/UserLogic.php');

$logout = filter_input(INPUT_POST, 'logout');

if(!$logout) {
  exit('不正なリクエストです。');
}

$result = UserLogic::checkLogin();

if(!$result) {
  exit('セッションが切れましたので、ログインし直してください。');
}

UserLogic::logout();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>ログアウト | <?php echo \TODO_APP_TITLE; ?></title>
	<?php include(__DIR__ . '/../app/views/head.php') ?>
</head>
<body>
  <div id="app">
    <?php include(__DIR__ . '/../app/views/header.php') ?>
    <div class="container">
    <main class="main">
      <section class="add-list common-box">
            <div class="ttl-box">
              <h2>
              <span class="material-icons">logout</span><span class="ttl">Logout</span>
              </h2>
            </div>
            <ul id="list-ul">
              <li>ログアウトしました。</li>
            </ul>
      </section>
    </main>
    </div>
    </div>
	<?php include(__DIR__ . '/../app/views/common_footer.php') ?>
</body>
</html>