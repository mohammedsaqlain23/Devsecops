-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 06, 2026 at 06:54 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hrms_mmp`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users_mmp`
--

DROP TABLE IF EXISTS `admin_users_mmp`;
CREATE TABLE IF NOT EXISTS `admin_users_mmp` (
  `au_email` varchar(200) NOT NULL,
  `au_id` int NOT NULL AUTO_INCREMENT,
  `au_name` char(100) COLLATE utf8mb4_general_ci NOT NULL,
  `au_email` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `au_password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `au_status` int DEFAULT NULL COMMENT '1-active,2-inactive',
  `au_who` text COLLATE utf8mb4_general_ci NOT NULL,
  `au_del` int DEFAULT NULL COMMENT '1-delete,2-notdelete',
  `au_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`au_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users_mmp`
--

INSERT INTO `admin_users_mmp` (`au_id`, `au_name`, `au_email`, `au_password`, `au_status`, `au_who`, `au_del`, `au_created`) VALUES
(1, 'Mohammed Maaz Pasha', 'mdmaaz2127@gmail.com', '123', 1, 'Super_Admin', NULL, '2025-02-19 05:52:20');

-- --------------------------------------------------------

--
-- Table structure for table `announcement_document_mmp`
--

DROP TABLE IF EXISTS `announcement_document_mmp`;
CREATE TABLE IF NOT EXISTS `announcement_document_mmp` (
  `id` int NOT NULL AUTO_INCREMENT,
  `news_id` int NOT NULL,
  `url` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `filename` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcement_document_mmp`
--

INSERT INTO `announcement_document_mmp` (`id`, `news_id`, `url`, `filename`, `created_at`) VALUES
(1, 5, '', '1758637896.png', '2025-09-23 14:31:36'),
(2, 4, '', '1758642326.jpeg', '2025-09-23 15:45:26'),
(6, 9, '', '1758651270.jpeg', '2025-09-23 18:14:30'),
(7, 10, '', '1758651353.jpeg', '2025-09-23 18:15:53');

-- --------------------------------------------------------

--
-- Table structure for table `announcement_mmp`
--

DROP TABLE IF EXISTS `announcement_mmp`;
CREATE TABLE IF NOT EXISTS `announcement_mmp` (
  `id` int NOT NULL AUTO_INCREMENT,
  `date` varchar(25) COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `newsfeed` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `added_id` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `added_by` varchar(25) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcement_mmp`
--

INSERT INTO `announcement_mmp` (`id`, `date`, `title`, `newsfeed`, `description`, `added_id`, `added_by`, `created_at`) VALUES
(1, '2025-10-02', 'Dusera', 'all', 'Happy Dusera\r\n', '0', 'Admin', '2025-09-23 14:16:51'),
(4, '2025-10-01', 'HApppy Festival', 'all', 'Happy', '0', 'Admin', '2025-09-23 14:31:27'),
(5, '2025-10-02', 'HApppy Festival', 'all', 'Happy DDDDDD', '0', 'Admin', '2025-09-23 14:31:36'),
(9, '2025-09-30', 'TESTING', 'HR', 'TESTING HR TEAM RRRRRRRRR', '2', 'HR', '2025-09-23 18:14:30'),
(10, '2025-09-27', 'TESTING', 'HR', 'TESTING HR TEAM', '2', 'HR', '2025-09-23 18:15:53');

-- --------------------------------------------------------

--
-- Table structure for table `applicants_mmp`
--

DROP TABLE IF EXISTS `applicants_mmp`;
CREATE TABLE IF NOT EXISTS `applicants_mmp` (
  `a_id` int NOT NULL AUTO_INCREMENT,
  `a_full_name` char(191) COLLATE utf8mb4_general_ci NOT NULL,
  `a_email` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `a_contact` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `a_resume` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `a_cover_letter` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `a_job_or_intern` int DEFAULT NULL COMMENT '1-job,2-intern',
  `a_job_intern_ids` int NOT NULL,
  `a_desc` longtext COLLATE utf8mb4_general_ci,
  `a_status` int DEFAULT '1' COMMENT '1-processing,2-hired,3-rejected',
  `a_refered_by` text COLLATE utf8mb4_general_ci,
  `a_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`a_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicants_mmp`
--

INSERT INTO `applicants_mmp` (`a_id`, `a_full_name`, `a_email`, `a_contact`, `a_resume`, `a_cover_letter`, `a_job_or_intern`, `a_job_intern_ids`, `a_desc`, `a_status`, `a_refered_by`, `a_created`) VALUES
(1, 'Syed Imran', 'imran@gmail.com', '+917676188363', '1745218864.pdf', '', 1, 1, '', 3, 'HR/EN/2208', '2025-04-21 07:01:04'),
(2, 'MOHAMMED maaz Pasha', 'imran@gmail.com', '9591817336', '1745219146.pdf', '', 1, 1, '', 2, '', '2025-04-21 07:05:46'),
(5, 'Nawaz Ahmed', 'nawaz@gmail.com', '+91 8547126359', '1756374431.docx', '', 2, 3, '', 1, 'HR/EN/2208', '2025-08-28 09:47:11');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_p_a_mmp`
--

DROP TABLE IF EXISTS `attendance_p_a_mmp`;
CREATE TABLE IF NOT EXISTS `attendance_p_a_mmp` (
  `a_id` bigint NOT NULL AUTO_INCREMENT,
  `a_e_id` int NOT NULL,
  `a_date` date NOT NULL,
  `a_status` int NOT NULL,
  PRIMARY KEY (`a_id`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_p_a_mmp`
--

INSERT INTO `attendance_p_a_mmp` (`a_id`, `a_e_id`, `a_date`, `a_status`) VALUES
(1, 1, '2025-03-03', 0),
(2, 2, '2025-03-03', 0),
(3, 3, '2025-03-03', 0),
(4, 1, '2025-03-01', 0),
(5, 2, '2025-03-01', 0),
(6, 3, '2025-03-01', 0),
(7, 4, '2025-03-01', 0),
(8, 1, '2025-04-15', 0),
(9, 2, '2025-04-15', 0),
(10, 3, '2025-04-15', 0),
(11, 4, '2025-04-15', 0),
(12, 1, '2025-05-27', 0),
(13, 2, '2025-05-27', 0),
(14, 3, '2025-05-27', 0),
(15, 4, '2025-05-27', 0),
(20, 4, '2025-07-31', 0),
(19, 2, '2025-07-31', 0);

-- --------------------------------------------------------

--
-- Table structure for table `calendar_mmp`
--

DROP TABLE IF EXISTS `calendar_mmp`;
CREATE TABLE IF NOT EXISTS `calendar_mmp` (
  `c_id` int NOT NULL AUTO_INCREMENT,
  `c_start_date` date NOT NULL,
  `c_end_date` date NOT NULL,
  `c_title` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `c_description` longtext COLLATE utf8mb4_general_ci NOT NULL,
  `c_status` int NOT NULL DEFAULT '1' COMMENT '1-active, 2-Inactive',
  `c_created_at` timestamp NOT NULL,
  PRIMARY KEY (`c_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `calendar_mmp`
--

INSERT INTO `calendar_mmp` (`c_id`, `c_start_date`, `c_end_date`, `c_title`, `c_description`, `c_status`, `c_created_at`) VALUES
(1, '2025-10-01', '2025-10-02', 'Happy Dasara', 'Happy Dasara', 1, '2025-09-26 06:03:10');

-- --------------------------------------------------------

--
-- Table structure for table `department_type_mmp`
--

DROP TABLE IF EXISTS `department_type_mmp`;
CREATE TABLE IF NOT EXISTS `department_type_mmp` (
  `dept_id` int NOT NULL AUTO_INCREMENT,
  `dept_name` char(50) COLLATE utf8mb4_general_ci NOT NULL,
  `dept_status` int NOT NULL DEFAULT '1' COMMENT '1-Active,2-In-active',
  `dept_created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`dept_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department_type_mmp`
--

INSERT INTO `department_type_mmp` (`dept_id`, `dept_name`, `dept_status`, `dept_created_at`) VALUES
(1, 'Accounts', 1, '2025-02-21 04:51:00'),
(2, 'HR', 1, '2025-02-21 04:51:07'),
(3, 'Software', 1, '2025-02-21 04:51:33'),
(4, 'E Learning', 1, '2025-02-21 04:51:54');

-- --------------------------------------------------------

--
-- Table structure for table `employees_mmp`
--

DROP TABLE IF EXISTS `employees_mmp`;
CREATE TABLE IF NOT EXISTS `employees_mmp` (
  `emp_id` int NOT NULL AUTO_INCREMENT,
  `emp_dept_id` int DEFAULT NULL,
  `emp_type_id` int DEFAULT NULL,
  `emp_eid` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_name` char(121) COLLATE utf8mb4_general_ci NOT NULL,
  `emp_gender` int DEFAULT NULL COMMENT '1-Male.2-Female,3-others',
  `emp_email` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `emp_password` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `emp_mobile` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_dob` date DEFAULT NULL,
  `emp_fathername` char(121) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_mothername` char(121) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_address` longtext COLLATE utf8mb4_general_ci,
  `emp_city` char(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_state` char(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_country` char(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_designation` char(121) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_pan` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_pf` varchar(121) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_doj` date DEFAULT NULL,
  `emp_aadhaar` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_esic_no` varchar(121) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_emergency_no` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_bank_name` char(121) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_bank_acc_no` varchar(121) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_bank_branch` varchar(121) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_bank_ifsc_code` varchar(121) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_device_id` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_profile_photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emp_wrong_pass_count` int DEFAULT NULL,
  `emp_status` int DEFAULT NULL COMMENT '1-active,2-inactive,3-notice_period,4-Releived,5-delete',
  `emp_created_by` int DEFAULT NULL COMMENT '1-Super_admin,2-Admin,3-User',
  `emp_created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`emp_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees_mmp`
--

INSERT INTO `employees_mmp` (`emp_id`, `emp_dept_id`, `emp_type_id`, `emp_eid`, `emp_name`, `emp_gender`, `emp_email`, `emp_password`, `emp_mobile`, `emp_dob`, `emp_fathername`, `emp_mothername`, `emp_address`, `emp_city`, `emp_state`, `emp_country`, `emp_designation`, `emp_pan`, `emp_pf`, `emp_doj`, `emp_aadhaar`, `emp_esic_no`, `emp_emergency_no`, `emp_bank_name`, `emp_bank_acc_no`, `emp_bank_branch`, `emp_bank_ifsc_code`, `emp_device_id`, `emp_profile_photo`, `emp_wrong_pass_count`, `emp_status`, `emp_created_by`, `emp_created_at`) VALUES
(1, 3, 1, 'AT1001', 'Mohammed Saqlain', 1, 'saqlain@ar.com', '123', '9591817336', '1999-01-01', 'Owaiz Shariff', 'Sultana Khan', '#302, 2nd stage rajivnagar, Mysore Karnataka - 570014', 'Mysuru', 'Karnataka', 'India', 'Software Developer', 'AFZPK7190K', 'MH/BAN/1234567/000/123', '2023-10-03', '999941057058', '11111208800010401', '9880813418', 'CANARA BANK', '08751080249383', 'Tilak Nagar', 'CNR00032312', '', '1740315303.png', 0, 1, 1, '2025-02-21 14:17:01'),
(2, 2, 1, 'AT1002', 'Mohammed Sharjeel', 1, 'sharjeel@at.com', 'Sharjeel@123', '7854932166', '2025-02-21', 'Subhani', 'Zaiba', '#312 M K D K Road Mandi Mohalla, Mysore, Karnataka - 570021', 'Mysuru', 'Karnataka', 'India', 'HR', '', '', '2025-02-21', '', '', '', 'CANARA BANK', '08751080249383', 'Tilak Nagar', 'CNR00032312', '', '1753947839.png', 0, 1, 1, '2025-02-21 15:40:08'),
(3, 0, 0, 'AT1005', 'Mohammed Faraz', 0, 'faraz@at.com', 'Faraz@123', '', '2025-02-21', '', '', '', '', '', '', '', '', '', '2025-02-21', '', '', '', '', '', '', '', '', '', 0, 1, 1, '2025-02-21 15:40:44'),
(4, 0, 0, 'AT1003', 'Abdul Shuaib', 0, 'adbul@at.com', 'Abdul@123', '', '2025-02-21', '', '', '', '', '', '', '', '', '', '2025-02-21', '', '', '', '', '', '', '', '', '', 0, 1, 1, '2025-02-21 15:41:45');

-- --------------------------------------------------------

--
-- Table structure for table `employee_type_mmp`
--

DROP TABLE IF EXISTS `employee_type_mmp`;
CREATE TABLE IF NOT EXISTS `employee_type_mmp` (
  `et_id` int NOT NULL AUTO_INCREMENT,
  `et_name` char(50) COLLATE utf8mb4_general_ci NOT NULL,
  `et_status` int NOT NULL DEFAULT '1' COMMENT '1-Active,2-In-active',
  `et_created` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`et_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_type_mmp`
--

INSERT INTO `employee_type_mmp` (`et_id`, `et_name`, `et_status`, `et_created`) VALUES
(1, 'Full Time', 1, '2025-02-21 05:33:21'),
(2, 'Part Time', 1, '2025-02-21 05:33:29');

-- --------------------------------------------------------

--
-- Table structure for table `expenses_master_mmp`
--

DROP TABLE IF EXISTS `expenses_master_mmp`;
CREATE TABLE IF NOT EXISTS `expenses_master_mmp` (
  `u_id` int NOT NULL AUTO_INCREMENT,
  `u_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `status` int DEFAULT '1' COMMENT '1-active, 2-inactive',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`u_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses_master_mmp`
--

INSERT INTO `expenses_master_mmp` (`u_id`, `u_name`, `status`, `created_at`) VALUES
(1, 'Petty Cash', 1, '2025-03-05 05:25:00'),
(2, 'Petrol', 1, '2025-03-05 05:35:15'),
(3, 'Food', 1, '2025-03-05 05:35:22'),
(4, 'Travel', 1, '2025-03-05 05:35:28');

-- --------------------------------------------------------

--
-- Table structure for table `expenses_mmp`
--

DROP TABLE IF EXISTS `expenses_mmp`;
CREATE TABLE IF NOT EXISTS `expenses_mmp` (
  `id` int NOT NULL AUTO_INCREMENT,
  `expense_head_id` int NOT NULL,
  `reference` varchar(25) COLLATE utf8mb4_general_ci NOT NULL,
  `amount` int NOT NULL,
  `to_whom` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `payment_mode` int DEFAULT NULL COMMENT '1-cash, 2-online,3-rtgs,4-neft,5-cheque,6-upi',
  `expenses_date` date NOT NULL,
  `payment_status` int DEFAULT NULL COMMENT '1-paid, 2-pending, 3-cancelled,\r\n4-delete\r\n',
  `paid_by` varchar(191) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `notes` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `attchments` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `year_id` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses_mmp`
--

INSERT INTO `expenses_mmp` (`id`, `expense_head_id`, `reference`, `amount`, `to_whom`, `payment_mode`, `expenses_date`, `payment_status`, `paid_by`, `notes`, `attchments`, `year_id`, `created_at`) VALUES
(1, 3, '2697', 150000, 'Mohan', 3, '2025-04-15', 1, 'Mohan', '1000 Coconuts have been given', '1744697484.png', '2025', '2025-04-15 06:11:24');

-- --------------------------------------------------------

--
-- Table structure for table `gender_mmp`
--

DROP TABLE IF EXISTS `gender_mmp`;
CREATE TABLE IF NOT EXISTS `gender_mmp` (
  `g_id` int NOT NULL AUTO_INCREMENT,
  `g_name` char(50) COLLATE utf8mb4_general_ci NOT NULL,
  `g_status` int NOT NULL DEFAULT '1',
  `g_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`g_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gender_mmp`
--

INSERT INTO `gender_mmp` (`g_id`, `g_name`, `g_status`, `g_created`) VALUES
(1, 'Male', 2, '2025-02-20 14:09:27'),
(3, 'Female', 1, '2025-02-20 14:13:20'),
(4, 'Others', 1, '2025-02-20 14:13:28');

-- --------------------------------------------------------

--
-- Table structure for table `income_head_mmp`
--

DROP TABLE IF EXISTS `income_head_mmp`;
CREATE TABLE IF NOT EXISTS `income_head_mmp` (
  `ih_id` int NOT NULL AUTO_INCREMENT,
  `ih_name` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `ih_status` int NOT NULL DEFAULT '1' COMMENT '	1-active, 2-inactive',
  `ih_createdat` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ih_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `income_head_mmp`
--

INSERT INTO `income_head_mmp` (`ih_id`, `ih_name`, `ih_status`, `ih_createdat`) VALUES
(2, 'Donation', 1, '2024-06-22 12:24:11'),
(3, 'Rent', 1, '2024-06-22 12:24:18'),
(4, 'Miscellaneous', 1, '2024-06-22 12:24:24'),
(5, 'Book Sale', 1, '2024-06-22 12:24:34'),
(6, 'Uniform Sale', 1, '2024-06-22 12:24:45'),
(9, 'Coconut Tree', 1, '2025-03-05 06:00:26');

-- --------------------------------------------------------

--
-- Table structure for table `income_mmp`
--

DROP TABLE IF EXISTS `income_mmp`;
CREATE TABLE IF NOT EXISTS `income_mmp` (
  `i_id` int NOT NULL AUTO_INCREMENT,
  `i_ih_id` int NOT NULL,
  `i_invoice_number` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `i_amount` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `i_name` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `i_payment_mode` int DEFAULT NULL COMMENT '1-cash, 2-online,3-rtgs,4-neft,5-cheque,6-upi',
  `i_date` date NOT NULL,
  `i_payment_status` int DEFAULT NULL COMMENT '1-paid, 2-pending, 3-cancelled, 4-delete',
  `i_desc` longtext COLLATE utf8mb4_general_ci NOT NULL,
  `i_attchments` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `i_year_id` int NOT NULL,
  `i_created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`i_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `income_mmp`
--

INSERT INTO `income_mmp` (`i_id`, `i_ih_id`, `i_invoice_number`, `i_amount`, `i_name`, `i_payment_mode`, `i_date`, `i_payment_status`, `i_desc`, `i_attchments`, `i_year_id`, `i_created_at`) VALUES
(1, 3, '3461', '50000', 'Mohan', 3, '2025-04-15', 4, '1000 Coconuts have been given', '1741195063.png', 2025, '2025-03-05 17:17:25');

-- --------------------------------------------------------

--
-- Table structure for table `internship_mmp`
--

DROP TABLE IF EXISTS `internship_mmp`;
CREATE TABLE IF NOT EXISTS `internship_mmp` (
  `i_id` int NOT NULL AUTO_INCREMENT,
  `i_position_name` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `i_department` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `i_about_company` longtext COLLATE utf8mb4_general_ci,
  `i_description` longtext COLLATE utf8mb4_general_ci,
  `i_requirement` longtext COLLATE utf8mb4_general_ci,
  `i_other_info` longtext COLLATE utf8mb4_general_ci,
  `i_status` int DEFAULT NULL COMMENT '1-active, 2-inactive',
  `i_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`i_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_mmp`
--

DROP TABLE IF EXISTS `job_mmp`;
CREATE TABLE IF NOT EXISTS `job_mmp` (
  `j_id` int NOT NULL AUTO_INCREMENT,
  `j_type` int DEFAULT NULL COMMENT '1-job,2-internship',
  `j_designation` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `j_department` text COLLATE utf8mb4_general_ci NOT NULL,
  `j_about_company` longtext COLLATE utf8mb4_general_ci,
  `j_description` longtext COLLATE utf8mb4_general_ci,
  `j_requirement` longtext COLLATE utf8mb4_general_ci,
  `j_other_info` longtext COLLATE utf8mb4_general_ci,
  `j_status` int DEFAULT NULL COMMENT '1-active, 2-inactive,3-delete',
  `j_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`j_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_mmp`
--

INSERT INTO `job_mmp` (`j_id`, `j_type`, `j_designation`, `j_department`, `j_about_company`, `j_description`, `j_requirement`, `j_other_info`, `j_status`, `j_created`) VALUES
(1, 1, 'Software Developer', '3', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 1, '2025-04-16 10:37:08'),
(2, 1, 'Software Developer', '3', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 3, '2025-04-16 10:37:23'),
(3, 2, 'Web Developer Intern', '3', 'About Karbon\r\n\r\nAt AIA, weâ€™re building the AI Accountant for modern businesses â€” simplifying finance, accounting, and compliance through automation and intelligence. Our mission is to empower companies with seamless financial operations, while our vision is to redefine how businesses experience finance.', 'About The Role\r\n\r\nWeâ€™re looking for a Web Developer (Intern) to take ownership of our websites and digital infrastructure. Youâ€™ll play a key role in building and maintaining websites, landing pages, and hosting environments. Over time, youâ€™ll also contribute to custom in-house tools that power growth and automation.\r\n\r\nWhat Youâ€™ll Do\r\nâ€¢ Website Development & Infrastructure\r\nâ€¢ Build, maintain, and optimize websites and landing pages on Webflow and WordPress.\r\nâ€¢ Manage domain, hosting, DNS, SSL, CDN, and server configurations.\r\nâ€¢ Ensure speed, security, scalability, and mobile optimization.\r\nâ€¢ Set up monitoring, backups, and regular updates.\r\nâ€¢ Customization & Problem-Solving\r\nâ€¢ Use HTML, CSS, and JavaScript for custom builds and fixes.\r\nâ€¢ Troubleshoot bugs, site performance issues, and integration errors.\r\nâ€¢ Implement structured workflows for staging, versioning, and deployments.\r\nâ€¢ Integrations & Tooling\r\nâ€¢ Connect websites with CRMs, analytics, and automation tools via APIs/plugins.\r\nâ€¢ Support experiments with new tools and integrations for growth.\r\nâ€¢ Contribute to building custom in-house tools for marketing and automation (longer-term).', 'What Weâ€™re Looking For\r\n\r\nKey Skills & Tools\r\nâ€¢ Core Platforms: Webflow, WordPress, Cloudflare\r\nâ€¢ Infrastructure: Domains, DNS, SSL, CDN, server/hosting\r\nâ€¢ Development: HTML, CSS\r\nâ€¢ Integrations: APIs, plugins, automation tools (Zapier/Make/n8n), analytics setup\r\n\r\nBonus (Good to Have, Not Mandatory)\r\nâ€¢ SEO understanding (technical SEO, structured data, crawl/index handling)\r\nâ€¢ Familiarity with CRMs (HubSpot, Zoho, Salesforce)\r\nâ€¢ Cloud deployment experience\r\nâ€¢ Exposure to domain routing and reverse proxy setups', 'Who You Are\r\nâ€¢ 1â€“3 years of experience in web development and site management.\r\nâ€¢ Strong technical problem-solver, comfortable with hosting and infra.\r\nâ€¢ Curious and fast learner â€” especially about marketing tools and integrations.\r\nâ€¢ Excited to start with websites and grow into building custom internal tools.\r\n\r\nWhy Join Karbon?\r\nâ€¢ Innovative Impact: Shape and manage digital infrastructure that supports AI-first fintech solutions.\r\nâ€¢ Learning & Growth: Exposure to web development, integrations, and custom tool-building.\r\nâ€¢ Collaborative Culture: Be part of a talented team that values creativity, ownership, and learning.\r\nâ€¢ Career Path: Start with website ownership and grow into larger technical product/automation roles.\r\n\r\nNote: This is a paid internship.Skills: automation,infrastructure,analytics,automation tools,css', 1, '2025-08-28 07:44:34');

-- --------------------------------------------------------

--
-- Table structure for table `leave_applied_mmp`
--

DROP TABLE IF EXISTS `leave_applied_mmp`;
CREATE TABLE IF NOT EXISTS `leave_applied_mmp` (
  `la_id` int NOT NULL AUTO_INCREMENT,
  `la_year_id` int NOT NULL,
  `la_type_id` int NOT NULL,
  `la_emp_id` int NOT NULL,
  `la_reason` char(100) COLLATE utf8mb4_general_ci NOT NULL,
  `la_half_full_multi` int NOT NULL,
  `la_start_date` date NOT NULL,
  `la_end_date` date NOT NULL,
  `la_total` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `la_remark` varchar(181) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `la_added_by` int NOT NULL COMMENT '1-admin,2-emp',
  `la_status` int NOT NULL COMMENT '0-pending,1-accept,2-reject',
  `la_created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`la_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_applied_mmp`
--

INSERT INTO `leave_applied_mmp` (`la_id`, `la_year_id`, `la_type_id`, `la_emp_id`, `la_reason`, `la_half_full_multi`, `la_start_date`, `la_end_date`, `la_total`, `la_remark`, `la_added_by`, `la_status`, `la_created_at`) VALUES
(4, 6, 2, 2, 'FIRST HALF', 3, '2025-09-10', '2025-09-10', '0', 'Sorry', 2, 2, '2025-09-08 17:08:09'),
(3, 6, 1, 2, 'Function', 1, '2025-08-25', '2025-08-25', '1', '', 2, 1, '2025-08-22 07:40:51');

-- --------------------------------------------------------

--
-- Table structure for table `leave_type_mmp`
--

DROP TABLE IF EXISTS `leave_type_mmp`;
CREATE TABLE IF NOT EXISTS `leave_type_mmp` (
  `lt_id` int NOT NULL AUTO_INCREMENT,
  `lt_name` char(50) COLLATE utf8mb4_general_ci NOT NULL,
  `lt_code` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lt_desc` longtext COLLATE utf8mb4_general_ci,
  `lt_status` int NOT NULL DEFAULT '1' COMMENT '1-Active,2-In-Active',
  `lt_created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`lt_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_type_mmp`
--

INSERT INTO `leave_type_mmp` (`lt_id`, `lt_name`, `lt_code`, `lt_desc`, `lt_status`, `lt_created_at`) VALUES
(1, 'Casual', 'CL', 'Casual Leave', 1, '2025-02-21 05:49:43'),
(2, 'Earned', 'EL', 'Earned Leave', 1, '2025-02-21 05:49:52'),
(3, 'Paid', 'PL', 'Paid Leave', 1, '2025-02-21 05:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `new_leave_assign_mmp`
--

DROP TABLE IF EXISTS `new_leave_assign_mmp`;
CREATE TABLE IF NOT EXISTS `new_leave_assign_mmp` (
  `l_assign_id` int NOT NULL AUTO_INCREMENT,
  `l_assign_yearid` int NOT NULL,
  `l_assign_e_id` int NOT NULL,
  `l_assign_type_id` int NOT NULL,
  `l_assign_count` int NOT NULL,
  PRIMARY KEY (`l_assign_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `new_leave_assign_mmp`
--

INSERT INTO `new_leave_assign_mmp` (`l_assign_id`, `l_assign_yearid`, `l_assign_e_id`, `l_assign_type_id`, `l_assign_count`) VALUES
(16, 6, 2, 1, 8),
(17, 6, 2, 2, 9),
(18, 6, 2, 3, 10);

-- --------------------------------------------------------

--
-- Table structure for table `new_leave_year`
--

DROP TABLE IF EXISTS `new_leave_year`;
CREATE TABLE IF NOT EXISTS `new_leave_year` (
  `l_year_id` int NOT NULL AUTO_INCREMENT,
  `l_year_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `l_start_date` date NOT NULL,
  `l_end_date` date NOT NULL,
  `l_empid` int DEFAULT NULL,
  PRIMARY KEY (`l_year_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `new_leave_year`
--

INSERT INTO `new_leave_year` (`l_year_id`, `l_year_name`, `l_start_date`, `l_end_date`, `l_empid`) VALUES
(6, '2025', '2026-01-01', '2025-12-31', 2);

-- --------------------------------------------------------

--
-- Table structure for table `salary_master_mmp`
--

DROP TABLE IF EXISTS `salary_master_mmp`;
CREATE TABLE IF NOT EXISTS `salary_master_mmp` (
  `sm_id` int NOT NULL AUTO_INCREMENT,
  `sm_name` char(50) COLLATE utf8mb4_general_ci NOT NULL,
  `sm_status` int DEFAULT NULL COMMENT '1-Earning,2-Deduction',
  `sm_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`sm_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salary_master_mmp`
--

INSERT INTO `salary_master_mmp` (`sm_id`, `sm_name`, `sm_status`, `sm_created`) VALUES
(1, 'Basic', 1, '2025-02-24 03:13:41'),
(2, 'House Rent Allowance', 1, '2025-02-24 03:25:28'),
(3, 'Conveyance Allowance', 1, '2025-02-24 03:25:41'),
(4, 'Commutation Allowance', 1, '2025-02-24 03:25:53'),
(5, 'Additional Allowance', 1, '2025-02-24 03:26:07'),
(6, 'Travel Allowance', 1, '2025-02-24 03:26:25'),
(7, 'Medical Allowance', 1, '2025-02-24 03:26:35'),
(8, 'Incentive', 1, '2025-02-24 03:26:49'),
(9, 'Misc / Any Other', 1, '2025-02-24 03:27:03'),
(10, 'Professional Tax', 2, '2025-02-24 03:27:50'),
(11, 'TDS', 2, '2025-02-24 03:28:03'),
(12, 'LOP', 2, '2025-02-24 03:28:16'),
(13, 'Misc / Any Other', 2, '2025-02-24 03:28:30');

-- --------------------------------------------------------

--
-- Table structure for table `salary_mmp`
--

DROP TABLE IF EXISTS `salary_mmp`;
CREATE TABLE IF NOT EXISTS `salary_mmp` (
  `s_id` int NOT NULL AUTO_INCREMENT,
  `s_eid` int NOT NULL,
  `s_ss_id` int NOT NULL,
  `s_date_month` date NOT NULL,
  `s_amount` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `s_random` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `s_created_at` timestamp NOT NULL,
  PRIMARY KEY (`s_id`)
) ENGINE=MyISAM AUTO_INCREMENT=157 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salary_mmp`
--

INSERT INTO `salary_mmp` (`s_id`, `s_eid`, `s_ss_id`, `s_date_month`, `s_amount`, `s_random`, `s_created_at`) VALUES
(142, 2, 51, '2025-04-15', '0', '1748', '2025-04-15 04:27:10'),
(141, 2, 50, '2025-04-15', '0', '1748', '2025-04-15 04:27:10'),
(140, 2, 49, '2025-04-15', '200', '1748', '2025-04-15 04:27:10'),
(139, 2, 48, '2025-04-15', '0', '1748', '2025-04-15 04:27:10'),
(138, 2, 47, '2025-04-15', '4000', '1748', '2025-04-15 04:27:10'),
(137, 2, 46, '2025-04-15', '5000', '1748', '2025-04-15 04:27:10'),
(136, 2, 45, '2025-04-15', '6000', '1748', '2025-04-15 04:27:10'),
(80, 1, 28, '2025-03-01', '7500', '6088', '2025-02-24 06:53:33'),
(79, 1, 27, '2025-03-01', '10000', '6088', '2025-02-24 06:53:33'),
(135, 2, 44, '2025-04-15', '7000', '1748', '2025-04-15 04:27:10'),
(134, 2, 43, '2025-04-15', '8000', '1748', '2025-04-15 04:27:10'),
(133, 2, 42, '2025-04-15', '9000', '1748', '2025-04-15 04:27:10'),
(132, 2, 41, '2025-04-15', '10000', '1748', '2025-04-15 04:27:10'),
(81, 1, 29, '2025-03-01', '7000', '6088', '2025-02-24 06:53:33'),
(82, 1, 30, '2025-03-01', '6500', '6088', '2025-02-24 06:53:33'),
(83, 1, 31, '2025-03-01', '6000', '6088', '2025-02-24 06:53:33'),
(84, 1, 32, '2025-03-01', '5500', '6088', '2025-02-24 06:53:33'),
(85, 1, 33, '2025-03-01', '5000', '6088', '2025-02-24 06:53:33'),
(86, 1, 34, '2025-03-01', '4500', '6088', '2025-02-24 06:53:33'),
(87, 1, 35, '2025-03-01', '4000', '6088', '2025-02-24 06:53:33'),
(88, 1, 36, '2025-03-01', '0', '6088', '2025-02-24 06:53:33'),
(89, 1, 37, '2025-03-01', '0', '6088', '2025-02-24 06:53:33'),
(90, 1, 38, '2025-03-01', '0', '6088', '2025-02-24 06:53:33'),
(91, 1, 39, '2025-03-01', '2000', '6088', '2025-02-24 06:53:33'),
(127, 5, 62, '2025-02-01', '200', '9083', '2025-02-25 06:48:22'),
(126, 5, 61, '2025-02-01', '1000', '9083', '2025-02-25 06:48:22'),
(125, 5, 60, '2025-02-01', '0', '9083', '2025-02-25 06:48:22'),
(124, 5, 59, '2025-02-01', '5000', '9083', '2025-02-25 06:48:22'),
(123, 5, 58, '2025-02-01', '600', '9083', '2025-02-25 06:48:22'),
(122, 5, 57, '2025-02-01', '6500', '9083', '2025-02-25 06:48:22'),
(121, 5, 56, '2025-02-01', '7000', '9083', '2025-02-25 06:48:22'),
(120, 5, 55, '2025-02-01', '7500', '9083', '2025-02-25 06:48:22'),
(119, 5, 54, '2025-02-01', '9000', '9083', '2025-02-25 06:48:22'),
(118, 5, 53, '2025-02-01', '8000', '9083', '2025-02-25 06:48:22'),
(131, 2, 40, '2025-04-15', '15000', '1748', '2025-04-15 04:27:10'),
(128, 5, 63, '2025-02-01', '0', '9083', '2025-02-25 06:48:22'),
(129, 5, 64, '2025-02-01', '0', '9083', '2025-02-25 06:48:22'),
(130, 5, 65, '2025-02-01', '0', '9083', '2025-02-25 06:48:22'),
(143, 2, 52, '2025-04-15', '0', '1748', '2025-04-15 04:27:10'),
(144, 2, 40, '2025-08-01', '15000', '2275', '2025-07-31 07:45:12'),
(145, 2, 41, '2025-08-01', '10000', '2275', '2025-07-31 07:45:12'),
(146, 2, 42, '2025-08-01', '9000', '2275', '2025-07-31 07:45:12'),
(147, 2, 43, '2025-08-01', '8000', '2275', '2025-07-31 07:45:12'),
(148, 2, 44, '2025-08-01', '7000', '2275', '2025-07-31 07:45:12'),
(149, 2, 45, '2025-08-01', '6000', '2275', '2025-07-31 07:45:12'),
(150, 2, 46, '2025-08-01', '5000', '2275', '2025-07-31 07:45:12'),
(151, 2, 47, '2025-08-01', '4000', '2275', '2025-07-31 07:45:12'),
(152, 2, 48, '2025-08-01', '0', '2275', '2025-07-31 07:45:12'),
(153, 2, 49, '2025-08-01', '200', '2275', '2025-07-31 07:45:12'),
(154, 2, 50, '2025-08-01', '0', '2275', '2025-07-31 07:45:12'),
(155, 2, 51, '2025-08-01', '0', '2275', '2025-07-31 07:45:12'),
(156, 2, 52, '2025-08-01', '0', '2275', '2025-07-31 07:45:12');

-- --------------------------------------------------------

--
-- Table structure for table `salary_setting_mmp`
--

DROP TABLE IF EXISTS `salary_setting_mmp`;
CREATE TABLE IF NOT EXISTS `salary_setting_mmp` (
  `ss_id` int NOT NULL AUTO_INCREMENT,
  `ss_eid` int NOT NULL,
  `ss_sm_id` int NOT NULL,
  `ss_amount` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`ss_id`)
) ENGINE=MyISAM AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salary_setting_mmp`
--

INSERT INTO `salary_setting_mmp` (`ss_id`, `ss_eid`, `ss_sm_id`, `ss_amount`) VALUES
(38, 1, 12, '0'),
(37, 1, 11, '0'),
(36, 1, 10, '0'),
(35, 1, 9, '4000'),
(34, 1, 8, '4500'),
(33, 1, 7, '5000'),
(32, 1, 6, '5500'),
(31, 1, 5, '6000'),
(30, 1, 4, '6500'),
(29, 1, 3, '7000'),
(28, 1, 2, '7500'),
(27, 1, 1, '10000'),
(39, 1, 13, '0'),
(40, 2, 1, '15000'),
(41, 2, 2, '10000'),
(42, 2, 3, '9000'),
(43, 2, 4, '8000'),
(44, 2, 5, '7000'),
(45, 2, 6, '6000'),
(46, 2, 7, '5000'),
(47, 2, 8, '4000'),
(48, 2, 9, '0'),
(49, 2, 10, '200'),
(50, 2, 11, '0'),
(51, 2, 12, '0'),
(52, 2, 13, '0'),
(53, 5, 1, '8000'),
(54, 5, 2, '9000'),
(55, 5, 3, '7500'),
(56, 5, 4, '7000'),
(57, 5, 5, '6500'),
(58, 5, 6, '600'),
(59, 5, 7, '5000'),
(60, 5, 8, '0'),
(61, 5, 9, '1000'),
(62, 5, 10, '200'),
(63, 5, 11, '0'),
(64, 5, 12, '0'),
(65, 5, 13, '0');

-- --------------------------------------------------------

--
-- Table structure for table `user_active_tokens`
--

DROP TABLE IF EXISTS `user_active_tokens`;
CREATE TABLE IF NOT EXISTS `user_active_tokens` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fcm_token` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `who` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
