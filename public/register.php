<?php

namespace MyApp;

require_once(__DIR__ . '/../app/views/common.php');
require_once(__DIR__ . '/../app/config.php');
require_once(__DIR__ . '/../app/UserLogic.php');
require_once(__DIR__ . '/../app/Token.php');

$errs = [];

//トークンがない、もしくは一致しない場合、処理を中止
Token::validate();
// if(!isset($_SESSION['token']) || $token !== $_SESSION['token']) {
//   exit('不正なリクエスト');
// }
//二重送信対策
unset($_SESSION['token']);

//validate
if(!$username = trim((string) filter_input(INPUT_POST, 'username'))) {
  $errs[] = 'ユーザー名を記入してください。';
}
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
if(!$email) {
  $errs[] = '有効なメールアドレスを記入してください。';
}
$password = (string) filter_input(INPUT_POST, 'password');
//正規表現でバリデートする
//8文字以上100文字以下の英数字だった場合はOK
if(!preg_match("/\A[a-z\d]{8,100}\z/i", $password)) {
  $errs[] = 'パスワードは英数字8文字以上100文字以下にしてください';
}
$password_conf = (string) filter_input(INPUT_POST, 'password_conf');
if($password !== $password_conf) {
  $errs[] = '確認用パスワードと異なっています';
}
//エラーがなければユーザー登録
if(count($errs) === 0) {
  $hasCreated = UserLogic::createUser([
    'username' => $username,
    'email' => $email,
    'password' => $password,
  ]);

  if(!$hasCreated) {
    $errs[] = '登録に失敗しました';
  }
}

$result = UserLogic::checkLogin();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>ユーザー登録完了画面 | <?php echo \TODO_APP_TITLE; ?></title>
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
              <span class="material-icons">account_circle</span><span class="ttl">ユーザー登録</span>
              </h2>
              <a href="./signup_form.php" class="btn red">Back</a>
            </div>
  <?php if(count($errs) > 0): ?>
    <?php foreach($errs as $err): ?>
      <p><?php echo Utils::h($err); ?></p>
    <?php endforeach ?>
  <?php else: ?>
    <p>ユーザー登録が完了しました。</p>
  <?php endif ?>
      </section>
    </main>
    </div>
    </div>
	<?php include(__DIR__ . '/../app/views/common_footer.php') ?>
</body>
</html>