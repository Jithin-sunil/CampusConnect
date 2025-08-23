-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 23, 2025 at 06:03 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_campusconnect`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_academicyear`
--

CREATE TABLE `tbl_academicyear` (
  `academicyear_id` int(11) NOT NULL,
  `academicyear_year` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_academicyear`
--

INSERT INTO `tbl_academicyear` (`academicyear_id`, `academicyear_year`) VALUES
(1, '2025-2028');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_adminreg`
--

CREATE TABLE `tbl_adminreg` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(50) NOT NULL,
  `admin_email` varchar(50) NOT NULL,
  `admin_password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_adminreg`
--

INSERT INTO `tbl_adminreg` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(4, 'Ashna ', 'ashnaakbar004@gmail.com', '12345678'),
(5, 'sana', 'sanapr005@gmail.com', '23456781'),
(6, 'afidha', 'afidha004@gmail.com', '34567812'),
(9, 'Meenakshi', 'meenakshi@gmail.com', '555');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_announcement`
--

CREATE TABLE `tbl_announcement` (
  `announcement_id` int(11) NOT NULL,
  `announcement_title` varchar(80) NOT NULL,
  `announcement_content` varchar(80) NOT NULL,
  `announcement_poster` varchar(80) NOT NULL,
  `announcement_date` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_announcement`
--

INSERT INTO `tbl_announcement` (`announcement_id`, `announcement_title`, `announcement_content`, `announcement_poster`, `announcement_date`) VALUES
(5, 'Freshers Day', 'welcomeing juniors', 'mes1.jpg', '2025-07-19'),
(6, 'Freshers Day', 'welcomeing Freshers', 'flower.jpg', '2025-07-25');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_assignment`
--

CREATE TABLE `tbl_assignment` (
  `assignment_id` int(11) NOT NULL,
  `assignment_date` varchar(50) NOT NULL,
  `assignment_status` int(11) NOT NULL,
  `assignment_lastdate` varchar(50) NOT NULL,
  `assignment_file` varchar(500) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_assignment`
--

INSERT INTO `tbl_assignment` (`assignment_id`, `assignment_date`, `assignment_status`, `assignment_lastdate`, `assignment_file`, `subject_id`, `faculty_id`) VALUES
(1, '2025-10-10', 0, '', 'Assignment.txt', 7, 11);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_assignsubject`
--

CREATE TABLE `tbl_assignsubject` (
  `assignsubject_id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_assignsubject`
--

INSERT INTO `tbl_assignsubject` (`assignsubject_id`, `faculty_id`, `department_id`, `course_id`, `subject_id`) VALUES
(1, 0, 4, 6, 1),
(2, 0, 4, 6, 1),
(3, 0, 3, 8, 6),
(4, 0, 3, 8, 6),
(5, 0, 4, 6, 3),
(6, 0, 3, 8, 6),
(7, 0, 3, 8, 6),
(8, 0, 6, 7, 4),
(9, 5, 6, 7, 4),
(10, 0, 4, 6, 0),
(11, 11, 4, 6, 7);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`) VALUES
(12, 'number'),
(13, 'ABC');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_chat`
--

CREATE TABLE `tbl_chat` (
  `chat_id` int(11) NOT NULL,
  `chat_message` varchar(80) NOT NULL,
  `chat_date` varchar(80) NOT NULL,
  `chat_time` varchar(80) NOT NULL,
  `student_id` int(11) NOT NULL,
  `chatgroup_id` int(11) NOT NULL,
  `chat_file` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_chat`
--

