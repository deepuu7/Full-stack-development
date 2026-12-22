-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 20, 2026 at 02:39 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np02cs4a250086`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `announcement_id` int(11) NOT NULL,
  `announcement_date` date DEFAULT NULL,
  `title` varchar(180) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`announcement_id`, `announcement_date`, `title`, `description`, `image_path`, `image_alt`) VALUES
(1, '2026-12-10', 'Networking Workshop Open for Registration', 'Join our hands-on session about IP addresses and web servers.', 'images/course-networking.jpg', 'Network diagram'),
(2, '2026-12-15', 'New Video Lessons Added', 'Ten new videos on responsive design and CSS Grid are available.', NULL, NULL),
(3, '2026-12-20', 'Winter Study Marathon', 'Study together online with classmates.', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  `level_id` int(11) DEFAULT NULL,
  `module_count` int(11) DEFAULT NULL,
  `duration_weeks` int(11) DEFAULT NULL,
  `learning_url` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `title`, `description`, `image_path`, `image_alt`, `type_id`, `level_id`, `module_count`, `duration_weeks`, `learning_url`) VALUES
(1, 'HTML & CSS Foundations', 'Learn HTML, CSS, Flexbox, Grid and responsive design.', 'images/course-html-css.jpg', 'HTML tag symbol', 1, 1, 6, 6, 'https://developer.mozilla.org/en-US/docs/Learn_web_development'),
(2, 'Python Basics', 'Learn variables, loops, functions and small projects.', 'images/course-python.jpg', 'Python code editor', 2, 1, 8, 8, 'https://docs.python.org/3/tutorial/'),
(3, 'Database Systems', 'Design tables and write SQL queries.', 'images/course-database.jpg', 'Database cylinders', 3, 2, 7, 7, 'https://www.w3schools.com/sql/'),
(4, 'UI & UX Design', 'Understand colour, layout and usability.', 'images/course-ui-design.jpg', 'UI design illustration', 4, 1, 5, 5, 'https://www.interaction-design.org/literature/topics/ui-design'),
(5, 'Data Structures', 'Learn arrays, stacks, queues and trees.', 'images/course-data-structures.jpg', 'Binary tree diagram', 5, 2, 9, 9, 'https://www.geeksforgeeks.org/data-structures/');

-- --------------------------------------------------------

--
-- Table structure for table `course_levels`
--

CREATE TABLE `course_levels` (
  `level_id` int(11) NOT NULL,
  `level_name` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `course_levels`
--

INSERT INTO `course_levels` (`level_id`, `level_name`) VALUES
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `course_resources`
--

CREATE TABLE `course_resources` (
  `course_id` int(11) NOT NULL,
  `resource_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `course_resources`
--

