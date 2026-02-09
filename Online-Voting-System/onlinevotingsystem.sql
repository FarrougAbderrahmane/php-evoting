-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 19, 2023 at 02:17 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `onlinevotingsystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `id_candidate` varchar(255) NOT NULL,
  `count_votes` int(255) NOT NULL,
  `profile` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `name`, `id_candidate`, `count_votes`, `profile`) VALUES
(9, 'Candidate 1', '909107274', 0, 'bckg.jpg'),
(11, 'Candidate 2', '1228574510', 2, 'bckg.jpg'),
(12, 'Candidate 3', '915214586', 1, 'bckg.jpg'),
(13, 'Candidate 4', '1201736439', 0, '16844368621682283690153.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(255) NOT NULL,
  `name` varchar(250) NOT NULL,
  `last_name` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `id_user` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  `date` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `last_name`, `email`, `id_user`, `password`, `date`) VALUES
(5, 'hicham', 'aboutaleb', 'x@gmail.com', '1020494098', '123', '2000-10-02'),
(6, 'hicham', 'abcd', 'a@gmail.com', '1580850492', '123', '2014-02-04');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` int(255) NOT NULL,
  `encrypted_vote` varchar(255) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `is_vote` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `encrypted_vote`, `user_id`, `is_vote`) VALUES
(67, 'BQkr8UyMEua2ltjup7ZXHnF3rcGTOa3Q1SKLDcfs0DQY0w1NH2xrEJRhw435XacuQjKDM7Y+B4g7YYqNdiP31DJi1wuL2AUxolfzzfZHv/3w2Z1nXmGwts3hAkqkHC+zIjZ+tRSdCKsDLlNHcTCFCa7EAoJbJLOqXq48h6yRhQE=', '1580850492', 1),
(68, 'EXVpOR1NlIe3/V7t2YnkB8Dl96vDObQbMztDStM6SIiQ+Zol39M1flPDVoDz4eZ9nw50vuR4I0sSo3JobK6otsOcJ90mFxU98He6ta5bNeM3OijsaTZnCOWxuzWO4iDr3cVYF4z2GD1927rt8fQ6rqiz6PplQvE3/6h2rd6nGNU=', '1580850492', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
