CREATE DATABASE skillbridge
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE skillbridge;
SET NAMES utf8mb4;
SET @previous_time_zone = @@session.time_zone;
SET SESSION time_zone = '+00:00';

CREATE TABLE users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('client','freelancer','admin','manager') NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY email (email)
) ENGINE=InnoDB AUTO_INCREMENT=40;

CREATE TABLE client_profiles (
    user_id INT UNSIGNED NOT NULL,
    organisation VARCHAR(255) NOT NULL DEFAULT '',
    about TEXT NOT NULL DEFAULT '',
    PRIMARY KEY (user_id),
    FOREIGN KEY (user_id) REFERENCES users (id)
) ENGINE=InnoDB;

CREATE TABLE freelancer_profiles (
    user_id INT UNSIGNED NOT NULL,
    skills TEXT NOT NULL,
    services TEXT NOT NULL,
    PRIMARY KEY (user_id),
    FOREIGN KEY (user_id) REFERENCES users (id)
) ENGINE=InnoDB;

CREATE TABLE ai_skills (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY name (name)
) ENGINE=InnoDB AUTO_INCREMENT=56;

CREATE TABLE ai_services (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY name (name)
) ENGINE=InnoDB AUTO_INCREMENT=23;

CREATE TABLE projects (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    client_id INT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    skills TEXT NOT NULL,
    budget INT NOT NULL CHECK (budget > 0),
    PRIMARY KEY (id),
    FOREIGN KEY (client_id) REFERENCES users (id)
) ENGINE=InnoDB AUTO_INCREMENT=19;

CREATE TABLE proposals (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    project_id INT UNSIGNED NOT NULL,
    freelancer_id INT UNSIGNED NOT NULL,
    price INT NOT NULL CHECK (price > 0),
    days INT NOT NULL CHECK (days > 0),
    accepted TINYINT NOT NULL DEFAULT 0 CHECK (accepted IN (0,1)),
    accepted_project_id INT UNSIGNED GENERATED ALWAYS AS (
        CASE WHEN accepted = 1 THEN project_id ELSE NULL END
    ) STORED,
    PRIMARY KEY (id),
    UNIQUE KEY project_id (project_id, freelancer_id),
    UNIQUE KEY accepted_project_id (accepted_project_id),
    FOREIGN KEY (project_id) REFERENCES projects (id),
    FOREIGN KEY (freelancer_id) REFERENCES users (id)
) ENGINE=InnoDB AUTO_INCREMENT=19;

CREATE TABLE project_skills (
    project_id INT UNSIGNED NOT NULL,
    skill_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (project_id, skill_id),
    FOREIGN KEY (project_id) REFERENCES projects (id),
    FOREIGN KEY (skill_id) REFERENCES ai_skills (id)
) ENGINE=InnoDB;

CREATE TABLE freelancer_skills (
    freelancer_id INT UNSIGNED NOT NULL,
    skill_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (freelancer_id, skill_id),
    FOREIGN KEY (freelancer_id) REFERENCES freelancer_profiles (user_id),
    FOREIGN KEY (skill_id) REFERENCES ai_skills (id)
) ENGINE=InnoDB;

CREATE TABLE freelancer_services (
    freelancer_id INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (freelancer_id, service_id),
    FOREIGN KEY (freelancer_id) REFERENCES freelancer_profiles (user_id),
    FOREIGN KEY (service_id) REFERENCES ai_services (id)
) ENGINE=InnoDB;

CREATE TABLE payments (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    project_id INT UNSIGNED NOT NULL,
    amount INT NOT NULL CHECK (amount > 0),
    receipt_key CHAR(32) NOT NULL,
    recorded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY receipt_key (receipt_key),
    FOREIGN KEY (project_id) REFERENCES projects (id)
) ENGINE=InnoDB AUTO_INCREMENT=18;

CREATE TABLE project_completions (
    project_id INT UNSIGNED NOT NULL,
    completed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (project_id),
    FOREIGN KEY (project_id) REFERENCES projects (id)
) ENGINE=InnoDB;

