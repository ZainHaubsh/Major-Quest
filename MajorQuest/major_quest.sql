CREATE DATABASE IF NOT EXISTS major_quest
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE major_quest;
CREATE TABLE `assignment_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `assignment_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `grade` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `status` enum('submitted','graded','returned') NOT NULL DEFAULT 'submitted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `assignment_submissions` (`id`, `assignment_id`, `student_id`, `file_url`, `submitted_at`, `grade`, `feedback`, `status`) VALUES
(2, 2, 4, 'submissions/zain_contact_form.zip', '2025-09-12 18:59:39', 95.00, 'Clean code and proper validation. Well done!', 'graded');

CREATE TABLE `badges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `badge_name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `badges` (`id`, `badge_name`, `description`, `image_url`) VALUES
(1, 'Fast Learner', 'Completed first course quickly.', 'badges/fast.png'),
(2, 'Reviewer', 'Left a helpful review.', 'badges/review.png'),
(3, 'Fast Learner', 'Completed first module quickly.', 'badges/fast.png'),
(4, 'Reviewer', 'Left a helpful course review.', 'badges/reviewer.png');


CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `syllabus` text DEFAULT NULL,
  `syllabus_file` varchar(255) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `instructor_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','approved','denied') NOT NULL DEFAULT 'pending',
  `progress` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `courses` (`id`, `title`, `description`, `syllabus`, `syllabus_file`, `duration`, `instructor_id`, `status`, `progress`, `created_at`, `updated_at`) VALUES
(5, 'Intro to PHP', 'Learn PHP basics: syntax, forms, and DB access.', 'Variables → Arrays → Loops → Forms → PDO/MySQLi → Sessions', NULL, '6 weeks', 5, 'approved', 45, '2025-09-12 18:59:38', '2025-09-12 18:59:38'),
(6, 'Database Fundamentals', 'Relational modeling and SQL queries.', 'ERD → Normalization → SELECT/JOIN → Indexing → Transactions', NULL, '8 weeks', 5, 'approved', 20, '2025-09-12 18:59:38', '2025-09-12 18:59:38'),
(7, 'new', 's', 's', NULL, '3', 5, 'approved', 0, '2025-09-12 19:01:37', '2025-09-12 19:02:25');

CREATE TABLE `courses_student` (
`student_id` bigint(20) unsigned
,`course_id` bigint(20) unsigned
,`status` enum('pending','approved','denied')
,`progress` tinyint(3) unsigned
,`enrolled_at` datetime
);

CREATE TABLE `course_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `course_assignments` (`id`, `course_id`, `title`, `description`, `file_url`, `due_date`, `created_at`) VALUES
(2, 5, 'Contact Form Mini-Project', 'Build a PHP contact form with validation and POST handling.', NULL, '2025-09-22', '2025-09-12 18:59:39');


CREATE TABLE `course_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `uploaded_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `course_documents` (`id`, `course_id`, `title`, `file_url`, `uploaded_at`) VALUES
(2, 5, 'PHP Cheat Sheet', 'docs/php_cheatsheet.pdf', '2025-09-12 18:59:39'),
(3, 6, 'SQL Joins Reference', 'docs/sql_joins.png', '2025-09-12 18:59:39');

CREATE TABLE `course_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `course_reviews` (`id`, `course_id`, `user_id`, `rating`, `comment`, `created_at`) VALUES
(3, 5, 4, 5, 'Clear explanations and practical examples!', '2025-09-12 18:59:39');

CREATE TABLE `course_tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `test_url` varchar(255) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `course_tests` (`id`, `course_id`, `title`, `test_url`, `due_date`, `created_at`) VALUES
(2, 6, 'SQL Basics Test', 'tests/sql_basics.pdf', '2025-09-30', '2025-09-12 18:59:39');

