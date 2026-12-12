# PHP × MySQL Todo App

**English** | [日本語](README.ja.md)

A Todo app written in plain PHP (no framework) with MySQL, user accounts and a Pomodoro timer.
After logging in you can manage tasks on one page, run a 25-minute work timer, and play a random YouTube video as background music.

![Todo App dashboard](screenshots/todo-app-dashboard.png)
![Todo App signup page](screenshots/todo-app-signup.png)
![Todo App logout confirmation](screenshots/todo-app-logout.png)

| | Stack |
|---|---|
| Server | PHP (no framework) / PDO with prepared statements |
| Database | MySQL |
| Frontend | JavaScript (fetch for Ajax actions) / SCSS / Material Icons |

## Styles

The stylesheet is generated from `scss/style.scss` without a source map:

```sh
npx sass --no-source-map scss/style.scss public/css/style.css
```

The entry point uses Sass modules for design tokens, resets, shared authentication styles, signup-specific adjustments, navigation, tasks, panels, integrations and responsive rules.

## Features

- **Accounts**: sign up and log in, with each account restricted to its own todos. Passwords are hashed with `password_hash` and checked with `password_verify`
- **Todos**: add (title and URL), toggle done, delete, and purge all completed tasks without reloading the page
- **Pomodoro timer**: countdown (25 minutes by default) with start, stop and reset, an adjustable duration, and a beep when time is up
- **Views and settings**: switch between all and in-progress tasks; adjust the timer and light/dark theme in settings, saved in the browser
- **YouTube**: a random video is embedded from the bundled list until video IDs are added; after that, registered videos are used
- **Security**: CSRF token stored in the session, output escaped with `htmlspecialchars`, class autoloading with namespaces

## Getting started

Create the database and tables.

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

Each Todo belongs to the account that created it. For an existing database, run [`mysql/migrations/001_add_todo_user_scope.sql`](mysql/migrations/001_add_todo_user_scope.sql), then assign any legacy rows to their correct account before making `user_id` `NOT NULL`. Rows left unassigned are hidden from all accounts and are not deleted.

Copy `.env.example` to `.env` and set your local database credentials. `.env` is ignored by Git and must not contain credentials that are committed or shared. Values supplied by the server environment take precedence over `.env`.
The defaults are `mysql:host=localhost;dbname=todo;charset=utf8mb4`, `root` and an empty password.

The project root contains private PHP code and configuration; only `public/` is intended to be web-accessible. Start the local PHP server from the project root:

```sh
php -S 127.0.0.1:8080 -t public
```

Then open `http://127.0.0.1:8080/`. For XAMPP or MAMP, point a virtual host's document root to this project's `public/` directory and keep the project root outside the general web root.

| Directory | Purpose |
|---|---|
| `app/` | PHP classes, configuration and shared views; not web-accessible |
| `public/` | Web document root, page entry points, CSS and JavaScript |
| `mysql/` | Database schema |
| `scss/` | Sass source modules |
