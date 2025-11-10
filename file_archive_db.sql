-- ===============================
-- TABLE: users
-- ===============================
CREATE TABLE users (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    PRIMARY KEY (id)
) ENGINE=InnoDB;

-- ===============================
-- TABLE: files
-- ===============================
CREATE TABLE files (
    id INT NOT NULL AUTO_INCREMENT,
    filename VARCHAR(255) NOT NULL,
    user_id INT NOT NULL,
    uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===============================
-- TABLE: activity_log (opsional)
-- ===============================
CREATE TABLE activity_log (
    id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    activity VARCHAR(255) NOT NULL,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===============================
-- INSERT DEFAULT ADMIN USER
-- email: admin@local
-- password: ADMIN2024
-- ===============================

INSERT INTO users (name, email, password, role)
VALUES (
    'Administrator',
    'admin@local',
    '$2y$10$qXmMAwUilTwVlxH.DjjOouN48WwSw/zF17nlZTmZozeJ8dgBwmLDG', 
    'admin'
);
