-- ============================================
-- Create database
-- ============================================
CREATE DATABASE IF NOT EXISTS poseperfect;
USE poseperfect;

-- ============================================
-- Drop old tables
-- ============================================
DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS saved_poses;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS tutorials;
DROP TABLE IF EXISTS pose_guides;
DROP TABLE IF EXISTS blog_posts;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

-- ============================================
-- Roles table
-- ============================================
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE
);

-- ✅ Insert roles
INSERT INTO roles (id, role_name) VALUES
(1, 'admin'),
(2, 'user');

-- ============================================
-- Users table (linked to roles)
-- ============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT
);

-- ✅ Insert Admin (plain password: nikita@123)
-- ✅ Insert Admin (hashed password: nikita@123)
INSERT INTO users (name, email, password, role_id) VALUES
('Nikita Pawar','nikitapawar986@gmail.com','$2y$10$QYMhEnIEne5a/QbwvX9q9eurghZh.r3og.NKO90f/uG7S8Ikqz/Z2',1);

-- ✅ Insert Sample User (hashed password: user123)
INSERT INTO users (name, email, password, role_id) VALUES
('Test User','user@example.com',
 '$2y$10$zUhzM2QGG7lj3hCdbTYzv1Wk38W0Jf4SDnY7HRemlzU7H3frPuV9C',2);

-- ============================================
-- Blog posts
-- ============================================
CREATE TABLE blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO blog_posts (title, content, image) VALUES
('Top 10 Photography Tips', 'Learn the basics of light, angles, and framing...', 'sample1.jpg'),
('Best Camera Gear for Beginners', 'Check out our recommendations for 2025...', 'sample2.jpg');

-- ============================================
-- Pose guides
-- ============================================
CREATE TABLE pose_guides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO pose_guides (title, description, category, image) VALUES
('Casual Street Pose','Perfect for urban shoots.','Fashion','pose1.jpg'),
('Couple Romantic Pose','Ideal for pre-wedding photography.','Couples','pose2.jpg'),
('Model Side Look','Elegant fashion look.','Fashion','pose3.jpg'),
('Family Group Pose','Great for family portraits.','Family','pose4.jpg'),
('Professional Headshot','Ideal for business and LinkedIn.','Portrait','pose5.jpg');

-- ============================================
-- Tutorials
-- ============================================
CREATE TABLE tutorials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    youtube_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO tutorials (title, category, youtube_url) VALUES
('How to Use Natural Light','Lighting','https://www.youtube.com/watch?v=abcd1234'),
('Editing Basics in Lightroom','Editing','https://www.youtube.com/watch?v=wxyz5678');

-- ============================================
-- Contact messages
-- ============================================
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO contact_messages (name, email, subject, message) VALUES
('Nikita Pawar','nikita@example.com','Hello','Just testing the contact form.'),
('John Doe','john@example.com','Inquiry','Can you share more about photography basics?');

-- ============================================
-- Saved poses (linked to users)
-- ============================================
CREATE TABLE saved_poses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    image_url TEXT NOT NULL,
    filename VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ✅ Example saved poses
INSERT INTO saved_poses (user_id, title, image_url, filename) VALUES
(1, 'Casual Street Pose', 'pose1.jpg', 'pose1.jpg'),
(1, 'Couple Romantic Pose', 'pose2.jpg', 'pose2.jpg'),
(2, 'Family Group Pose', 'pose4.jpg', 'pose4.jpg');

-- ============================================
-- Password resets
-- ============================================
CREATE TABLE password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL
);

CREATE INDEX idx_email ON password_resets(email);
CREATE INDEX idx_token ON password_resets(token);

CREATE TABLE blogs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  image VARCHAR(255) DEFAULT 'assets/img/blog-fallback.jpg',
  link VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO blogs (title, description, image, link) VALUES
('Mastering the Art of Portrait Photography', 'Discover tips and techniques to capture stunning portraits that tell a story.', 'assets/img/blog1.jpg', 'https://example.com/portrait-photography'),
('10 Essential Camera Settings for Beginners', 'A comprehensive guide to understanding and using your camera settings effectively.', 'assets/img/blog2.jpg', 'https://example.com/camera-settings'),
('The Ultimate Guide to Landscape Photography', 'Learn how to capture breathtaking landscapes with our step-by-step guide.', 'assets/img/blog3.jpg', 'https://example.com/landscape-photography');  