CREATE TABLE reviews (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    project_id INT UNSIGNED NOT NULL,
    reviewer_id INT UNSIGNED NOT NULL,
    recipient_id INT UNSIGNED NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    `comment` TEXT NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY project_id (project_id, reviewer_id),
    FOREIGN KEY (project_id) REFERENCES projects (id),
    FOREIGN KEY (reviewer_id) REFERENCES users (id),
    FOREIGN KEY (recipient_id) REFERENCES users (id)
) ENGINE=InnoDB AUTO_INCREMENT=19;

DELIMITER $$

CREATE TRIGGER check_project_client
BEFORE INSERT ON projects
FOR EACH ROW
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM users
        WHERE id = NEW.client_id AND role = 'client'
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Only a client can post a project';
    END IF;
END$$

CREATE TRIGGER check_proposal_freelancer
BEFORE INSERT ON proposals
FOR EACH ROW
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM users
        WHERE id = NEW.freelancer_id AND role = 'freelancer'
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Only a freelancer can submit a proposal';
    END IF;
END$$

DELIMITER ;

START TRANSACTION;

INSERT INTO users (id, name, email, password_hash, role) VALUES
(5,'Demo User 5','user5@example.invalid','!','client'),
(6,'Demo User 6','user6@example.invalid','!','freelancer'),
(7,'Demo User 7','user7@example.invalid','!','admin'),
(8,'Demo User 8','user8@example.invalid','!','manager'),
(9,'Demo User 9','user9@example.invalid','!','client'),
(10,'Demo User 10','user10@example.invalid','!','client'),
(11,'Demo User 11','user11@example.invalid','!','client'),
(12,'Demo User 12','user12@example.invalid','!','client'),
(13,'Demo User 13','user13@example.invalid','!','client'),
(14,'Demo User 14','user14@example.invalid','!','client'),
(15,'Demo User 15','user15@example.invalid','!','client'),
(16,'Demo User 16','user16@example.invalid','!','client'),
(17,'Demo User 17','user17@example.invalid','!','client'),
(18,'Demo User 18','user18@example.invalid','!','client'),
(19,'Demo User 19','user19@example.invalid','!','freelancer'),
(20,'Demo User 20','user20@example.invalid','!','freelancer'),
(21,'Demo User 21','user21@example.invalid','!','freelancer'),
(22,'Demo User 22','user22@example.invalid','!','freelancer'),
(23,'Demo User 23','user23@example.invalid','!','freelancer'),
(24,'Demo User 24','user24@example.invalid','!','freelancer'),
(25,'Demo User 25','user25@example.invalid','!','freelancer'),
(26,'Demo User 26','user26@example.invalid','!','freelancer'),
(27,'Demo User 27','user27@example.invalid','!','freelancer'),
(28,'Demo User 28','user28@example.invalid','!','freelancer');

INSERT INTO client_profiles (user_id, organisation, about) VALUES
(5,'BrightLeaf Bakery','Family run bakery expanding to online orders.'),
(9,'Hill Tea','Project goal: Forecast weekly tea orders by district.'),
(10,'Lotus Books','Project goal: Suggest books from reader preferences.'),
(11,'Bay Tours','Project goal: Group guest comments by topic.'),
(12,'Coast Foods','Project goal: Extract totals from supplier invoices.'),
(13,'Lake Apparel','Project goal: Flag fabric defects in production images.'),
(14,'Palm Logistics','Project goal: Estimate arrival times for delivery routes.'),
(15,'Reef Retail','Project goal: Identify products at risk of stockouts.'),
(16,'Cedar School','Project goal: Find lessons by question and topic.'),
(17,'Jade Hotels','Project goal: Show occupancy patterns by season.'),
(18,'Coral Crafts','Project goal: Suggest consistent categories for handmade items.');

INSERT INTO freelancer_profiles (user_id, skills, services) VALUES
(6,'React, Node.js, Express, PostgreSQL, REST APIs, Git, AWS','Web development, backend engineering'),
(19,'Python','Demand forecasting'),
(20,'SQL','Recommendation systems'),
(21,'NLP','Feedback analysis'),
(22,'OCR','Document extraction'),
(23,'OpenCV','Visual inspection'),
(24,'scikit-learn','Arrival prediction'),
(25,'pandas','Inventory analysis'),
(26,'Embeddings','Semantic search'),
(27,'Power BI','Business reporting'),
(28,'PyTorch','Text classification');

