<?php
//CSRF対策、SESSIONを使った防御
session_start();

// Load local environment values without overriding values provided by the server.
$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile)) {
  $localEnv = parse_ini_file($envFile, false, INI_SCANNER_RAW);
  if ($localEnv === false) {
    throw new \RuntimeException('Unable to parse the .env file.');
  }
  foreach ($localEnv as $name => $value) {
    if (getenv($name) === false) {
      putenv($name . '=' . $value);
    }
  }
}

//PDOを使ってDBへアクセスするための定数定義
define('DSN', getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=todo;charset=utf8mb4');
define('DB_NAME', 'todo');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
// 動作環境をローカルから移す時のためにURLを定数にする
define('SITE_URL', 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));

$scriptDirectory = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '')));
define('APP_BASE_PATH', $scriptDirectory === '/' || $scriptDirectory === '.' ? '' : rtrim($scriptDirectory, '/'));


//自動でファイルを読み込む
//まだ読み込まれていないclassが使われるとclass名が無名関数の引数に入ってくるのでclass変数で受ける
spl_autoload_register(function ($class) {
  $prefix = 'MyApp\\';

  // ファイル名の先頭に名前空間のMyApp\がついているとファイルの読み込みエラーになるので、ファイル名＝クラス名の先頭に$prefixがついているかどうかで条件分岐
  if(strpos($class, $prefix) === 0) {
    // 引数の$classを使ってファイルを読み込むファイル名を定義。$prefix（名前空間）の文字列の長さ分だけ省いてファイル名とする
    $fileName = sprintf(__DIR__ . '/%s.php', substr($class,strlen($prefix)));
  
    // ファイルが存在するかどうかで条件分岐
    if (file_exists($fileName)) {
      //spl_autoload_registerを使うとファイルを重複して読み込むことはないので、require_onceからrequireに変更する
      require($fileName);
    } else {
      // ファイルが存在しなければエラーメッセージをファイル名つきで表示
      echo 'File not found: ' . $fileName;
      exit;
    }
  }


});