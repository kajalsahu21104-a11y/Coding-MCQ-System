-- coding-mcq-system database dump for CODE-NOTES + CODE-NOTES_qun
-- Import this into database: coding_platform (or change USE statement)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;

-- If your DB name is not coding_platform, change the line below.
-- Alternatively, create the DB and import without this block.
CREATE DATABASE IF NOT EXISTS `coding_platform` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `coding_platform`;

-- ----------------------------
-- Table structure for CODE-NOTES
-- ----------------------------
CREATE TABLE IF NOT EXISTS `CODE-NOTES` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `color` VARCHAR(50) DEFAULT NULL,
  `icon` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Table structure for CODE-NOTES_qun
-- ----------------------------
CREATE TABLE IF NOT EXISTS `CODE-NOTES_qun` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `course_id` INT DEFAULT NULL,
  `question` TEXT NOT NULL,
  `option1` VARCHAR(255) DEFAULT NULL,
  `option2` VARCHAR(255) DEFAULT NULL,
  `option3` VARCHAR(255) DEFAULT NULL,
  `option4` VARCHAR(255) DEFAULT NULL,
  `correct_option` INT DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_course_id` (`course_id`),
  CONSTRAINT `fk_qun_course` FOREIGN KEY (`course_id`) REFERENCES `CODE-NOTES`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Seed data (same as backend/create-tables.php)
-- ----------------------------
-- To avoid duplicate inserts, either run on fresh DB or clear tables first.
-- Uncomment below if you want a clean re-import.
-- TRUNCATE TABLE `CODE-NOTES_qun`;
-- TRUNCATE TABLE `CODE-NOTES`;

INSERT INTO `CODE-NOTES` (`name`, `color`, `icon`) VALUES
  ('React JS Quiz', 'blue-500', 'fab fa-react'),
  ('Node JS Quiz', 'green-500', 'fab fa-node-js'),
  ('Test Node', 'emerald-500', 'fas fa-flask'),
  ('Node JS Practice', 'teal-500', 'fas fa-code');

-- Determine course IDs in a portable way
-- (MySQL user variables)
SET @react_id := (SELECT id FROM `CODE-NOTES` WHERE name='React JS Quiz' LIMIT 1);
SET @node_id  := (SELECT id FROM `CODE-NOTES` WHERE name='Node JS Quiz' LIMIT 1);
SET @test_id  := (SELECT id FROM `CODE-NOTES` WHERE name='Test Node' LIMIT 1);
SET @prac_id  := (SELECT id FROM `CODE-NOTES` WHERE name='Node JS Practice' LIMIT 1);

-- React JS Quiz questions (19 rows)
INSERT INTO `CODE-NOTES_qun`
  (`course_id`, `question`, `option1`, `option2`, `option3`, `option4`, `correct_option`)
VALUES
  (@react_id,'React kya hai?','Framework','Library','Language','OS',1),
  (@react_id,'JSX ka full form?','JavaScript XML','JSON','JS Extend','None',0),
  (@react_id,'React kis company ne banaya?','Google','Facebook','Microsoft','Amazon',1),
  (@react_id,'Component ka use?','Reuse','Speed','Design','All',3),
  (@react_id,'useState kya hai?','Hook','Function','Library','API',0),
  (@react_id,'Props ka use?','Data pass','CSS','Loop','None',0),
  (@react_id,'Virtual DOM kis ka part?','Angular','Vue','React','Node',2),
  (@react_id,'React file extension?','.js','.jsx','.html','.react',1),
  (@react_id,'useEffect ka use?','API Call','CSS','Loop','None',0),
  (@react_id,'React me event kaise likhte?','onclick','onClick','click','event',1),
  (@react_id,'React fast kyu hai?','Virtual DOM','HTML','CSS','JS',0),
  (@react_id,'React me routing ke liye?','axios','redux','react-router','vite',2),
  (@react_id,'Key prop use hota hai?','Form','List','Button','Input',1),
  (@react_id,'Fragment ka use?','Extra div','Multiple elements','CSS','None',1),
  (@react_id,'Controlled component?','State control','DOM','JS','None',0),
  (@react_id,'React me hooks use kab?','Class','Function','Both','None',1),
  (@react_id,'Default export ka syntax?','export','default','export default','module',2),
  (@react_id,'React app start command?','npm run','npm start','node app','react start',1),
  (@react_id,'State update ka method?','setState','update','change','None',0),
  (@react_id,'React me single root element?','Yes','No','Optional','None',0);

-- Node JS Quiz questions (20 rows)
-- (same array used for Test Node and Node JS Practice)
INSERT INTO `CODE-NOTES_qun`
  (`course_id`, `question`, `option1`, `option2`, `option3`, `option4`, `correct_option`)
VALUES
  (@node_id,'Node.js kya hai?','Framework','Runtime','Library','DB',1),
  (@node_id,'Node kis language par based?','Java','Python','JS','C++',2),
  (@node_id,'Node ka package manager?','pip','npm','yarn','both',3),
  (@node_id,'Node single threaded hai?','Yes','No','Both','Depends',0),
  (@node_id,'Server module?','fs','http','path','os',1),
  (@node_id,'Event loop ka use?','Async','CSS','HTML','None',0),
  (@node_id,'File read module?','http','fs','url','net',1),
  (@node_id,'Express kya hai?','Language','Framework','DB','Tool',1),
  (@node_id,'Non-blocking ka matlab?','Fast','Async','Slow','None',1),
  (@node_id,'Environment variable?','env','process.env','node.env','sys',1),
  (@node_id,'JSON full form?','Java Obj','JavaScript Object Notation','JS Online','None',1),
  (@node_id,'Middleware kya karta?','Request handle','CSS','DB','None',0),
  (@node_id,'Status code 200?','Error','Success','Redirect','Fail',1),
  (@node_id,'REST API full form?','Remote','Representational State Transfer','Ready','None',1),
  (@node_id,'npm init ka use?','Install','Create project','Run','Delete',1),
  (@node_id,'Callback function?','Sync','Async','Loop','None',1),
  (@node_id,'Node me import?','require','include','fetch','load',0),
  (@node_id,'Default port?','80','3000','5000','8080',1),
  (@node_id,'Node fast kyu?','V8','HTML','CSS','Server',0),
  (@node_id,'Database support?','MySQL','MongoDB','Both','None',2);

INSERT INTO `CODE-NOTES_qun`
  (`course_id`, `question`, `option1`, `option2`, `option3`, `option4`, `correct_option`)
VALUES
  (@test_id,'Node.js kya hai?','Framework','Runtime','Library','DB',1),
  (@test_id,'Node kis language par based?','Java','Python','JS','C++',2),
  (@test_id,'Node ka package manager?','pip','npm','yarn','both',3),
  (@test_id,'Node single threaded hai?','Yes','No','Both','Depends',0),
  (@test_id,'Server module?','fs','http','path','os',1),
  (@test_id,'Event loop ka use?','Async','CSS','HTML','None',0),
  (@test_id,'File read module?','http','fs','url','net',1),
  (@test_id,'Express kya hai?','Language','Framework','DB','Tool',1),
  (@test_id,'Non-blocking ka matlab?','Fast','Async','Slow','None',1),
  (@test_id,'Environment variable?','env','process.env','node.env','sys',1),
  (@test_id,'JSON full form?','Java Obj','JavaScript Object Notation','JS Online','None',1),
  (@test_id,'Middleware kya karta?','Request handle','CSS','DB','None',0),
  (@test_id,'Status code 200?','Error','Success','Redirect','Fail',1),
  (@test_id,'REST API full form?','Remote','Representational State Transfer','Ready','None',1),
  (@test_id,'npm init ka use?','Install','Create project','Run','Delete',1),
  (@test_id,'Callback function?','Sync','Async','Loop','None',1),
  (@test_id,'Node me import?','require','include','fetch','load',0),
  (@test_id,'Default port?','80','3000','5000','8080',1),
  (@test_id,'Node fast kyu?','V8','HTML','CSS','Server',0),
  (@test_id,'Database support?','MySQL','MongoDB','Both','None',2);

INSERT INTO `CODE-NOTES_qun`
  (`course_id`, `question`, `option1`, `option2`, `option3`, `option4`, `correct_option`)
VALUES
  (@prac_id,'Node.js kya hai?','Framework','Runtime','Library','DB',1),
  (@prac_id,'Node kis language par based?','Java','Python','JS','C++',2),
  (@prac_id,'Node ka package manager?','pip','npm','yarn','both',3),
  (@prac_id,'Node single threaded hai?','Yes','No','Both','Depends',0),
  (@prac_id,'Server module?','fs','http','path','os',1),
  (@prac_id,'Event loop ka use?','Async','CSS','HTML','None',0),
  (@prac_id,'File read module?','http','fs','url','net',1),
  (@prac_id,'Express kya hai?','Language','Framework','DB','Tool',1),
  (@prac_id,'Non-blocking ka matlab?','Fast','Async','Slow','None',1),
  (@prac_id,'Environment variable?','env','process.env','node.env','sys',1),
  (@prac_id,'JSON full form?','Java Obj','JavaScript Object Notation','JS Online','None',1),
  (@prac_id,'Middleware kya karta?','Request handle','CSS','DB','None',0),
  (@prac_id,'Status code 200?','Error','Success','Redirect','Fail',1),
  (@prac_id,'REST API full form?','Remote','Representational State Transfer','Ready','None',1),
  (@prac_id,'npm init ka use?','Install','Create project','Run','Delete',1),
  (@prac_id,'Callback function?','Sync','Async','Loop','None',1),
  (@prac_id,'Node me import?','require','include','fetch','load',0),
  (@prac_id,'Default port?','80','3000','5000','8080',1),
  (@prac_id,'Node fast kyu?','V8','HTML','CSS','Server',0),
  (@prac_id,'Database support?','MySQL','MongoDB','Both','None',2);

-- ----------------------------
-- USERS table (for login/register)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `phone` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `login_count` INT DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- RESULTS table (quiz attempts)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `results` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `course_id` INT NOT NULL,
  `score` INT NOT NULL,
  `total_questions` INT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  CONSTRAINT `fk_results_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_results_course` FOREIGN KEY (`course_id`) REFERENCES `CODE-NOTES`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed one demo user (password: demo123)
-- NOTE: password_verify expects bcrypt hash from PHP password_hash.
-- If you already have users, you can remove this insert.
INSERT INTO `users` (`name`,`email`,`phone`,`password`,`login_count`) VALUES
('Demo User','demo@example.com','9999999999',
'$2y$10$8mHhB6V7p9n3xv7kqJYx4u0u4sRjv1o7y1pO9kQpP2wE7wXq2JrCq',0)
ON DUPLICATE KEY UPDATE
  `name`=VALUES(`name`),
  `password`=VALUES(`password`),
  `login_count`=COALESCE(`login_count`,0);

COMMIT;

-- Done. You can verify counts with:
-- SELECT COUNT(*) FROM `CODE-NOTES`;
-- SELECT COUNT(*) FROM `CODE-NOTES_qun`;
-- SELECT COUNT(*) FROM `users`;
-- SELECT COUNT(*) FROM `results`;


