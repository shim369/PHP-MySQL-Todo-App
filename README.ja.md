# PHP × MySQL Todo App

[English](README.md) | **日本語**

フレームワークを使わずに素の PHP と MySQL で作った、ユーザー登録とポモドーロタイマーつきの Todo アプリです。
ログインすると、1つの画面でタスクを管理しながら、25分の作業タイマーを動かし、ランダムな YouTube 動画を BGM として流せます。

![Todo App の画面](screenshots/todo-app-dashboard.png)
![Todo App サインアップ画面](screenshots/todo-app-signup.png)
![Todo App ログアウト画面](screenshots/todo-app-logout.png)

| | 技術 |
|---|---|
| サーバー | PHP(フレームワークなし)/ PDO のプリペアドステートメント |
| データベース | MySQL |
| フロントエンド | JavaScript(fetch による Ajax)/ SCSS / Material Icons |

## CSSの生成

`scss/style.scss` からソースマップを出力せずにCSSを生成します。

```sh
npx sass --no-source-map scss/style.scss public/css/style.css
```

エントリーポイントから、デザイントークン・リセット・認証画面の共通スタイルとサインアップ専用スタイル・ナビゲーション・タスク・パネル・連携機能・レスポンシブ規則のSassモジュールを読み込みます。

## 機能

- **アカウント**: 新規登録とログイン。Todoはアカウントごとに分離し、パスワードは `password_hash` でハッシュ化して `password_verify` で照合
- **Todo**: 追加(タイトルと URL)・完了の切り替え・削除・完了分の一括削除を、ページを再読み込みせずに行う
- **ポモドーロタイマー**: 初期値25分のカウントダウン(スタート・ストップ・リセット)。設定で時間を変更でき、時間になると音で知らせる
- **表示と設定**: 左側のアイコンで全タスク・未完了タスクを切り替え、設定でタイマーの時間とライト・ダークテーマを変更。設定はブラウザーに保存
- **YouTube**: 動画をランダムに選んで表示。登録された動画がない場合は同梱の一覧を使い、IDを追加すると登録した動画から選択
- **セキュリティ**: セッションに入れた CSRF トークンの照合、`htmlspecialchars` による出力のエスケープ、名前空間つきのクラスの自動読み込み

## 起動方法

データベースとテーブルを作ります。

```sql
CREATE DATABASE todo CHARACTER SET utf8mb4;
USE todo;
CREATE TABLE users (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);
CREATE TABLE todos (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  is_done BOOL DEFAULT false,
  title VARCHAR(255) NOT NULL,
  urls VARCHAR(255),
  INDEX idx_todos_user_id (user_id),
  CONSTRAINT fk_todos_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE videos (
  yid INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  youtubeId CHAR(11) NOT NULL
);
```

Todo は作成したアカウントに紐づきます。既存DBでは [`mysql/migrations/001_add_todo_user_scope.sql`](mysql/migrations/001_add_todo_user_scope.sql) を実行し、既存行の `user_id` に正しい所有者のIDを設定してから `NOT NULL` に変更してください。未割当の行は削除されず、どのアカウントにも表示されません。

`.env.example` を `.env` にコピーし、ローカルDBの接続情報を設定してください。`.env` はGit管理対象外です。認証情報をコミットしたり共有したりしないでください。サーバー環境変数が設定されている場合は `.env` より優先されます。
初期値は `mysql:host=localhost;dbname=todo;charset=utf8mb4`・`root`・空のパスワードです。

プロジェクトルートには非公開のPHPコードや設定が含まれます。Webからアクセスできるのは `public/` だけにしてください。プロジェクトルートでPHPのローカルサーバーを起動します。

```sh
php -S 127.0.0.1:8080 -t public
```

`http://127.0.0.1:8080/` を開きます。XAMPP や MAMP を使う場合は、仮想ホストのドキュメントルートをこのプロジェクトの `public/` に設定し、プロジェクトルートは一般公開用のWebルートの外に置いてください。

| ディレクトリ | 用途 |
|---|---|
| `app/` | PHPクラス・設定・共通ビュー(非公開) |
| `public/` | Webドキュメントルート、画面、CSS、JavaScript |
| `mysql/` | データベーススキーマ |
| `scss/` | Sassソースモジュール |
