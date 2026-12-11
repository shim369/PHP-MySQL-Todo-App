<?php

// 開発の規模が大きくなるとクラス名が衝突しないように名前空間を設定しておく
namespace MyApp;

class Todo
{
  // コンストトラクタに渡す$pdoはプロパティとして保持して他のメソッドで使うためにここで宣言しておく
  private \PDO $pdo;
  private int $userId;
  //引数に$pdoを渡したコンストラクタを定義
  public function __construct(\PDO $pdo, int $userId)
  {
    // 引数をプロパティに代入する
    $this->pdo = $pdo;
    $this->userId = $userId;
    //CSRF対策。 トークンを作ってセッションに仕込む
    Token::create();
  }
  //processPost()メソッドを定義する
  public function processPost()
  {
    // formが送信された時にデータを追加したいので、サーバー変数を調べてREQUEST_METHODがPOSTであれば、データを追加する
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // フォーム送信時に送られたトークンとセッションのトークンが一致するか調べる
      Token::validate();
      // フォーム送信時に送られたクエリ文字列を取得する
      $action = filter_input(INPUT_GET, 'action');
      //actionの値によって処理を振り分ける
      switch ($action) {
        case 'add':
          $id = $this->add();
          header('Content-Type: application/json');
          echo json_encode(['id' => $id]);
          break;
        case 'toggle':
          $isDone = $this->toggle();
          header('Content-Type: application/json');
          echo json_encode(['is_done' => $isDone]);
          break;
        case 'update':
          $this->update();
          break;
        case 'delete':
          $this->delete();
          break;
        case 'purge':
          $this->purge();
          break;
        case 'addYoutube':
          $ytId = $this->addYoutube();
          header('Content-Type: application/json');
          echo json_encode(['youtubeId' => $ytId]);
          break;
        default:
          exit;
      }

      exit;
    }
  }

  // データの追加処理の定義
  private function add()
  {
    // データの取得し、前後に半角空白があればtrimで除去する
    $title = trim(filter_input(INPUT_POST, 'title') ?? '');
    $urls = trim(filter_input(INPUT_POST, 'urls') ?? '');
    // タイトルが空文字であれば追加の必要がないので、処理をストップ
    if ($title === '' || !$this->isSafeTaskUrl($urls)) {
      http_response_code(400);
      exit;
    }
    // 空文字でなければデータを追加する。prepareメソッドでSQL文を指定する。
    // INSERTでレコードを挿入。
    $stmt = $this->pdo->prepare("INSERT INTO todos (user_id,title,urls) VALUES (:user_id,:title,:urls)");
    // 値を紐づけるために、型の指定ができるbindValueを使用し、titleのプレースホルダーに対して、titleの値を割り当て、文字列型を指定する。
    $stmt->bindValue('user_id', $this->userId, \PDO::PARAM_INT);
    $stmt->bindValue('title', $title, \PDO::PARAM_STR);
    $stmt->bindValue('urls', $urls, \PDO::PARAM_STR);
    // レコードの追加を実行
    $stmt->execute();
    return (int) $this->pdo->lastInsertId();
  }

  private function toggle() {
    //送信されてきたidを取得する
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id) {
      http_response_code(400);
      exit;
    }

    $stmt = $this->pdo->prepare("SELECT is_done FROM todos WHERE id = :id AND user_id = :user_id");
    $stmt->bindValue('id', $id, \PDO::PARAM_INT);
    $stmt->bindValue('user_id', $this->userId, \PDO::PARAM_INT);
    $stmt->execute();
    $todo = $stmt->fetch();
    if (empty($todo)) {
      http_response_code(404);
      exit;
    }
  //チェックボッスに変化があると（チェックを入れると）チェックボックスのformでidが送信され、テーブルのis_doneカラムにtrueが入る。formの送信イベントはmain.jsに記載。
    $stmt = $this->pdo->prepare("UPDATE todos SET is_done = NOT is_done WHERE id = :id AND user_id = :user_id");
    $stmt->bindValue('id', $id, \PDO::PARAM_INT);
    $stmt->bindValue('user_id', $this->userId, \PDO::PARAM_INT);
    $stmt->execute();

    return (bool) !$todo->is_done;
  }

  private function update()
  {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $title = trim(filter_input(INPUT_POST, 'title') ?? '');
    $urls = trim(filter_input(INPUT_POST, 'urls') ?? '');
    if (!$id || $title === '' || !$this->isSafeTaskUrl($urls)) {
      http_response_code(400);
      exit;
    }

    $stmt = $this->pdo->prepare("UPDATE todos SET title = :title, urls = :urls WHERE id = :id AND user_id = :user_id");
    $stmt->bindValue('title', $title, \PDO::PARAM_STR);
    $stmt->bindValue('urls', $urls, \PDO::PARAM_STR);
    $stmt->bindValue('id', $id, \PDO::PARAM_INT);
    $stmt->bindValue('user_id', $this->userId, \PDO::PARAM_INT);
    $stmt->execute();
    if ($stmt->rowCount() === 0) {
      $exists = $this->pdo->prepare("SELECT 1 FROM todos WHERE id = :id AND user_id = :user_id");
      $exists->bindValue('id', $id, \PDO::PARAM_INT);
      $exists->bindValue('user_id', $this->userId, \PDO::PARAM_INT);
      $exists->execute();
      if (!$exists->fetchColumn()) {
        http_response_code(404);
      }
    }
  }

  private function isSafeTaskUrl(string $url): bool
  {
    if ($url === '') {
      return true;
    }

    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    return filter_var($url, FILTER_VALIDATE_URL) !== false && in_array($scheme, ['http', 'https'], true);
  }

  private function delete() {
    //送信されてきたidを取得する
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id) {
      http_response_code(400);
      exit;
    }
    //チェックボッスに変化があると（チェックを入れると）チェックボックスのformでidが送信され、テーブルのis_doneカラムにtrueが入る。formの送信イベントはmain.jsに記載。idなどの「値」を埋め込むSQLの場合、セキュリティのために、プリペアドステートメントでSQLを安全に処理できるようにする。
    $stmt = $this->pdo->prepare("DELETE FROM todos WHERE id = :id AND user_id = :user_id");
    //>execute()で値を埋め込むだけだと、文字列になるので、明示的に型を指定する場合、bindValueで型指定する
    $stmt->bindValue('id', $id, \PDO::PARAM_INT);
    $stmt->bindValue('user_id', $this->userId, \PDO::PARAM_INT);
    //値を埋め込む処理。//execute関数とは、PHPの標準関数でプリペアドステートメントを実行する際に使われる関数です。プリペアドステートメントは、SQL文で値が変わる可能性がある箇所に対して、変数のように別の文字列を入れておき、後で置き換える仕組みです。SQLインジェクションの対策としても使われています。
    $stmt->execute();
    if ($stmt->rowCount() === 0) {
      http_response_code(404);
    }
  }

  private function purge()
  {
    //ログイン中のユーザーが所有する完了済みタスクだけを削除する
    $stmt = $this->pdo->prepare("DELETE FROM todos WHERE user_id = :user_id AND is_done = 1");
    $stmt->bindValue('user_id', $this->userId, \PDO::PARAM_INT);
    $stmt->execute();
  }



  //DBにアクセスしデータを取得する関数に定義
  public function getAll()
  {
    // PDOからまだdoneになっていないレコードを取得
    $stmt = $this->pdo->prepare("SELECT * FROM todos WHERE user_id = :user_id ORDER BY id DESC");
    $stmt->bindValue('user_id', $this->userId, \PDO::PARAM_INT);
    $stmt->execute();
    // SQL文の結果が帰ってくる
    $todos = $stmt->fetchAll();
    return $todos;
  }

  private function addYoutube(): ?string
  {
    $youtubeId = trim(filter_input(INPUT_POST, 'youtubeId') ?? '');
    if($youtubeId === '') {
      return null;
    }
    if (!preg_match('/\A[A-Za-z0-9_-]{11}\z/', $youtubeId)) {
      http_response_code(400);
      exit;
    }
    $stmt = $this->pdo->prepare("INSERT INTO videos (youtubeId) VALUES (:youtubeId)");
    $stmt->bindValue('youtubeId', $youtubeId, \PDO::PARAM_STR);
    $stmt->execute();
    return $youtubeId;
  }

  public function getVideoAll()
  {
    $stmt = $this->pdo->query("SELECT youtubeId FROM videos ORDER BY yid ASC");
    //fetchAll()ですべてのyoutubeIdカラムのデータを配列として返す
    $youtubes = $stmt->fetchAll();
    $ids = array_column($youtubes, 'youtubeId');
    $json_array = json_encode($ids,JSON_UNESCAPED_UNICODE);
    return $json_array;
  }

}