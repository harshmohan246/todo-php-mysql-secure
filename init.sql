
-- Create schema
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  is_done TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Optional demo user (password: demopass)
INSERT INTO users (email, password_hash)
VALUES ('demo@example.com', '$2y$10$k2o9kq9Q1Gvz3o8ZtZbL.O6b6rCw3z2QHnXx6/5rZ2IhK3ZlYqLzO') 
ON DUPLICATE KEY UPDATE email=email;

-- Sample tasks for demo user
INSERT INTO tasks (user_id, title, is_done)
SELECT id, 'Try the demo app', 0 FROM users WHERE email='demo@example.com';
