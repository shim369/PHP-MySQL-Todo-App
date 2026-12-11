ALTER TABLE todos
  ADD COLUMN user_id INT NULL AFTER id,
  ADD KEY idx_todos_user_id (user_id),
  ADD CONSTRAINT fk_todos_user
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;

-- Assign existing rows to their intended owner before making user_id NOT NULL.
-- Example, after replacing 1 with the correct users.id:
-- UPDATE todos SET user_id = 1 WHERE user_id IS NULL;
-- ALTER TABLE todos MODIFY user_id INT NOT NULL;