INSERT INTO `tbl_chat` (`chat_id`, `chat_message`, `chat_date`, `chat_time`, `student_id`, `chatgroup_id`, `chat_file`) VALUES
(1, 'hi', '2025-08-15', '07:09:44', 20, 2, ''),
(2, 'hoi', '2025-08-15', '07:10:48', 19, 2, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_chatgroup`
--

CREATE TABLE `tbl_chatgroup` (
  `chatgroup_id` int(11) NOT NULL,
  `chatgroup_name` varchar(80) NOT NULL,
  `chatgroup_bio` varchar(100) NOT NULL,
  `department_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_chatgroup`
--

INSERT INTO `tbl_chatgroup` (`chatgroup_id`, `chatgroup_name`, `chatgroup_bio`, `department_id`) VALUES
(1, 'Ameen', ' 2nd year student ', 6),
(2, 'Aban', ' 3rd year student ', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_class`
--

CREATE TABLE `tbl_class` (
  `class_id` int(11) NOT NULL,
  `class_name` varchar(60) NOT NULL,
  `course_id` int(11) NOT NULL,
  `academicyear_id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_class`
--

INSERT INTO `tbl_class` (`class_id`, `class_name`, `course_id`, `academicyear_id`, `faculty_id`) VALUES
(1, 'Class A', 8, 1, 6);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_classsem`
--

CREATE TABLE `tbl_classsem` (
  `classsem_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `semester_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_classsem`
--

INSERT INTO `tbl_classsem` (`classsem_id`, `class_id`, `semester_id`) VALUES
(1, 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_comment`
--

CREATE TABLE `tbl_comment` (
  `comment_id` int(11) NOT NULL,
  `coment_details` int(80) NOT NULL,
  `student_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(80) NOT NULL,
  `complaint_content` varchar(150) NOT NULL,
  `complaint_reply` varchar(80) NOT NULL,
  `student_id` int(11) NOT NULL,
  `complaint_status` int(60) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_content`, `complaint_reply`, `student_id`, `complaint_status`) VALUES
(1, 'blaaaaaa', 'bleeeee', '', 7, 0),
(2, 'something', 'not okay', 'we will correct it\r\n', 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_course`
--

CREATE TABLE `tbl_course` (
  `course_id` int(11) NOT NULL,
  `course_name` varchar(80) NOT NULL,
  `department_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_course`
--

INSERT INTO `tbl_course` (`course_id`, `course_name`, `department_id`) VALUES
(6, ' B.C.A', 4),
(7, ' B.A English', 6),
(8, ' B.S.C Computer Science', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_department`
--

CREATE TABLE `tbl_department` (
  `department_id` int(11) NOT NULL,
  `department_name` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_department`
--

INSERT INTO `tbl_department` (`department_id`, `department_name`) VALUES
(3, 'Computer Science'),
(4, 'Computer Application'),
(5, 'Commerce'),
(6, 'Literature');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(2, 'ernakulam'),
(11, 'ALAPPUZHA'),
(12, 'abcefg'),
(13, 'malappuram');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_faculty`
--

CREATE TABLE `tbl_faculty` (
  `faculty_id` int(11) NOT NULL,
  `faculty_name` varchar(80) NOT NULL,
  `faculty_email` varchar(80) NOT NULL,
  `faculty_password` varchar(80) NOT NULL,
  `faculty_address` varchar(100) NOT NULL,
  `faculty_photo` varchar(80) NOT NULL,
  `faculty_proof` varchar(80) NOT NULL,
  `faculty_contact` varchar(60) NOT NULL,
  `faculty_repassword` varchar(60) NOT NULL,
  `department_id` int(11) NOT NULL,
  `faculty_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_faculty`
--

INSERT INTO `tbl_faculty` (`faculty_id`, `faculty_name`, `faculty_email`, `faculty_password`, `faculty_address`, `faculty_photo`, `faculty_proof`, `faculty_contact`, `faculty_repassword`, `department_id`, `faculty_status`) VALUES
(6, 'Ashna Akbar', 'ashnaakbar011@gmail.com', '123', 'dfrdgeth', 'flower.jpg', 'cat.jpg', '9562997949', '123', 6, 0),
(7, 'Ashidha', 'ashi111@gmail.com', '12345', 'qwertyuiop', 'mahtma gandhi.jpg', 'mahtma gandhi.jpg', '9562997949', '12345', 5, 0),
(8, 'sana', 'sana@gmail.com', 'thanu', 'zxcvbnm', 'flower.jpg', 'flower.jpg', '7025572309', 'thanu', 4, 0),
(9, 'Misha ', 'misha@gmail.com', '345', 'zxcvbnmlkjhgfdsawertyuiop', 'flower.jpg', 'flower.jpg', '4567890321', '345', 3, 0),
(11, 'Manju', 'manju@gmail.com', '999', 'asdfghjkl', 'flower.jpg', 'cat.jpg', '9561204702', '999', 4, 0),
(12, 'Seema', 'seema@gmail.com', '567', 'zxcvbnm', 'cat.jpg', 'flower.jpg', '9124678234', '567', 3, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_facultychat`
--

CREATE TABLE `tbl_facultychat` (
  `facultychat_id` int(11) NOT NULL,
  `facultychat_message` varchar(80) NOT NULL,
  `facultychat_datetime` varchar(80) NOT NULL,
  `from_sid` int(11) NOT NULL,
  `to_sid` int(11) NOT NULL,
  `facultychat_status` varchar(80) NOT NULL,
  `from_fid` int(11) NOT NULL,
  `to_fid` int(11) NOT NULL,
  `chat_file` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_facultychat`
--

INSERT INTO `tbl_facultychat` (`facultychat_id`, `facultychat_message`, `facultychat_datetime`, `from_sid`, `to_sid`, `facultychat_status`, `from_fid`, `to_fid`, `chat_file`) VALUES
(1, 'hi', '2025-08-15 10:30:24', 20, 0, '', 0, 6, ''),
(2, 'hi', '2025-08-15 10:31:20', 0, 20, '', 6, 0, ''),
(3, 'hey', '2025-08-15 15:17:35', 21, 0, '', 0, 6, ''),
(4, '', '2025-08-15 15:17:43', 21, 0, '', 0, 6, '1755251263_cat.jpg'),
(5, '', '2025-08-15 15:17:48', 21, 0, '', 0, 6, '1755251268_AshnaAkbar-CAMPUS CONNECT.pdf'),
(6, 'hey', '2025-08-15 15:18:53', 0, 21, '', 6, 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `feedback_content` varchar(150) NOT NULL,
  `student_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`feedback_id`, `feedback_content`, `student_id`) VALUES
(1, 'Nice', 6),
(2, 'Amazing', 19);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_like`
--

CREATE TABLE `tbl_like` (
  `like_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_like`
--

INSERT INTO `tbl_like` (`like_id`, `student_id`, `post_id`) VALUES
(6, 17, 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_note`
--

CREATE TABLE `tbl_note` (
  `note_id` int(11) NOT NULL,
  `note_file` varchar(80) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `note_title` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_note`
--

INSERT INTO `tbl_note` (`note_id`, `note_file`, `subject_id`, `faculty_id`, `note_title`) VALUES
(2, 'puzhu.png', 5, 7, 'OSI MODEL'),
(3, 'flower.jpg', 3, 0, 'OSI MODEL'),
(4, 'OSI', 3, 0, 'OSI MODEL'),
(5, 'mes.jpg', 4, 0, 'Fundamentals Of Literature'),
(6, 'mes2.jpg', 6, 8, 'Computer Organization'),
(7, 'OSI', 3, 12, 'OSI Model'),
(8, 'OSI', 3, 11, 'OSI MODEL');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(50) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(6, ' abc', 0),
(7, ' abc', 0),
(8, ' adf', 0),
(9, ' abc', 0),
(10, ' abc', 0),
(11, ' abc', 0),
(12, ' abc', 0),
(13, ' abc', 0),
(14, ' abc', 0),
(15, ' abc', 12),
(16, ' abc', 12),
(17, 'ktgm', 2),
(18, ' pvbr', 2),
(19, ' malabar', 13);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pollchoice`
--

CREATE TABLE `tbl_pollchoice` (
  `pollchoice_id` int(11) NOT NULL,
  `pollchoice_value` varchar(80) NOT NULL,
  `pollhead_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_pollchoice`
--

INSERT INTO `tbl_pollchoice` (`pollchoice_id`, `pollchoice_value`, `pollhead_id`) VALUES
(5, 'DJ Night', 4),
(6, 'Food Festival', 4),
(7, 'Stand-up Comedy', 4),
(8, 'Pizza', 5),
(9, 'Noodles', 5),
(10, 'Ice Cream', 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pollhead`
--

CREATE TABLE `tbl_pollhead` (
  `pollhead_id` int(11) NOT NULL,
  `pollhead_details` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_pollhead`
--

INSERT INTO `tbl_pollhead` (`pollhead_id`, `pollhead_details`) VALUES
(4, 'Which event would you prefer for the next college fest?'),
(5, 'What new item should be added to the canteen menu?');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_post`
--

CREATE TABLE `tbl_post` (
  `post_id` int(11) NOT NULL,
  `post_description` varchar(500) NOT NULL,
  `post_file` varchar(100) NOT NULL,
  `student_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_post`
--

INSERT INTO `tbl_post` (`post_id`, `post_description`, `post_file`, `student_id`) VALUES
(3, 'GANDHIJAYANDHI', 'mahtma gandhi.jpg', 0),
(4, 'Good Morning', 'flower.jpg', 0),
(5, 'Independence Day', 'Flag.jpg', 19),
(6, 'hi', 'flower.jpg', 19);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_semester`
--

CREATE TABLE `tbl_semester` (
  `semester_id` int(11) NOT NULL,
  `semester_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_semester`
--

INSERT INTO `tbl_semester` (`semester_id`, `semester_name`) VALUES
(2, 'Sem1'),
(3, 'Sem2'),
(4, 'Sem3'),
(5, 'Sem4'),
(6, 'Sem5'),
(7, 'Sem6');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student`
--

CREATE TABLE `tbl_student` (
  `student_id` int(11) NOT NULL,
  `student_name` varchar(80) NOT NULL,
  `student_email` varchar(80) NOT NULL,
  `student_address` varchar(100) NOT NULL,
  `student_photo` varchar(80) NOT NULL,
  `student_proof` varchar(80) NOT NULL,
  `department_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `student_securityquestion` varchar(500) NOT NULL,
  `student_answer` varchar(500) NOT NULL,
  `student_password` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_student`
--

INSERT INTO `tbl_student` (`student_id`, `student_name`, `student_email`, `student_address`, `student_photo`, `student_proof`, `department_id`, `course_id`, `student_securityquestion`, `student_answer`, `student_password`) VALUES
(15, 'Ashna ', 'ashnaakbar004@gmail.com', 'asdfghjkl', 'flower.jpg', 'cat.jpg', 3, 8, 'what is your lucky number?', '11', '123'),
(16, 'Meenu', 'meenu@gmail.com', 'abcdefghijjklmnopqrstuvwxyz', 'cat.jpg', 'flower.jpg', 3, 8, 'what is your lucky number?', '6', ''),
(18, 'Aysha', 'aysha@gmail.com', 'xcvbnm', 'flower.jpg', 'cat.jpg', 6, 7, 'what is your favourite food?', 'masala dosa', '567'),
(19, 'Aman', 'aman@gmail.com', 'qwertyuiopasdf', 'flower.jpg', 'cat.jpg', 4, 6, 'who is your role model?', 'A.P.J Abdul Kalam', '111'),
(20, 'Ameen', 'ameen@gmail.com', 'asdfghjkl', 'cat.jpg', 'flower.jpg', 4, 6, 'what is your lucky number?', '3', '345'),
(21, 'Badhri', 'badri@gmail.com', 'asdfghjkl', 'cat.jpg', 'flower.jpg', 6, 7, 'what is your lucky number?', '7', '888');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_studentchoice`
--

CREATE TABLE `tbl_studentchoice` (
  `studentchoice_id` int(11) NOT NULL,
  `pollchoice_id` int(11) NOT NULL,
  `pollhead_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_studentchoice`
--

INSERT INTO `tbl_studentchoice` (`studentchoice_id`, `pollchoice_id`, `pollhead_id`, `student_id`) VALUES
(3, 5, 4, 17),
(4, 10, 5, 17);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `subcategory_id` int(11) NOT NULL,
  `subcategory_name` varchar(50) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`subcategory_id`, `subcategory_name`, `category_id`) VALUES
(1, 'fy', 7),
(2, 'yg', 8),
(3, 'yy', 9),
(4, 'ss', 9),
(5, 'hjg', 9),
(6, 'rt', 10),
(7, 'ab', 13),
(8, 'integer', 12);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subject`
--

CREATE TABLE `tbl_subject` (
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(80) NOT NULL,
  `course_id` int(11) NOT NULL,
  `semester_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subject`
--

INSERT INTO `tbl_subject` (`subject_id`, `subject_name`, `course_id`, `semester_id`) VALUES
(1, 'Computer Network', 0, 0),
(3, 'Computer Network', 6, 0),
(4, 'Literary Studies', 7, 0),
(5, 'Marketing Management', 5, 0),
(6, 'Software Engineering', 8, 0),
(7, 'Java Programming', 6, 6);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(60) NOT NULL,
  `user_email` varchar(60) NOT NULL,
  `user_contact` varchar(50) NOT NULL,
  `user_address` varchar(80) NOT NULL,
  `user_gender` varchar(20) NOT NULL,
  `user_dob` varchar(40) NOT NULL,
  `user_photo` varchar(500) NOT NULL,
  `user_password` varchar(50) NOT NULL,
  `place_id` int(11) NOT NULL,
  `user_securityquestion` varchar(500) NOT NULL,
  `user_securityanswer` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_email`, `user_contact`, `user_address`, `user_gender`, `user_dob`, `user_photo`, `user_password`, `place_id`, `user_securityquestion`, `user_securityanswer`) VALUES
(4, 'Ashna Akbar', 'ashnaakbar@gmail.com', '7025572309', 'Pulickaparambil (H)Plamudy (P.O) KOttappady Kothamangalam Ernakulam', 'female', '2004-10-20', 'Screenshot 2025-03-12 180943.png', '12345678', 17, '', ''),
(6, 'Ashna Akbar', 'ashnaakbar004@gmail.com', '7025572309', 'ghghgmkuhy', 'female', '2025-06-23', 'Screenshot 2025-03-12 180943.png', '56789', 17, '', ''),
(7, 'Ashidha', 'ashi@gmail.com', '135', 'nhjohfghfhgfhg\r\n', 'female', '2009-04-15', 'WIN_20250530_14_56_49_Pro.jpg', '12345', 17, '', ''),
(8, 'Ashi', 'ashi1234@gmail.com', '9562997949', 'dfghjkl,lkk', 'female', '2009-02-10', 'sun set.png', '1234', 0, '', ''),
(9, 'Faseeh', 'fasee@gmail.com', '12345678', 'gyy7987989809', 'male', '2005-02-19', 'WIN_20250530_14_55_42_Pro.jpg', '13579', 18, '', ''),
(10, 'Ashna ', 'ashna@gmail.com', '0987654321', 'qwertyuiop', 'female', '2011-11-11', 'Untitled.png', '0987', 19, '', ''),
(11, 'Aneesa', 'aneesaa@gmail.com', '9562997949', 'qwertyuiop', 'female', '20000-11-11', 'WIN_20250530_14_57_05_Pro.jpg', '1357', 18, '', ''),
(12, 'Ashna Akbar', 'ashnaakbar004@gmail.com', '7025572309', 'zxcvbnm', 'female', '2005-05-20', 'WIN_20250530_14_56_52_Pro.jpg', '1234', 19, '', ''),
(13, 'Ashidha', 'ashi@gmail.com', '9562997949', 'asdfghjkl', 'female', '2009-04-15', 'flower.jpg', '9320', 0, '4', '5');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_academicyear`
--
ALTER TABLE `tbl_academicyear`
  ADD PRIMARY KEY (`academicyear_id`);

--
-- Indexes for table `tbl_adminreg`
--
ALTER TABLE `tbl_adminreg`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_announcement`
--
ALTER TABLE `tbl_announcement`
  ADD PRIMARY KEY (`announcement_id`);

--
-- Indexes for table `tbl_assignment`
--
ALTER TABLE `tbl_assignment`
  ADD PRIMARY KEY (`assignment_id`);

--
-- Indexes for table `tbl_assignsubject`
--
ALTER TABLE `tbl_assignsubject`
  ADD PRIMARY KEY (`assignsubject_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_chat`
--
ALTER TABLE `tbl_chat`
  ADD PRIMARY KEY (`chat_id`);

--
-- Indexes for table `tbl_chatgroup`
--
ALTER TABLE `tbl_chatgroup`
  ADD PRIMARY KEY (`chatgroup_id`);

--
-- Indexes for table `tbl_class`
--
ALTER TABLE `tbl_class`
  ADD PRIMARY KEY (`class_id`);

--
-- Indexes for table `tbl_classsem`
--
ALTER TABLE `tbl_classsem`
  ADD PRIMARY KEY (`classsem_id`);

--
-- Indexes for table `tbl_comment`
--
ALTER TABLE `tbl_comment`
  ADD PRIMARY KEY (`comment_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_course`
--
ALTER TABLE `tbl_course`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `tbl_department`
--
ALTER TABLE `tbl_department`
  ADD PRIMARY KEY (`department_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_faculty`
--
ALTER TABLE `tbl_faculty`
  ADD PRIMARY KEY (`faculty_id`);

--
-- Indexes for table `tbl_facultychat`
--
ALTER TABLE `tbl_facultychat`
  ADD PRIMARY KEY (`facultychat_id`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `tbl_like`
--
ALTER TABLE `tbl_like`
  ADD PRIMARY KEY (`like_id`);

--
-- Indexes for table `tbl_note`
--
ALTER TABLE `tbl_note`
  ADD PRIMARY KEY (`note_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_pollchoice`
--
ALTER TABLE `tbl_pollchoice`
  ADD PRIMARY KEY (`pollchoice_id`);

--
-- Indexes for table `tbl_pollhead`
--
ALTER TABLE `tbl_pollhead`
  ADD PRIMARY KEY (`pollhead_id`);

--
-- Indexes for table `tbl_post`
--
ALTER TABLE `tbl_post`
  ADD PRIMARY KEY (`post_id`);

--
-- Indexes for table `tbl_semester`
--
ALTER TABLE `tbl_semester`
  ADD PRIMARY KEY (`semester_id`);

--
-- Indexes for table `tbl_student`
--
ALTER TABLE `tbl_student`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `tbl_studentchoice`
--
ALTER TABLE `tbl_studentchoice`
  ADD PRIMARY KEY (`studentchoice_id`);

--
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`subcategory_id`);

--
-- Indexes for table `tbl_subject`
--
ALTER TABLE `tbl_subject`
  ADD PRIMARY KEY (`subject_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_academicyear`
--
ALTER TABLE `tbl_academicyear`
  MODIFY `academicyear_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_adminreg`
--
ALTER TABLE `tbl_adminreg`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_announcement`
--
ALTER TABLE `tbl_announcement`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_assignment`
--
ALTER TABLE `tbl_assignment`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_assignsubject`
--
ALTER TABLE `tbl_assignsubject`
  MODIFY `assignsubject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_chat`
--
ALTER TABLE `tbl_chat`
  MODIFY `chat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_chatgroup`
--
ALTER TABLE `tbl_chatgroup`
  MODIFY `chatgroup_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_class`
--
ALTER TABLE `tbl_class`
  MODIFY `class_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_classsem`
--
ALTER TABLE `tbl_classsem`
  MODIFY `classsem_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_comment`
--
ALTER TABLE `tbl_comment`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_course`
--
ALTER TABLE `tbl_course`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_department`
--
ALTER TABLE `tbl_department`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_faculty`
--
ALTER TABLE `tbl_faculty`
  MODIFY `faculty_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_facultychat`
--
ALTER TABLE `tbl_facultychat`
  MODIFY `facultychat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_like`
--
ALTER TABLE `tbl_like`
  MODIFY `like_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_note`
--
ALTER TABLE `tbl_note`
  MODIFY `note_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_pollchoice`
--
ALTER TABLE `tbl_pollchoice`
  MODIFY `pollchoice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_pollhead`
--
ALTER TABLE `tbl_pollhead`
  MODIFY `pollhead_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_post`
--
ALTER TABLE `tbl_post`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_semester`
--
ALTER TABLE `tbl_semester`
  MODIFY `semester_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_student`
--
ALTER TABLE `tbl_student`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tbl_studentchoice`
--
ALTER TABLE `tbl_studentchoice`
  MODIFY `studentchoice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `subcategory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_subject`
--
ALTER TABLE `tbl_subject`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
