create database Triply default character set utf8mb4 collate utf8mb4_hungarian_ci;

DROP TABLE IF EXISTS group_users;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS groups;
DROP TABLE IF EXISTS plan;

-- 1. Create groups without creator_id FK first
CREATE TABLE groups (
    id INT PRIMARY KEY AUTO_INCREMENT,
    group_name VARCHAR(255),
    max_users INT,
    current_users INT,
    creator_id INT
);

-- 2. Create plan
CREATE TABLE plan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    days INT,
    plan TEXT
);

-- 3. Create users (references groups and plan)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(250) NOT NULL,
    password VARCHAR(255) NOT NULL,
    interests VARCHAR(500) DEFAULT '',
    group_id INT DEFAULT NULL,
    plan_id INT DEFAULT NULL,
    FOREIGN KEY (group_id) REFERENCES groups (id),
    FOREIGN KEY (plan_id) REFERENCES plan (id)
);

-- 4. Now that users exists, add the FK on groups.creator_id
ALTER TABLE groups
    ADD CONSTRAINT fk_groups_creator
    FOREIGN KEY (creator_id) REFERENCES users (id);

-- 5. Create junction table
CREATE TABLE group_users (
    group_id INT NOT NULL,
    user_id INT NOT NULL,
    PRIMARY KEY (group_id, user_id),
    FOREIGN KEY (group_id) REFERENCES groups(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Test data: plan
INSERT INTO plan (days, plan) VALUES
(3, 'Day 1: Museums & Parliament | Day 2: Art Galleries & Ruin Bars | Day 3: Thermal Baths'),
(2, 'Day 1: Escape Room & Cinemas | Day 2: Board Games & Stand-up Comedy'),
(4, 'Day 1: Historical Sites | Day 2: Architecture Tour | Day 3: Concerts | Day 4: VR Gaming');

-- Test data: insert users first (with group_id NULL) so creator_id can reference them cleanly
INSERT INTO users (username, email, password, interests, group_id, plan_id) VALUES
('Tobi0915', 'tobi@example.com', '$2y$12$examplehash111111111111111111111111111111111111111', 'Art Galleries, Museums, Cinemas & Movies', NULL, 1),
('anna_k', 'anna@example.com', '$2y$12$examplehash222222222222222222222222222222222222222', 'Theater & Performing Arts, Art Galleries', NULL, 1),
('mark_dev', 'mark@example.com', '$2y$12$examplehash333333333333333333333333333333333333333', 'Video Games & Esports, Arcades & VR Gaming', NULL, 2),
('lilla99', 'lilla@example.com', '$2y$12$examplehash444444444444444444444444444444444444444', 'Board Games & Tabletop, Stand-up Comedy', NULL, 2),
('david_h', 'david@example.com', '$2y$12$examplehash555555555555555555555555555555555555555', 'Historical Sites, Architecture', NULL, 1),
('petra_m', 'petra@example.com', '$2y$12$examplehash666666666666666666666666666666666666666', 'Live Music & Concerts, Escape Rooms', NULL, 3),
('solo_user', 'solo@example.com', '$2y$12$examplehash777777777777777777777777777777777777777', 'Cocktail Bars & Speakeasies', NULL, NULL);

-- Test data: groups (creator_id references users.id)
INSERT INTO groups (group_name, max_users, current_users, creator_id) VALUES
('Budapest Explorers', 5, 3, 1),
('Tech & Coffee Crew', 4, 2, 3),
('Weekend Hikers', 6, 1, 6);

-- Backfill users.group_id now that groups exist
UPDATE users SET group_id = 1 WHERE id IN (1, 2, 5);
UPDATE users SET group_id = 2 WHERE id IN (3, 4);
UPDATE users SET group_id = 3 WHERE id = 6;

-- Test data: group_users
INSERT INTO group_users (group_id, user_id) VALUES
(1, 1),
(1, 2),
(1, 5),
(2, 3),
(2, 4),
(3, 6);