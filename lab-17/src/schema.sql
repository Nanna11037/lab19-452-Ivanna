CREATE TABLE `groups` (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    group_id INT UNSIGNED NULL,
    FOREIGN KEY (group_id)
        REFERENCES `groups` (id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO `groups` (name) VALUES
    ('Група А'),
    ('Група Б');
INSERT INTO students (name, group_id) VALUES
    ('Студент 1', 1),
    ('Студент 2', 1),
    ('Студент 3', NULL);

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, email) VALUES
('ivan', 'ivan@example.com'),
('maria', 'maria@example.com'),
('petro', 'petro@example.com');