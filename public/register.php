<?php

namespace MyApp;

require_once(__DIR__ . '/../app/views/common.php');
require_once(__DIR__ . '/../app/config.php');
require_once(__DIR__ . '/../app/UserLogic.php');
require_once(__DIR__ . '/../app/Token.php');

$errs = [];
if (!Token::isValid()) {
  http_response_code(400);
  $authPageTitle = 'ユーザー登録';
  $authHeading = 'Registration Error';
  $authMessages = ['リクエストが無効です。登録画面からやり直してください。'];
  $authActionLabel = '登録画面へ戻る';
  $authActionUrl = \APP_BASE_PATH . '/signup_form.php';
  $authError = true;
  require(__DIR__ . '/../app/views/auth_message.php');
  exit;
}
unset($_SESSION['token']);

$username = trim((string) filter_input(INPUT_POST, 'username'));
if ($username === '') {
  $errs[] = 'ユーザー名を記入してください。';
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
if (!$email) {
  $errs[] = '有効なメールアドレスを記入してください。';
}

$password = (string) filter_input(INPUT_POST, 'password');
if (!preg_match('/\A[a-z\d]{8,100}\z/i', $password)) {
  $errs[] = 'パスワードは英数字8文字以上100文字以下にしてください';
}

$passwordConfirmation = (string) filter_input(INPUT_POST, 'password_conf');
if ($password !== $passwordConfirmation) {
  $errs[] = '確認用パスワードと異なっています';
}

if ($errs === []) {
  $created = UserLogic::createUser([
    'username' => $username,
    'email' => $email,
    'password' => $password,
  ]);
  if (!$created) {
    $errs[] = '登録に失敗しました';
  }
}

$authPageTitle = 'ユーザー登録';
$authError = $errs !== [];
$authHeading = $authError ? 'Registration Error' : 'Sign up complete';
$authMessages = $authError ? $errs : ['ユーザー登録が完了しました。'];
$authActionLabel = $authError ? '登録画面へ戻る' : 'ログインする';
$authActionUrl = \APP_BASE_PATH . ($authError ? '/signup_form.php' : '/login_form.php');

require(__DIR__ . '/../app/views/auth_message.php');