INSERT INTO ai_skills (id, name) VALUES
(1,'React'),(2,'Node.js'),(3,'Express'),(4,'PostgreSQL'),
(5,'REST APIs'),(6,'Git'),(7,'AWS'),(36,'LLM APIs'),
(37,'RAG'),(38,'vector databases'),(39,'Python'),(40,'prompt engineering'),
(41,'SQL'),(42,'NLP'),(43,'OCR'),(44,'OpenCV'),(45,'scikit-learn'),
(46,'pandas'),(47,'Embeddings'),(48,'Power BI'),(49,'PyTorch');

INSERT INTO ai_services (id, name) VALUES
(1,'Web development\r\nbackend engineering'),
(4,'Web development'),(5,'backend engineering'),(8,'Demand forecasting'),
(9,'Recommendation systems'),(10,'Feedback analysis'),(11,'Document extraction'),
(12,'Visual inspection'),(13,'Arrival prediction'),(14,'Inventory analysis'),
(15,'Semantic search'),(16,'Business reporting'),(17,'Text classification');

INSERT INTO projects (id, client_id, title, description, skills, budget) VALUES
(2,5,'Multi vendor marketplace dashboard','Build a vendor dashboard where sellers manage products, view orders, and see sales charts.','React, Node.js/Express, PostgreSQL, REST APIs',40000),
(3,5,'Customer support chatbot for a website','Chatbot answers FAQs from company docs and hands off to a human when unsure.','LLM APIs, RAG, vector databases, Python, prompt engineering',30000),
(4,9,'Tea order forecast','Forecast weekly tea orders by district','Python',20000),
(5,10,'Book recommender','Suggest books from reader preferences','SQL',22000),
(6,11,'Guest feedback report','Group guest comments by topic','NLP',24000),
(7,12,'Invoice reader','Extract totals from supplier invoices','OCR',26000),
(8,13,'Fabric defect detector','Flag fabric defects in production images','OpenCV',28000),
(9,14,'Delivery ETA model','Estimate arrival times for delivery routes','scikit-learn',30000),
(10,15,'Stock alert report','Identify products at risk of stockouts','pandas',32000),
(11,16,'Course search','Find lessons by question and topic','Embeddings',34000),
(12,17,'Booking trend dashboard','Show occupancy patterns by season','Power BI',36000),
(13,18,'Product label classifier','Suggest consistent categories for handmade items','PyTorch',38000);

INSERT INTO proposals (id, project_id, freelancer_id, price, days, accepted) VALUES
(2,2,6,37000,7,1),
(3,3,6,28000,7,0),
(4,4,19,18000,5,1),
(5,5,20,20000,6,1),
(6,6,21,22000,7,1),
(7,7,22,24000,8,1),
(8,8,23,26000,9,1),
(9,9,24,28000,10,1),
(10,10,25,30000,11,1),
(11,11,26,32000,12,1),
(12,12,27,34000,13,1),
(13,13,28,36000,14,1);

INSERT INTO project_skills (project_id, skill_id) VALUES
(2,1),(2,2),(2,3),(2,4),(2,5),
(3,36),(3,37),(3,38),(3,39),(3,40),
(4,39),(5,41),(6,42),(7,43),(8,44),
(9,45),(10,46),(11,47),(12,48),(13,49);

INSERT INTO freelancer_skills (freelancer_id, skill_id) VALUES
(6,1),(6,2),(6,3),(6,4),(6,5),(6,6),(6,7),
(19,39),(20,41),(21,42),(22,43),(23,44),
(24,45),(25,46),(26,47),(27,48),(28,49);

INSERT INTO freelancer_services (freelancer_id, service_id) VALUES
(6,4),(6,5),(19,8),(20,9),(21,10),(22,11),
(23,12),(24,13),(25,14),(26,15),(27,16),(28,17);