INSERT INTO `course_resources` (`course_id`, `resource_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resource_view`
-- (See below for the actual view)
--
CREATE TABLE `course_resource_view` (
`CourseName` varchar(150)
,`ResourceName` varchar(150)
,`resource_url` varchar(500)
);

-- --------------------------------------------------------

--
-- Table structure for table `course_types`
--

CREATE TABLE `course_types` (
  `type_id` int(11) NOT NULL,
  `type_name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `course_types`
--

INSERT INTO `course_types` (`type_id`, `type_name`) VALUES
(5, 'Computer Science'),
(3, 'Data'),
(4, 'Design'),
(1, 'Featured'),
(2, 'Programming');

-- --------------------------------------------------------

--
-- Table structure for table `Customers`
--

CREATE TABLE `Customers` (
  `CustomerID` int(11) NOT NULL,
  `CustomerName` varchar(100) DEFAULT NULL,
  `CustomerCity` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `deadlines`
--

CREATE TABLE `deadlines` (
  `deadline_id` int(11) NOT NULL,
  `deadline_title` varchar(150) DEFAULT NULL,
  `due_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `deadlines`
--

INSERT INTO `deadlines` (`deadline_id`, `deadline_title`, `due_date`) VALUES
(1, 'HTML & CSS Workshop', '2026-12-05'),
(2, 'Python Quiz', '2026-12-12'),
(3, 'Database Assignment', '2026-12-18');

-- --------------------------------------------------------

--
-- Table structure for table `media_items`
--

CREATE TABLE `media_items` (
  `media_id` int(11) NOT NULL,
  `media_title` varchar(150) DEFAULT NULL,
  `media_type` enum('image','video','audio') DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `media_items`
--

INSERT INTO `media_items` (`media_id`, `media_title`, `media_type`, `file_path`, `description`) VALUES
(1, 'Learning Path Image', 'image', 'images/learning-path.jpg', 'Learn, Practice, Build, Review and Share'),
(2, 'Platform Tour', 'video', 'media/platform-tour.mp4', 'StudyNest platform tour'),
(3, 'Focus Music', 'audio', 'media/study-focus-music.mp3', 'Calm instrumental study music');

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `resource_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `resource_url` varchar(500) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `resources`
--

INSERT INTO `resources` (`resource_id`, `title`, `resource_url`, `category_id`) VALUES
(1, 'MDN: HTML Guide', 'https://developer.mozilla.org/en-US/docs/Web/HTML', 1),
(2, 'MDN: CSS Guide', 'https://developer.mozilla.org/en-US/docs/Web/CSS', 1),
(3, 'W3C Web Standards', 'https://www.w3.org/standards/webdesign/', 1),
(4, 'Flexbox Guide', 'https://css-tricks.com/snippets/css/a-guide-to-flexbox/', 2),
(5, 'CSS Grid Guide', 'https://css-tricks.com/snippets/css/complete-guide-grid/', 2),
(6, 'Responsive Design Basics', 'https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/CSS_layout/Responsive_Design', 2),
(7, 'freeCodeCamp', 'https://www.freecodecamp.org/', 3),
(8, 'Flexbox Froggy', 'https://flexboxfroggy.com/', 3),
(9, 'CSS Grid Garden', 'https://cssgridgarden.com/', 3);

-- --------------------------------------------------------

--
-- Table structure for table `resource_categories`
--

CREATE TABLE `resource_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `resource_categories`
--

INSERT INTO `resource_categories` (`category_id`, `category_name`) VALUES
(2, 'Cheat Sheets'),
(3, 'Practice Sites'),
(1, 'Reference Guides');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`announcement_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `type_id` (`type_id`),
  ADD KEY `level_id` (`level_id`);

--
-- Indexes for table `course_levels`
--
ALTER TABLE `course_levels`
  ADD PRIMARY KEY (`level_id`),
  ADD UNIQUE KEY `level_name` (`level_name`);

--
-- Indexes for table `course_resources`
--
ALTER TABLE `course_resources`
  ADD PRIMARY KEY (`course_id`,`resource_id`),
  ADD KEY `resource_id` (`resource_id`);

--
-- Indexes for table `course_types`
--
ALTER TABLE `course_types`
  ADD PRIMARY KEY (`type_id`),
  ADD UNIQUE KEY `type_name` (`type_name`);

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `deadlines`
--
ALTER TABLE `deadlines`
  ADD PRIMARY KEY (`deadline_id`);

--
-- Indexes for table `media_items`
--
ALTER TABLE `media_items`
  ADD PRIMARY KEY (`media_id`);

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
  ADD PRIMARY KEY (`resource_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `resource_categories`
--
ALTER TABLE `resource_categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `course_levels`
--
ALTER TABLE `course_levels`
  MODIFY `level_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `course_types`
--
ALTER TABLE `course_types`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `deadlines`
--
ALTER TABLE `deadlines`
  MODIFY `deadline_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `media_items`
--
ALTER TABLE `media_items`
  MODIFY `media_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `resource_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `resource_categories`
--
ALTER TABLE `resource_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- --------------------------------------------------------

--
-- Structure for view `course_resource_view`
--
DROP TABLE IF EXISTS `course_resource_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np02cs4a250086`@`localhost` SQL SECURITY DEFINER VIEW `course_resource_view`  AS SELECT `courses`.`title` AS `CourseName`, `resources`.`title` AS `ResourceName`, `resources`.`resource_url` AS `resource_url` FROM ((`courses` join `course_resources` on(`courses`.`course_id` = `course_resources`.`course_id`)) join `resources` on(`course_resources`.`resource_id` = `resources`.`resource_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`type_id`) REFERENCES `course_types` (`type_id`),
  ADD CONSTRAINT `courses_ibfk_2` FOREIGN KEY (`level_id`) REFERENCES `course_levels` (`level_id`);

--
-- Constraints for table `course_resources`
--
ALTER TABLE `course_resources`
  ADD CONSTRAINT `course_resources_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`),
  ADD CONSTRAINT `course_resources_ibfk_2` FOREIGN KEY (`resource_id`) REFERENCES `resources` (`resource_id`);

--
-- Constraints for table `resources`
--
ALTER TABLE `resources`
  ADD CONSTRAINT `resources_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `resource_categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