CREATE TABLE `feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `feedback` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `feedback` (`id`, `name`, `email`, `feedback`, `created_at`) VALUES
(1, 'Charlie User', 'charlie@example.com', 'Love the platform! Please add more courses.', '2025-09-12 18:53:47'),
(2, 'Zain', 'z@g.c', 'Loving the platform so far — more DB practice, please!', '2025-09-12 18:59:39');

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `receiver_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `sent_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `course_id`, `message`, `sent_at`) VALUES
(3, 4, 5, 5, 'Thank you for today’s session!', '2025-09-12 18:59:39'),
(4, 5, 4, 5, 'You’re welcome — keep practicing arrays.', '2025-09-12 18:59:39'),
(5, 4, 5, 6, 'hello', '2025-09-12 19:00:37');


CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `trial_start_date` date DEFAULT NULL,
  `trial_end_date` date DEFAULT NULL,
  `subscription_status` enum('inactive','active','cancelled') NOT NULL DEFAULT 'inactive',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `payments` (`id`, `user_id`, `course_id`, `payment_method`, `trial_start_date`, `trial_end_date`, `subscription_status`, `created_at`) VALUES
(3, 4, 5, 'paypal', '2025-09-12', '2025-09-19', 'active', '2025-09-12 18:59:38'),
(4, 4, 6, 'visa', '2025-09-12', '2025-09-19', 'inactive', '2025-09-12 18:59:38');


CREATE TABLE `platform_usage_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `activity_type` enum('login','logout','enrollment','payment','quiz','assignment','review','message','profile_update','admin_action') NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `quizzes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `total_points` decimal(6,2) NOT NULL DEFAULT 0.00,
  `time_limit_min` smallint(5) UNSIGNED DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `quizzes` (`id`, `course_id`, `title`, `description`, `total_points`, `time_limit_min`, `is_published`, `created_at`, `updated_at`) VALUES
(2, 5, 'PHP Basics Quiz', 'Covers variables, echo/print, and arrays.', 10.00, 15, 1, '2025-09-12 18:59:39', '2025-09-12 18:59:39');

CREATE TABLE `quiz_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attempt_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `selected_option_id` bigint(20) UNSIGNED DEFAULT NULL,
  `answer_text` text DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT NULL,
  `points_awarded` decimal(6,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `quiz_answers` (`id`, `attempt_id`, `question_id`, `selected_option_id`, `answer_text`, `is_correct`, `points_awarded`) VALUES
(1, 1, 2, 5, NULL, 1, 2.00),
(2, 1, 3, NULL, NULL, NULL, NULL),
(3, 1, 4, NULL, 'echo \"Hello\";', NULL, NULL);


CREATE TABLE `quiz_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quiz_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `started_at` datetime NOT NULL DEFAULT current_timestamp(),
  `finished_at` datetime DEFAULT NULL,
  `score` decimal(6,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `quiz_attempts` (`id`, `quiz_id`, `user_id`, `started_at`, `finished_at`, `score`) VALUES
(1, 2, 4, '2025-09-12 18:59:39', NULL, NULL);

CREATE TABLE `quiz_options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `option_text` text NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `quiz_options` (`id`, `question_id`, `option_text`, `is_correct`) VALUES
(4, 2, '$_GET', 0),
(5, 2, '$_POST', 1),
(6, 2, '$_SERVER', 0),
(7, 3, 'Indexed arrays', 1),
(8, 3, 'Associative arrays', 1),
(9, 3, 'Circular arrays', 0),
(10, 3, 'Constant arrays', 0);

CREATE TABLE `quiz_questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quiz_id` bigint(20) UNSIGNED NOT NULL,
  `question_text` text NOT NULL,
  `question_type` enum('single','multiple','text') NOT NULL DEFAULT 'single',
  `points` decimal(6,2) NOT NULL DEFAULT 1.00,
  `q_order` int(10) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question_text`, `question_type`, `points`, `q_order`) VALUES
(2, 2, 'Which superglobal contains POST form data?', 'single', 2.00, 1),
(3, 2, 'Which of the following are valid PHP array types?', 'multiple', 3.00, 2),
(4, 2, 'Write one function that outputs text to the browser.', 'text', 5.00, 3);


CREATE TABLE `student_courses` (
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','approved','denied') NOT NULL DEFAULT 'pending',
  `progress` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `enrolled_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `student_courses` (`student_id`, `course_id`, `status`, `progress`, `enrolled_at`) VALUES
(4, 5, 'approved', 40, '2025-09-12 18:59:38'),
(4, 6, 'approved', 0, '2025-09-12 18:59:38');

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','instructor','admin') NOT NULL DEFAULT 'student',
  `notifications_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `about_me` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `notifications_enabled`, `about_me`, `created_at`, `updated_at`) VALUES
(4, 'zain', 'z@g.c', '$2y$10$ic4QvXAHF7m2XJdVFCWCC.bda.SlI/TrRDqIMi85LBQHd3h6o3rB2', 'student', 0, 'BIT student exploring different majors through hands-on courses.', '2025-09-12 18:55:26', '2025-09-12 18:59:38'),
(5, 'zaid', 'zd@g.c', '$2y$10$mPMNrmPUWpTf7JmE6pIDFOIyL4tTr1qzLQXXSmIj14QCMAk7pp8vO', 'instructor', 0, 'Web dev instructor focusing on PHP/MySQL and practical projects.', '2025-09-12 18:55:40', '2025-09-12 18:59:38'),
(6, 'admin', 'a@g.c', '$2y$10$8zZxFIHSITOswhjkfSF7TOBFPtptyPZrcaakranP8akRYVLl2g4Ee', 'admin', 0, NULL, '2025-09-12 18:55:49', '2025-09-12 18:55:49');

CREATE TABLE `user_badges` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `badge_id` bigint(20) UNSIGNED NOT NULL,
  `awarded_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `user_badges` (`user_id`, `badge_id`, `awarded_at`) VALUES
(4, 3, '2025-09-12 18:59:39'),
(4, 4, '2025-09-12 18:59:39');

CREATE TABLE `v_course_ratings` (
`course_id` bigint(20) unsigned
,`avg_rating` decimal(7,4)
,`review_count` bigint(21)
);

CREATE TABLE `wishlist` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `added_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `wishlist` (`user_id`, `course_id`, `added_at`) VALUES
(4, 6, '2025-09-12 18:59:39'),
(4, 7, '2025-09-12 19:10:35');

DROP TABLE IF EXISTS `courses_student`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `courses_student`  AS SELECT `student_courses`.`student_id` AS `student_id`, `student_courses`.`course_id` AS `course_id`, `student_courses`.`status` AS `status`, `student_courses`.`progress` AS `progress`, `student_courses`.`enrolled_at` AS `enrolled_at` FROM `student_courses` ;


DROP TABLE IF EXISTS `v_course_ratings`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_course_ratings`  AS SELECT `c`.`id` AS `course_id`, coalesce(avg(`r`.`rating`),0) AS `avg_rating`, count(`r`.`id`) AS `review_count` FROM (`courses` `c` left join `course_reviews` `r` on(`r`.`course_id` = `c`.`id`)) GROUP BY `c`.`id` ;

ALTER TABLE `assignment_submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_asub_student_assignment` (`student_id`,`assignment_id`),
  ADD KEY `fk_asub_assignment` (`assignment_id`),
  ADD KEY `ix_asub_status` (`status`);

ALTER TABLE `badges`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_courses_status` (`status`),
  ADD KEY `ix_courses_instructor` (`instructor_id`),
  ADD KEY `ix_courses_title` (`title`);

ALTER TABLE `course_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_asg_course` (`course_id`);

ALTER TABLE `course_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_doc_course` (`course_id`);

ALTER TABLE `course_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_cr_course` (`course_id`),
  ADD KEY `ix_cr_user` (`user_id`);

ALTER TABLE `course_tests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_test_course` (`course_id`);

ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_msg_receiver` (`receiver_id`),
  ADD KEY `ix_msg_course_time` (`course_id`,`sent_at`),
  ADD KEY `ix_msg_parties` (`sender_id`,`receiver_id`,`sent_at`);

ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pay_course` (`course_id`),
  ADD KEY `ix_pay_user_status` (`user_id`,`subscription_status`),
  ADD KEY `ix_pay_trial_end` (`trial_end_date`);

ALTER TABLE `platform_usage_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_activity_user` (`user_id`,`created_at`),
  ADD KEY `ix_activity_type` (`activity_type`);

ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_quiz_course` (`course_id`),
  ADD KEY `ix_quiz_pub` (`is_published`);

ALTER TABLE `quiz_answers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_qans_attempt_question` (`attempt_id`,`question_id`),
  ADD KEY `fk_qans_question` (`question_id`),
  ADD KEY `fk_qans_option` (`selected_option_id`);

ALTER TABLE `quiz_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_qatt_quiz` (`quiz_id`),
  ADD KEY `ix_qatt_user_quiz` (`user_id`,`quiz_id`);

ALTER TABLE `quiz_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_qo_question` (`question_id`);

ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_qq_order` (`quiz_id`,`q_order`);

ALTER TABLE `student_courses`
  ADD PRIMARY KEY (`student_id`,`course_id`),
  ADD KEY `ix_sc_course_status` (`course_id`,`status`),
  ADD KEY `ix_sc_student_status` (`student_id`,`status`),
  ADD KEY `ix_sc_progress` (`student_id`,`course_id`,`progress`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `ix_users_role` (`role`);

ALTER TABLE `user_badges`
  ADD PRIMARY KEY (`user_id`,`badge_id`),
  ADD KEY `fk_ub_badge` (`badge_id`),
  ADD KEY `ix_ub_user` (`user_id`);

ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`user_id`,`course_id`),
  ADD KEY `fk_wl_course` (`course_id`);

ALTER TABLE `assignment_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `badges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

ALTER TABLE `course_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `course_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `course_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `course_tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `platform_usage_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `quiz_options`
--
ALTER TABLE `quiz_options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD CONSTRAINT `fk_asub_assignment` FOREIGN KEY (`assignment_id`) REFERENCES `course_assignments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_asub_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_courses_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_assignments`
--
ALTER TABLE `course_assignments`
  ADD CONSTRAINT `fk_asg_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_documents`
--
ALTER TABLE `course_documents`
  ADD CONSTRAINT `fk_doc_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_reviews`
--
ALTER TABLE `course_reviews`
  ADD CONSTRAINT `fk_cr_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_tests`
--
ALTER TABLE `course_tests`
  ADD CONSTRAINT `fk_test_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_msg_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_msg_receiver` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_msg_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_pay_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pay_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `platform_usage_logs`
--
ALTER TABLE `platform_usage_logs`
  ADD CONSTRAINT `fk_activity_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `fk_quiz_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD CONSTRAINT `fk_qans_attempt` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_qans_option` FOREIGN KEY (`selected_option_id`) REFERENCES `quiz_options` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_qans_question` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD CONSTRAINT `fk_qatt_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_qatt_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_options`
--
ALTER TABLE `quiz_options`
  ADD CONSTRAINT `fk_qo_question` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD CONSTRAINT `fk_qq_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_courses`
--
ALTER TABLE `student_courses`
  ADD CONSTRAINT `fk_sc_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sc_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_badges`
--
ALTER TABLE `user_badges`
  ADD CONSTRAINT `fk_ub_badge` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ub_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `fk_wl_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_wl_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