INSERT INTO payments (id, project_id, amount, receipt_key, recorded_at) VALUES
(1,2,10000,'e6e432a401fbbff8a8c1aa4d8b7371e2','2026-12-06 11:54:57'),
(2,2,27000,'87fe93b373b2f94ece894d6ed7f1e20e','2026-12-06 12:33:36'),
(3,4,18000,'38a349daf33211f18953020000000000','2026-12-08 18:07:24'),
(4,5,20000,'38a356a0f33211f18953020000000000','2026-12-08 18:07:24'),
(5,6,22000,'38a3572cf33211f18953020000000000','2026-12-08 18:07:24'),
(6,7,24000,'38a35772f33211f18953020000000000','2026-12-08 18:07:24'),
(7,8,26000,'38a357a4f33211f18953020000000000','2026-12-08 18:07:24'),
(8,9,28000,'38a357d6f33211f18953020000000000','2026-12-08 18:07:24'),
(9,10,30000,'38a35826f33211f18953020000000000','2026-12-08 18:07:24'),
(10,11,32000,'38a3584ef33211f18953020000000000','2026-12-08 18:07:24'),
(11,12,34000,'38a35880f33211f18953020000000000','2026-12-08 18:07:24'),
(12,13,36000,'38a358a8f33211f18953020000000000','2026-12-08 18:07:24');

INSERT INTO project_completions (project_id, completed_at) VALUES
(2,'2026-12-06 11:52:44'),
(4,'2026-12-08 18:07:24'),
(5,'2026-12-08 18:07:24'),
(6,'2026-12-08 18:07:24'),
(7,'2026-12-08 18:07:24'),
(8,'2026-12-08 18:07:24'),
(9,'2026-12-08 18:07:24'),
(10,'2026-12-08 18:07:24'),
(11,'2026-12-08 18:07:24'),
(12,'2026-12-08 18:07:24'),
(13,'2026-12-08 18:07:24');

INSERT INTO reviews (id, project_id, reviewer_id, recipient_id, rating, `comment`) VALUES
(2,2,6,5,5,'explanation of his needs were great'),
(3,2,5,6,4,'The dashboard was easy to use.'),
(4,4,9,19,5,'The demand forecasting work met our project goals.'),
(5,5,10,20,4,'The recommendation systems work met our project goals.'),
(6,6,11,21,5,'The feedback analysis work met our project goals.'),
(7,7,12,22,4,'The document extraction work met our project goals.'),
(8,8,13,23,5,'The visual inspection work met our project goals.'),
(9,9,14,24,4,'The arrival prediction work met our project goals.'),
(10,10,15,25,5,'The inventory analysis work met our project goals.'),
(11,11,16,26,4,'The semantic search work met our project goals.'),
(12,12,17,27,5,'The business reporting work met our project goals.'),
(13,13,18,28,4,'The text classification work met our project goals.');

COMMIT;

CREATE VIEW client_project_summary AS
SELECT
    u.id AS client_id,
    u.name AS client_name,
    COUNT(p.id) AS total_projects
FROM users AS u
LEFT JOIN projects AS p ON p.client_id = u.id
WHERE u.role = 'client'
GROUP BY u.id, u.name;

CREATE VIEW project_payment_summary AS
SELECT
    p.id AS project_id,
    p.title,
    pr.price AS agreed_price,
    COALESCE(SUM(pay.amount), 0) AS total_paid,
    pr.price - COALESCE(SUM(pay.amount), 0) AS balance
FROM projects AS p
JOIN proposals AS pr ON pr.project_id = p.id AND pr.accepted = 1
LEFT JOIN payments AS pay ON pay.project_id = p.id
GROUP BY p.id, p.title, pr.price;

CREATE FUNCTION freelancer_rating(p_freelancer_id INT UNSIGNED)
RETURNS DECIMAL(3,2)
READS SQL DATA
RETURN (
    SELECT AVG(r.rating)
    FROM reviews AS r
    JOIN users AS u ON u.id = r.recipient_id
    WHERE u.id = p_freelancer_id AND u.role = 'freelancer'
);

CREATE FUNCTION project_balance(p_project_id INT UNSIGNED)
RETURNS BIGINT
READS SQL DATA
RETURN (
    SELECT balance
    FROM project_payment_summary
    WHERE project_id = p_project_id
);

CREATE PROCEDURE list_client_projects(IN p_client_id INT UNSIGNED)
READS SQL DATA
SELECT id AS project_id, title, budget
FROM projects
WHERE client_id = p_client_id
ORDER BY id;

CREATE PROCEDURE list_project_payments(IN p_project_id INT UNSIGNED)
READS SQL DATA
SELECT recorded_at, amount
FROM payments
WHERE project_id = p_project_id
ORDER BY recorded_at, id;

SET SESSION time_zone = @previous_time_zone;
