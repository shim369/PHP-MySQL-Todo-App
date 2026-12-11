<?php
namespace MyApp;
require_once(__DIR__ . '/config.php');
function connect()
{
    try {
        $pdo = new \PDO(DSN, DB_USER, DB_PASS, [
          \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
          \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
        ]);
        return $pdo;
      } catch (\PDOException $e) {
        error_log('Database connection failed: ' . $e->getMessage());
        http_response_code(500);
        exit('データベースに接続できません。');
    }
}