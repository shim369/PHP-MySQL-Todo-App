-- テーブル作成
CREATE TABLE todo.users (
  id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id)
);

CREATE TABLE todo.todos (
  id INT NOT NULL AUTO_INCREMENT,
  user_id INT NOT NULL,
  is_done BOOL DEFAULT false,
  title VARCHAR(255) NOT NULL,
  urls VARCHAR(255),
  PRIMARY KEY (id),
  KEY idx_todos_user_id (user_id),
  CONSTRAINT fk_todos_user FOREIGN KEY (user_id) REFERENCES todo.users(id) ON DELETE CASCADE
);

CREATE TABLE todo.videos (
  yid INT NOT NULL AUTO_INCREMENT,
  youtubeId CHAR(11) NOT NULL,
  PRIMARY KEY (yid)
);