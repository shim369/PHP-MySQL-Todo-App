# PHP × MySQL Todo App

**English** | [日本語](README.ja.md)

A Todo app written in plain PHP (no framework) with MySQL, user accounts and a Pomodoro timer.
After logging in you can manage tasks on one page, run a 25-minute work timer, and play a random YouTube video as background music.

![SYNTHESIS Todo app](screenshots/synthesis-todo-app.png)

| | Stack |
|---|---|
| Server | PHP (no framework) / PDO with prepared statements |
| Database | MySQL |
| Frontend | JavaScript (fetch for Ajax actions) / SCSS / Material Icons |

## Styles

The stylesheet is generated from `scss/style.scss` without a source map:

```sh
npx sass --no-source-map scss/style.scss css/style.css
```

The entry point uses Sass modules for design tokens, resets, shared and login styles, navigation, tasks, panels, integrations and responsive rules.

## Features

- **Accounts**: sign up and log in. Passwords are hashed with `password_hash` and checked with `password_verify`
- **Todos**: add (title and URL), toggle done, delete, and purge all completed tasks without reloading the page
- **Pomodoro timer**: 25-minute countdown with start, stop and reset, and a beep when time is up
- **YouTube**: a random video from a list is embedded on the page
- **Security**: CSRF token stored in the session, output escaped with `htmlspecialchars`, class autoloading with namespaces

## Getting started

Create the database and tables.

```sql
CREATE DATABASE todo CHARACTER SET utf8mb4;
USE todo;
CREATE TABLE todos (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  is_done BOOL DEFAULT false,
  title VARCHAR(255),
  urls VARCHAR(255)
);
CREATE TABLE videos (
  yid INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  youtubeId CHAR(11) NOT NULL
);
CREATE TABLE users (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  email VARCHAR(255) UNIQUE,
  password VARCHAR(255)
);
```

Copy `.env.example` to `.env` and set your local database credentials. `.env` is ignored by Git and must not contain credentials that are committed or shared. Values supplied by the server environment take precedence over `.env`.
The defaults are `mysql:host=localhost;dbname=todo;charset=utf8mb4`, `root` and an empty password.

Place the project at `htdocs/todo/` in XAMPP or MAMP (the links assume the `/todo/` path) and open `http://localhost/todo/`.
