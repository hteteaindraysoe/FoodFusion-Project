SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Fix the database creation line
DROP DATABASE IF EXISTS foodfusion;
CREATE DATABASE foodfusion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE foodfusion;

-- Create user table with username field
CREATE TABLE users (
    user_id        INT AUTO_INCREMENT PRIMARY KEY,
    first_name     VARCHAR(50)          NOT NULL,
    last_name      VARCHAR(50)          NOT NULL,
    username       VARCHAR(50)          NOT NULL,
    email          VARCHAR(120)         NOT NULL,
    password_hash  VARCHAR(255)         NOT NULL,
    role           ENUM('member','admin') NOT NULL DEFAULT 'member',
    created_at     TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_login     TIMESTAMP           NULL,
    CONSTRAINT uq_users_email UNIQUE (email),
    CONSTRAINT uq_users_username UNIQUE (username)
) ENGINE=InnoDB;

-- ... rest of your SQL script remains the same ...

CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_username ON users(username);

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(60) NOT NULL,
    CONSTRAINT uq_categories_name UNIQUE (category_name)
) ENGINE=InnoDB;

CREATE TABLE dietary_preferences (
    pref_id INT AUTO_INCREMENT PRIMARY KEY,
    pref_name VARCHAR(60) NOT NULL,
    CONSTRAINT uq_pref_name UNIQUE (pref_name)
) ENGINE=InnoDB;

