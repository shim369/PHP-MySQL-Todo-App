<?php

namespace MyApp;

require_once(__DIR__ . '/../app/views/common.php');
require_once(__DIR__ . '/../app/UserLogic.php');

$authPageTitle = 'ログアウト';
$authHeading = 'Logout';
$authActionLabel = 'ログインへ戻る';
$authActionUrl = \APP_BASE_PATH . '/login_form.php';
$authError = false;

$logout = filter_input(INPUT_POST, 'logout');
if (!$logout) {
  http_response_code(400);
  $authError = true;
  $authMessages = ['ログアウトリクエストが無効です。'];
} elseif (!UserLogic::checkLogin()) {
  http_response_code(401);
  $authError = true;
  $authMessages = ['セッションが切れています。ログインし直してください。'];
} else {
  UserLogic::logout();
  $authMessages = ['ログアウトしました。'];
}

require(__DIR__ . '/../app/views/auth_message.php');
