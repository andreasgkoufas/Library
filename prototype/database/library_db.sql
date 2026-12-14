-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 14, 2026 at 08:15 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET FOREIGN_KEY_CHECKS = 0;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `library_db`
--
CREATE DATABASE IF NOT EXISTS `library_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `library_db`;

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
CREATE TABLE `books` (
  `book_id` int(10) UNSIGNED NOT NULL,
  `isbn` varchar(17) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `author` varchar(150) NOT NULL,
  `publisher` varchar(120) DEFAULT NULL,
  `publication_year` smallint(5) UNSIGNED DEFAULT NULL,
  `category` varchar(60) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('available','reserved','loaned') NOT NULL DEFAULT 'available',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `isbn`, `title`, `author`, `publisher`, `publication_year`, `category`, `description`, `status`, `created_at`) VALUES
(1, '978-960-03-3950-5', 'Ο Καπετάν Μιχάλης', 'Νίκος Καζαντζάκης', 'Καζαντζάκη', 1953, 'Λογοτεχνία', 'Μυθιστόρημα με φόντο την Κρήτη του 19ου αιώνα.', 'available', '2026-12-14 21:03:46'),
(2, '978-960-03-3951-2', 'Βίος και Πολιτεία του Αλέξη Ζορμπά', 'Νίκος Καζαντζάκης', 'Καζαντζάκη', 1946, 'Λογοτεχνία', 'Το γνωστότερο μυθιστόρημα του συγγραφέα.', 'available', '2026-12-14 21:03:46'),
(3, '978-960-16-0001-1', 'Η Φόνισσα', 'Αλέξανδρος Παπαδιαμάντης', 'Εστία', 1903, 'Λογοτεχνία', 'Νουβέλα για τη ζωή στη Σκιάθο.', 'available', '2026-12-14 21:03:46'),
(4, '978-0-13-235088-4', 'Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, 'Πληροφορική', 'Αρχές γραφής καθαρού και συντηρήσιμου κώδικα.', 'available', '2026-12-14 21:03:46'),
(5, '978-0-201-63361-0', 'Design Patterns', 'Gamma, Helm, Johnson, Vlissides', 'Addison-Wesley', 1994, 'Πληροφορική', 'Κλασικά πρότυπα σχεδίασης λογισμικού.', 'available', '2026-12-14 21:03:46'),
(6, '978-1-4919-1866-1', 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', 'O\'Reilly', 2018, 'Πληροφορική', 'Εισαγωγή στην ανάπτυξη δυναμικών ιστοσελίδων.', 'available', '2026-12-14 21:03:46'),
(7, '978-0-06-231609-7', 'Sapiens', 'Yuval Noah Harari', 'Harper', 2015, 'Ιστορία', 'Σύντομη ιστορία του ανθρώπινου είδους.', 'available', '2026-12-14 21:03:46'),
(8, '978-0-553-38016-3', 'A Brief History of Time', 'Stephen Hawking', 'Bantam', 1988, 'Επιστήμη', 'Το σύμπαν από τη Μεγάλη Έκρηξη ως τις μαύρες τρύπες.', 'available', '2026-12-14 21:03:46'),
(9, '978-960-505-001-0', 'Οδύσσεια', 'Όμηρος', 'Ζήτρος', 2010, 'Κλασικά', 'Το ομηρικό έπος σε νεοελληνική απόδοση.', 'available', '2026-12-14 21:03:46'),
(10, '978-960-505-001-0', 'Οδύσσεια', 'Όμηρος', 'Ζήτρος', 2010, 'Κλασικά', 'Δεύτερο αντίτυπο.', 'available', '2026-12-14 21:03:46'),
(11, '978-0-14-118776-1', '1984', 'George Orwell', 'Penguin', 1949, 'Λογοτεχνία', 'Δυστοπικό μυθιστόρημα.', 'available', '2026-12-14 21:03:46'),
(12, '978-0-7432-7356-5', 'The Great Gatsby', 'F. Scott Fitzgerald', 'Scribner', 1925, 'Λογοτεχνία', 'Η Αμερική της δεκαετίας του 1920.', 'available', '2026-12-14 21:03:46');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

DROP TABLE IF EXISTS `loans`;
CREATE TABLE `loans` (
  `loan_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `book_id` int(10) UNSIGNED NOT NULL,
  `reservation_id` int(10) UNSIGNED DEFAULT NULL,
  `librarian_id` int(10) UNSIGNED DEFAULT NULL,
  `loan_date` datetime NOT NULL DEFAULT current_timestamp(),
  `due_date` date NOT NULL,
  `return_date` datetime DEFAULT NULL,
  `status` enum('active','returned','overdue') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE `reservations` (
  `reservation_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `book_id` int(10) UNSIGNED NOT NULL,
  `reservation_date` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL,
  `status` enum('active','completed','cancelled','expired') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `role_id` tinyint(3) UNSIGNED NOT NULL,
  `role_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(2, 'librarian'),
(1, 'member');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(30) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` tinyint(3) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `role_id`, `created_at`) VALUES
(1, 'member1', 'member1@library.gr', '$2y$10$T5rQ2P9UBvB9XaE2N5Osg.e8UIB4WLC5YFk5z/jewgfC8xTCywuC.', 1, '2026-12-14 21:03:46'),
(2, 'librarian1', 'librarian1@library.gr', '$2y$10$.Ff4id9ewqbRTNywwxELruvmO3AimOctPDfagxxekXXIn6wvVl1Ky', 2, '2026-12-14 21:03:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`),
  ADD KEY `idx_books_title` (`title`),
  ADD KEY `idx_books_author` (`author`),
  ADD KEY `idx_books_status` (`status`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`loan_id`),
  ADD KEY `idx_loans_user` (`user_id`),
  ADD KEY `idx_loans_book_status` (`book_id`,`status`),
  ADD KEY `idx_loans_reservation` (`reservation_id`),
  ADD KEY `idx_loans_librarian` (`librarian_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`),
  ADD KEY `idx_res_user` (`user_id`),
  ADD KEY `idx_res_book_status` (`book_id`,`status`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `uq_roles_name` (`role_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_users_username` (`username`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `loan_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `fk_loans_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_loans_librarian` FOREIGN KEY (`librarian_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_loans_reservation` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_loans_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_res_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_res_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON UPDATE CASCADE;

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