-- Recipe Collection
CREATE TABLE recipes (
    recipe_id  INT AUTO_INCREMENT PRIMARY KEY,
    title      VARCHAR(120)     NOT NULL,
    description TEXT            NULL,
    difficulty  ENUM('Easy','Medium','Hard') NOT NULL DEFAULT 'Easy',
    category_id INT             NULL,
    created_by  INT             NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_recipes_category
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
    ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_recipes_user
    FOREIGN KEY (created_by) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE INDEX idx_recipes_category ON recipes(category_id);
CREATE INDEX idx_recipes_created_by ON recipes(created_by);

-- Many to Many :recipe->dietary preference
CREATE TABLE recipe_dietary (
    recipe_id INT NOT NULL,
    pref_id INT NOT NULL,
    PRIMARY KEY (recipe_id, pref_id),
    CONSTRAINT fk_rd_recipe FOREIGN KEY (recipe_id)
    REFERENCES recipes(recipe_id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_rd_pref FOREIGN KEY (pref_id)
    REFERENCES dietary_preferences(pref_id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- Comments table
CREATE TABLE comments (
    comment_id INT AUTO_INCREMENT PRIMARY KEY,
    recipe_id INT NOT NULL,
    user_id INT NOT NULL,
    comment_text TEXT NOT NULL,
    comment_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comments_recipe FOREIGN KEY (recipe_id)
        REFERENCES recipes(recipe_id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_comments_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_comments_recipe ON comments(recipe_id);
CREATE INDEX idx_comments_user ON comments(user_id);

-- Community Cookbook (user-submitted)
CREATE TABLE community_recipes (
    community_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT            NULL,
    title        VARCHAR(120)   NOT NULL,
    content      TEXT           NULL, 
    status       ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    created_at   TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comm_user FOREIGN KEY (user_id)
     REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE INDEX idx_comm_user ON community_recipes(user_id);
CREATE INDEX idx_comm_status ON community_recipes(status);

-- Contact Us
CREATE TABLE contact_messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(120) NOT NULL,
    email       VARCHAR(120) NOT NULL,
    subject     VARCHAR(150) NULL,
    message     TEXT         NOT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE INDEX idx_contact_email ON contact_messages(email);

-- Events (for homepage carousel of cooking events)
CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    location VARCHAR(255) DEFAULT NULL,
    image_url VARCHAR(500) DEFAULT NULL,
    registration_link VARCHAR(500) DEFAULT NULL,
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)ENGINE=InnoDB;



-- security - login attempts for lockout (3 times fails in 3 mins)
CREATE TABLE login_attempts (
    attempt_id     INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT              NULL,
    attempt_time   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    success        TINYINT(1) NOT NULL,
    CONSTRAINT fk_attempt_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_attempt_user_time ON login_attempts(user_id, attempt_time);
CREATE INDEX idx_attempt_success ON login_attempts(success);

SET FOREIGN_KEY_CHECKS = 1;

-- Full recipe info
CREATE OR REPLACE VIEW v_recipe_full AS
SELECT r.recipe_id, r.title, r.description, r.difficulty,
        c.category_name,
        u.user_id AS creator_id,
        CONCAT(u.first_name, ' ', u.last_name) AS creator_name,
        r.created_at
FROM recipes r 
LEFT JOIN categories c ON r.category_id = c.category_id
LEFT JOIN users u ON r.created_by = u.user_id;

-- Failed login count in last 3 mins
CREATE OR REPLACE VIEW v_failed_logins_3min AS
SELECT la.user_id,
    COUNT(*) AS failed_in_3min
FROM login_attempts la
WHERE la.success = 0
AND la.attempt_time > (NOW() - INTERVAL 3 MINUTE)
GROUP BY la.user_id;

-- Data for quick testing
INSERT INTO categories (category_name) VALUES
('Asian'), ('Italian'), ('Mexican'), ('Fusion');

INSERT INTO dietary_preferences (pref_name) VALUES
('Vegetarian'), ('Vegan'), ('Gluten-Free'), ('Halal');

-- Demo admin user (password hash for 'Admin123!' - generate via PHP password_hash)
INSERT INTO users (first_name, last_name, username, email, password_hash, role)
VALUES ('Admin','User', 'adminuser', 'admin@foodfusion.test',
        '$2y$10$CX8iU9uGmV4QwZ9xJcGkpeB1lYH9oM1Z8i0o8rj9vcpWQ77Qn5i2u','admin');

-- Demo recipe
INSERT INTO recipes (title, description, difficulty, category_id, created_by)
VALUES ('Garlic Butter Shrimp', 'Quick pan-seared shrimp with garlic butter.', 'Easy', 4, 1);

INSERT INTO recipe_dietary (recipe_id, pref_id) VALUES (1,1);

--  Recipes need is_featured + is_approved
ALTER TABLE recipes 
  ADD COLUMN IF NOT EXISTS is_featured TINYINT(1) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS is_approved TINYINT(1) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS date_created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;


ALTER TABLE recipes
ADD COLUMN media_url VARCHAR(255) AFTER description,
ADD COLUMN media_type ENUM('image', 'video') DEFAULT 'image' AFTER media_url;


INSERT INTO events (title, description, event_date, location, image_url, registration_link, is_featured)
VALUES (
    'FoodFusion Live Cooking Workshop',
    'Join us for an interactive cooking session with top chefs.',
    '2025-09-15 18:00:00',
    'Yangon Culinary Center',
    'uploads/workshop.jpeg',
    'https://foodfusion.com/register.php',
    TRUE
);


ALTER TABLE events
ADD COLUMN type ENUM('event', 'news') NOT NULL DEFAULT 'event' AFTER title;

INSERT INTO events (title, type, description, image_url, registration_link) VALUES
('The Rise of Plant-Based Desserts', 'news', 'Explore the delicious world of vegan sweets and how they are revolutionizing the dessert industry.', 'uploads/img5.jpeg', 'https://pregelamerica.com/blog/the-growth-of-vegan-desserts/'),
('Fermentation: Ancient Art, Modern Kitchen', 'news', 'Dive into the health benefits and simple techniques of fermenting your own foods at home.', 'uploads/img6.jpeg', 'https://www.vikhrolicucina.com/food-lab/kitchen-stories/the-art-of-fermentation-ancient-techniques-and-modern-innovations/');