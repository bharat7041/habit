-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 30, 2026 at 02:14 AM
-- Server version: 10.6.24-MariaDB-cll-lve
-- PHP Version: 8.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_update_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `change_requests`
--

CREATE TABLE `change_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `file` varchar(255) DEFAULT NULL,
  `status` enum('pending','done','stuck') NOT NULL DEFAULT 'pending',
  `remarks` text DEFAULT NULL,
  `done_at` datetime DEFAULT NULL,
  `certificate` varchar(255) DEFAULT NULL,
  `edited_from` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `change_requests`
--

INSERT INTO `change_requests` (`id`, `user_id`, `description`, `created_at`, `file`, `status`, `remarks`, `done_at`, `certificate`, `edited_from`) VALUES
(3, 8, 'new website launch \r\n\r\nsome add info \r\nbelow new file hospital', '2025-06-26 09:17:11', '1750929431_hospital staff list 2025 (1).pdf', 'done', NULL, '2025-07-14 23:30:36', NULL, NULL),
(4, 8, 'add some more', '2025-06-26 09:17:34', '1750929454_ranker list.docx', 'stuck', 'Please Provide the Academic Years of the Students', NULL, NULL, NULL),
(5, 8, 'add some more', '2025-06-26 09:19:12', '1750929552_1st year university exam paper April 2025 (1).pdf', 'done', NULL, '2025-07-14 23:59:16', NULL, NULL),
(6, 8, 'add more  student  list 2025', '2025-06-26 09:23:48', '1750929828_student details.docx', 'stuck', 'Please Provide the Academic Years of the Students', NULL, NULL, NULL),
(7, 8, 'result  1 year 2024', '2025-06-26 09:25:51', '1750929951_1 year vnsgu  august 2024.pdf', 'done', NULL, '2025-11-13 23:20:02', NULL, NULL),
(8, 8, '2 year bhms result', '2025-06-26 09:26:16', '1750929976_2 year 23 24.pdf', 'done', NULL, '2025-11-13 23:23:33', NULL, NULL),
(9, 8, '3 year march  result', '2025-06-26 09:27:11', '1750930031_3rd year vnsgu exam march 2024.pdf', 'done', NULL, '2025-11-13 23:26:00', NULL, NULL),
(10, 8, '4 year result', '2025-06-26 09:27:28', '1750930048_4th bhms vnsgu exam result 23 24.pdf', 'done', NULL, '2025-11-13 23:27:32', NULL, NULL),
(12, 3, 'Message from the I/C Principal - Change Designation and Change Photo\r\n\r\nBest Regards,\r\nDr. Sanjaykumar Patel\r\nI/C Principal', '2025-06-26 09:41:55', '1750930915_7c6bf148-cb9a-48a6-bdd1-bfc748cbd737.jfif', 'done', NULL, '2025-07-07 04:28:13', NULL, NULL),
(13, 3, 'Admission 2025 - 26\r\nCourse Duration: 2 years\r\nIntake:100 + 10 EWS\r\nFees per Sem.: Rs. 24,750\r\nEligibility: To pursue a Bachelor of Education (B.Ed), candidates must hold a recognized bachelor\'s degree with a minimum of 50%-55% aggregate marks and may need to clear an entrance exam, depending on the institution.\r\nAdmission Procedure:\r\nApply Online OR Visit our Campus\r\nFor Admission regarding query: 78628 30669', '2025-06-26 09:45:11', NULL, 'done', NULL, '2025-07-13 23:29:26', NULL, NULL),
(14, 3, 'Who will Teach You?\r\n1. Dr. Jayeshkumar Dhirubhai Patel - Remove \r\n2. Mr. Sagar Dineshbhai Tandel - Add  (Designation Assistant Professor, M.Sc., M.Ed., GSET (Education), Experiance 1 Year)', '2025-06-26 09:53:48', '1750931628_Sagar Tandel.jfif', 'stuck', 'I have removed \r\n1. Dr. Jayeshkumar Dhirubhai Patel.\r\n\r\nFor the Sagar Dineshbhai Tandel image is too much blur please provide proper images for that', NULL, NULL, NULL),
(15, 3, 'Who will Teach You?\r\nDr. Sanjaykumar Patel - Designation Change Incharge Principal', '2025-06-26 09:54:39', NULL, 'done', NULL, '2025-07-07 04:47:04', NULL, NULL),
(16, 3, 'Who will Teach You?\r\nMrs. Manali Hardikbhai Patel - Remove Faculty', '2025-06-26 09:56:01', NULL, 'done', NULL, '2025-07-07 04:45:56', NULL, NULL),
(17, 7, 'World Environment Day Celebration on 05-06-2025 at Vidhyadeep University', '2025-06-26 09:58:56', '1750931936_World Environment Day Celebration photos.docx', 'stuck', 'Activities will be add using your own post profile.', NULL, NULL, NULL),
(18, 7, 'INDUCTION PROGRAM ORGANISED BY VIDHYADEEP LAW COLLEGE', '2025-06-26 10:17:02', '1750933022_Induction programme photo-1.JPG', 'stuck', 'Activities will be add using your own post profile.', NULL, NULL, NULL),
(19, 7, 'Induction program Vidhyadeep Law College', '2025-06-26 10:18:22', '1750933102_Induction Program.docx', 'stuck', 'Activities will be add using your own post profile.', NULL, NULL, NULL),
(20, 7, 'INDUCTION PROGRAM ORGANISED BY VIDHYADEEP LAW COLLEGE', '2025-06-26 10:22:32', '1750933352_WhatsApp Image 2025-06-26 at 3.50.15 PM.jpeg', 'stuck', 'Activities will be add using your own post profile.', NULL, NULL, NULL),
(21, 7, 'INDUCTION PROGRAM WELCOME SPEECH', '2025-06-26 10:24:55', '1750933495_induction programme -3.pdf', 'stuck', 'Activities will be add using your own post profile.', NULL, NULL, NULL),
(22, 7, 'Correction in Principal Name\r\nCorrected Name: \"Dr. Batul Hammid\"\r\nthere is spelling mistake in website', '2025-06-27 06:58:53', NULL, 'done', NULL, '2025-07-13 23:33:43', NULL, NULL),
(23, 7, 'Programs offered:\r\n\r\n1. Graduate course- LL.B. (Make Correction)\r\n\r\n2. Post Graduate Course- 1. LL.M. (Criminal Law)\r\n                                         2. LL.M. (Business Law)\r\nAbove post graduation is not shown in website', '2025-06-27 07:02:12', NULL, 'stuck', 'I am not able to understand for this please can you confirm in which page i have to do the changes?', NULL, NULL, NULL),
(24, 7, 'Fee Structure\r\nB.A. LL.B.\r\nBBA LL.B.\r\n those two course fee structure is mentioned but these two course name is not shown in \"Program Offered\"', '2025-06-27 07:03:29', NULL, 'stuck', 'I am not able to understand for this please can you confirm in which page i have to do the changes?', NULL, NULL, NULL),
(26, 7, 'seminar by Legal Service Authority\r\nDate: 26-11-2024', '2025-06-27 07:34:13', '1751009653_Seminar by Legal Service Authority.docx', 'stuck', 'Activities will be add using your own post profile.', NULL, NULL, NULL),
(27, 7, 'Moot Court Practice\r\nDate:28-04-2025', '2025-06-27 07:40:28', '1751010028_First Moot Court Practice.docx', 'stuck', 'Activities will be add using your own post profile.', NULL, NULL, NULL),
(28, 7, 'Constitution Day Celebration and Youth Parliament\r\nDate: 26-11-2024', '2025-06-27 08:05:22', '1751011522_constitution Day Celebration.docx', 'stuck', 'Activities will be add using your own post profile.', NULL, NULL, NULL),
(29, 7, 'Youth Parliament\r\nDate: 26-11-2024', '2025-06-27 08:12:41', '1751011961_Youth Parliament.docx', 'stuck', 'Activities will be add using your own post profile.', NULL, NULL, NULL),
(30, 7, 'Gujarat High Court Visit\r\nDate:', '2025-06-27 08:19:55', '1751012395_Gujarat High Court Visit.docx', 'stuck', 'Activities will be add using your own post profile.', NULL, NULL, NULL),
(31, 7, 'Gujarat High Court Visit\r\nDate: 19-02-2025', '2025-06-27 08:22:28', NULL, 'stuck', 'Activities will be add using your own post profile.', NULL, NULL, NULL),
(33, 12, '\"Swachhata is not just a campaign, it\'s a movement ðŸ’ª\"', '2025-06-28 05:47:04', '1751089624_swachchhata abhiyan.jpg', 'done', NULL, '2025-07-14 23:37:36', NULL, NULL),
(39, 11, 'Month of June 2025 Website Update. Vidhyadeep Institute of Commerce.', '2025-06-30 06:58:37', '1751266717_Add two faculty photos.docx', 'stuck', 'Dear Sir,\r\nAll changes are done but\r\nfor events upload one\'s time you have to meet me.\r\nHere is my contact number Please call me when you free +91 70415 02002.', NULL, NULL, NULL),
(40, 9, 'Two new faculties in BBA & MBA program;\r\nDr. Zankhana Atodariya \r\nMs. Hetasvi Patel\r\n\r\nActivities of June month;\r\n- 19-20 June 2025\r\nTwo days Faculty Development Program on:\r\nUpskilling India: NEP 2020, Industry Linkages, And the road to Self-Reliance\r\n\r\n- 05 June 2025\r\nWorld Environment Day Celebration', '2025-06-30 08:29:03', '1751272143_Management website update j.docx', 'stuck', 'Activities will be add using your own post profile.', NULL, NULL, NULL),
(41, 12, 'Camp at Simalthu instead of field visit change the title\r\nalso change the photo', '2025-07-01 04:38:08', '1751344688_WhatsApp Image 2025-07-01 at 10.07.27 AM.jpeg', 'stuck', 'Please Provide me page in which page i have to do changes?', NULL, NULL, NULL),
(42, 15, 'Remove Rutvika Solanki name from Diploma Engineering From all Department.', '2025-07-04 08:26:12', NULL, 'done', NULL, '2025-07-07 01:55:29', NULL, NULL),
(43, 15, 'Remove Lab Photos from Diploma Electrical Engineering\r\n\r\n1.Electrical machine Lab\r\n2.Electrical and Electronics Engineering Lab\r\n3.Digital electronics Lab\r\n4.Power Electronics Lab', '2025-07-04 08:31:56', NULL, 'stuck', 'Should i Remove this Full Section?', NULL, NULL, NULL),
(44, 15, 'Remove Lab photos from chemical Department\r\n\r\nMechanical Operation Lab\r\nFluid Flow Operation Lab\r\nProcess Heat Transfer Lab\r\nMass Transfer Lab\r\nChemical Reaction Engineering Lab\r\nInstrumentation and Process Control Lab\r\nPetroleum refining and petrochemical Lab\r\nSafety and Pollution Control in Chemical Industry Lab', '2025-07-04 08:35:34', NULL, 'stuck', 'Should i Remove this Full Section?', NULL, NULL, NULL),
(45, 15, 'Change Principal Message and Image\r\n\"Welcome to the Diploma Engineering. Our aim is to provide quality technical education that combines strong academic foundations with practical skills and values. We are committed to nurturing our students into capable, responsible, and industry-ready professionals through dedicated teaching, hands-on training, and continuous support. Together, letâ€™s build a future driven by knowledge and innovation\"', '2025-07-04 08:41:07', '1751618467_WhatsApp Image 2025-06-14 at 11.55.22 AM.jpeg', 'done', NULL, '2025-07-07 00:25:20', NULL, NULL),
(46, 15, 'Remove faculty from Diploma Mechanical Department\r\n1. Ankit Oza\r\n2. Paresh Kataria', '2025-07-04 09:32:48', NULL, 'done', NULL, '2025-07-07 00:20:05', NULL, NULL),
(47, 15, 'change HOD of Computer Department \r\n1. In Sapna Patel change Head of department to Lecturer\r\n2. In Jaydeep Baria change Lecturer / I/C Head of Department\r\n\r\nchange HOD of IT Department \r\n1. In Sapna Patel change Head of department to Lecturer\r\n2. In Twinkal Solanki change Lecturer / I/C Head of Department', '2025-07-04 09:37:08', NULL, 'done', NULL, '2025-07-07 00:18:36', NULL, NULL),
(48, 15, 'Change in Intake\r\n\r\nElectrical Intake :120\r\nComputer Intake :240\r\nInformation Technology : 120\r\nChemical :120', '2025-07-04 09:40:44', NULL, 'done', NULL, '2025-07-07 00:13:41', NULL, NULL),
(49, 15, 'experience change in Harshad Joshi 8 years and MTech(EPE) Pursuing (MSU Baroda)', '2025-07-04 09:48:07', NULL, 'stuck', 'I am not Able to find the Harshad Joshi can you suggest me in which page i have to do changes?', NULL, NULL, NULL),
(52, 14, '1) Semester -VII & VIII syllabus pdf file is not getting open \r\n2) faculty addition- word file is sent to watsapp \r\n\r\nBhavin \r\nIram', '2025-07-08 07:15:51', NULL, 'stuck', 'Dear Mam,\r\n\r\nwe have to upload the syllabus from the ERP System so you have to first upload the syllabus in the Drive then you have to provide me then i can upload them in the website.', NULL, NULL, NULL),
(53, 7, 'Legal Drafting Competition, 2025', '2025-07-09 08:24:45', '1752049485_legal drafting competition, 2025 (2).jpeg', 'stuck', 'I am not able to understand what you want to ask? what should i do? also please provide page in which page i need to do the changes?', NULL, NULL, NULL),
(54, 7, 'legal drafting competition, 2025 date:08-07-2025', '2025-07-09 08:25:23', '1752049523_legal drafting competition, 2025(1).jpeg', 'stuck', 'I am not able to understand what you want to ask? what should i do? also please provide page in which page i need to do the changes?', NULL, NULL, NULL),
(55, 7, 'legal drafting competition, 2025 date: 08-07-2025', '2025-07-09 08:25:53', '1752049553_legal drafting competition, 2025.jpeg', 'stuck', 'I am not able to understand what you want to ask?\r\nwhat should i do?\r\nalso please provide page in which page i need to do the changes?\r\n', NULL, NULL, NULL),
(56, 17, 'Revise the teaching framework for BCA sem 1', '2025-07-11 06:22:24', '1752214944_Sem - 1.pdf', 'done', NULL, '2025-07-13 23:07:21', NULL, NULL),
(57, 17, 'Revise the teaching framework for BCA sem - 5', '2025-07-11 06:26:45', '1752215205_Sem - 5.pdf', 'done', NULL, '2025-07-13 23:06:18', NULL, NULL),
(58, 17, 'Revise the teaching framework for BCA  sem - 6', '2025-07-11 06:27:47', '1752215267_Sem - 6.pdf', 'done', NULL, '2025-07-13 23:05:02', NULL, NULL),
(62, 8, 'new 15 - 7 - 2025  student  list 2025', '2025-07-15 09:30:46', '1752571846_student details 24-25.docx', 'pending', NULL, NULL, NULL, 6),
(63, 8, 'time table 2024- 2025', '2025-07-15 09:31:38', '1752571898_2024 2025 time table.pdf', 'pending', NULL, NULL, NULL, NULL),
(64, 19, 'Remove the underlines in the content of \'Programs We offers\' section.', '2025-07-15 10:03:17', NULL, 'done', NULL, '2025-07-15 03:06:30', NULL, NULL),
(65, 8, '1 year batch ranker list  23- 25', '2025-07-15 10:14:53', '1752574493_1 year bach 23- 25  ranker list.jpeg', 'done', NULL, '2025-11-13 23:07:01', NULL, NULL),
(66, 8, '3 rd year ranker list 24- 25', '2025-07-15 10:17:11', '1752574631_3RD VNSGU ranker list 24- 25.jpg', 'stuck', 'For the 2nd rank there are 2 students and one of the student name not given.', NULL, NULL, NULL),
(67, 8, 'mahavir sharma add image change spell mistake  on Academic Council Members', '2025-07-15 10:20:05', '1752574805_dr mahavir sharma.jpeg', 'done', NULL, '2025-07-16 00:03:09', NULL, NULL),
(68, 19, 'Correct Spelling of college at home page instead of collage', '2025-07-16 03:55:38', NULL, 'done', NULL, '2025-07-15 23:37:17', NULL, NULL),
(69, 19, 'Add tab of VCP with VIP in pharmacy department at university page', '2025-07-16 03:57:01', NULL, 'done', NULL, '2025-08-02 02:20:03', NULL, NULL),
(70, 19, 'B.pharm syallabus is not open at web site page', '2025-07-16 03:58:15', NULL, 'stuck', 'For this You have to add the syllabus in the Drive link For that You have to meet me i will understand you how to do that.', NULL, NULL, NULL),
(71, 19, 'Add fees of B.Pharm\r\nFees- 75000\r\nChange Admission year -2025-26', '2025-07-16 03:59:50', NULL, 'done', NULL, '2025-07-15 23:33:31', NULL, NULL),
(72, 19, 'Add intake of students 60 instead of 100', '2025-07-16 04:00:47', NULL, 'done', NULL, '2025-07-15 23:32:54', NULL, NULL),
(73, 19, 'Change faculty profile\r\nIn Pharmaceutics department \r\nHead of Institute - Dr. Manish B Goyani\r\nAssociate professor - Mukund P. Patel M.Pharm (Ph.D)\r\nAssistant professor - Harsh Joshi M.Pharm', '2025-07-16 04:04:57', NULL, 'done', NULL, '2025-07-15 23:30:24', NULL, NULL),
(74, 18, 'Remove Fake Profile of Honorable Provost Sir (Dr. Vipul R. Shastri )', '2025-07-16 04:38:11', NULL, 'done', NULL, '2025-07-15 22:45:00', NULL, NULL),
(75, 14, '1) B. Pharm Semester -VII syllabus pdf file uploaded (ERP)\r\n\r\nPdf file report from ERP is uploaded in folder', '2025-07-17 05:57:50', NULL, 'done', NULL, '2025-08-22 00:21:42', NULL, 61),
(77, 20, 'Home page design-Student section and news section', '2025-07-18 11:00:37', NULL, 'done', NULL, '2025-07-18 04:30:15', NULL, NULL),
(78, 20, 'Dynamically allocate news section from the database', '2025-07-18 11:01:50', NULL, 'done', NULL, '2025-07-18 04:30:06', NULL, NULL),
(79, 20, 'M. Tech data upload for civil engineering', '2025-07-18 11:02:52', NULL, 'done', NULL, '2025-07-18 04:29:56', NULL, NULL),
(80, 20, 'M. Tech data upload for Mechanical engineering', '2025-07-18 11:03:05', NULL, 'done', NULL, '2025-07-18 04:29:50', NULL, NULL),
(81, 20, 'M. Tech data upload for Electrical engineering', '2025-07-18 11:03:23', NULL, 'done', NULL, '2025-07-18 04:29:44', NULL, NULL),
(82, 20, 'M. Tech data upload for IT engineering', '2025-07-18 11:03:34', NULL, 'done', NULL, '2025-07-18 04:29:38', NULL, NULL),
(83, 20, 'Syllabus upload for all stream B. Tech', '2025-07-18 11:04:39', NULL, 'done', NULL, '2025-07-18 04:29:34', NULL, NULL),
(84, 20, 'Syllabus upload for all stream M. Tech', '2025-07-18 11:04:44', NULL, 'done', NULL, '2025-07-18 04:29:27', NULL, NULL),
(85, 20, 'Teaching scheme upload for all stream B. Tech', '2025-07-18 11:05:40', NULL, 'done', NULL, '2025-07-18 04:29:22', NULL, NULL),
(86, 20, 'Teaching scheme upload for all stream M. Tech', '2025-07-18 11:05:46', NULL, 'done', NULL, '2025-07-18 04:29:17', NULL, NULL),
(87, 20, 'Small content changes for all stream', '2025-07-18 11:06:32', NULL, 'done', NULL, '2025-07-18 04:29:12', NULL, NULL),
(88, 20, 'Change HOD - Urmila Chauhan- Chemical dep.', '2025-07-18 11:08:24', NULL, 'done', NULL, '2025-07-18 04:29:07', NULL, NULL),
(89, 20, 'Change HOD - Pritika Prajapati- Civil Department.', '2025-07-18 11:08:51', NULL, 'done', NULL, '2025-07-18 04:29:01', NULL, NULL),
(90, 20, 'Changes in footer (design & content both)', '2025-07-18 11:09:24', NULL, 'done', NULL, '2025-07-18 04:28:54', NULL, NULL),
(91, 20, 'Home page design related changes', '2025-07-18 11:10:31', NULL, 'done', NULL, '2025-12-11 20:48:37', NULL, NULL),
(92, 20, 'Add the latest news in all departments', '2025-07-18 11:12:56', NULL, 'done', NULL, '2025-07-18 04:28:46', NULL, NULL),
(93, 20, 'Add Laboratories in the Specific Departments as per the Document.', '2025-07-18 11:13:39', NULL, 'done', NULL, '2025-07-18 04:28:40', NULL, NULL),
(94, 20, 'Programs Section Design Change', '2025-07-18 11:22:23', NULL, 'done', NULL, '2025-07-18 04:28:34', NULL, NULL),
(95, 20, 'Placement Logo Design Changes', '2025-07-18 11:24:15', NULL, 'done', NULL, '2025-12-11 20:48:46', NULL, NULL),
(96, 12, 'https://vip.vidhyadeepuni.ac.in/bpt.php\r\nkindly upload to new faculty photo on this page (explore BPT where- who teach you)', '2025-07-19 07:47:09', '1752911229_WhatsApp Image 2025-06-30 at 10.23.28.jpeg', 'stuck', 'Please provide me the name of the faculty and Education and Experience..', NULL, NULL, NULL),
(97, 3, 'I kindly request you to update the official website to reflect the recent change in my academic title and qualifications. The details are as follows:\r\n\r\nPrevious Details:\r\nName: Mr. Amitkumar Siyaram Yadav\r\nQualification: M.A., M.Ed., M.Phil., Ph.D. (Education) Pursuing\r\n\r\nUpdated Details:\r\nName: Dr. Amitkumar Siyaram Yadav\r\nQualification: M.A., M.Ed., M.Phil., Ph.D. (Education)\r\n\r\nI would appreciate it if the necessary changes could be made at your earliest convenience. Please let me know once the update is completed or if any further information is required.\r\nThank you for your kind attention and support.', '2025-07-21 10:13:07', NULL, 'done', NULL, '2025-07-21 20:26:27', NULL, NULL),
(98, 8, 'https://portal.vidhyadeepuni.ac.in/submit_request.php   add  image below write Dr. Avani B. Patel\r\nHomoeopathy\r\nMember', '2025-07-24 06:09:30', '1753337370_dr avani patel.jpeg', 'done', NULL, '2025-07-23 23:57:00', NULL, NULL),
(99, 3, 'Subject: Update of Editorial Board Details and Publisher Information on VMRJ Website\r\n\r\nDear Web Administrator/Technical Team,\r\n\r\nI hope this message finds you well.\r\n\r\nKindly update the VIDUNI Multidisciplinary Research Journal (VMRJ) website with the following revisions:\r\n\r\nEditorial Board Section:\r\n\r\nRetain the photographs of all editorial board members.\r\n\r\nUpdate the accompanying details to include only the following for each member:\r\n\r\nDesignation\r\n\r\nDepartment\r\n\r\nOfficial/Institutional Email Address\r\n\r\nPublisher Information:\r\nPlease ensure the full contact address of the publisher is clearly displayed on the journal website. Include the following:\r\n\r\nPublisher Name: Vidhyadeep University \r\n\r\nFull Address: Vidhyadeep University, Kim Olpad Highway At and Post Anita (Kim)  394110 Gujarat.\r\nOfficial Email Address: vidunijournal@vidhyadeepuni.ac.in\r\n\r\nThese updates are essential to maintain transparency, authenticity, and compliance with academic publishing standards.\r\n\r\nThank you for your cooperation and prompt action in this matter.\r\n\r\nWarm regards,\r\nDr. Amitkumar Yadav\r\nAssistant Professor\r\nVIDUNI Multidisciplinary Research Journal (VMRJ)\r\nEmail: amit.yadav@vidhyadeepuni.ac.in', '2025-07-24 06:35:45', NULL, 'done', NULL, '2025-07-29 23:01:14', NULL, NULL),
(100, 9, 'Changes in syllabus of BBA', '2025-07-28 03:39:33', NULL, 'stuck', 'Please Meet me i will Guide you how to add Syllabus in the Website you have to first attach all syllabus in the Drive Link', NULL, NULL, NULL),
(101, 11, 'No Change', '2025-07-28 03:47:11', NULL, 'done', NULL, '2025-08-22 00:28:41', NULL, NULL),
(102, 19, 'Remove head of department Mukund Patel. And add Head of Institute Dr. Manish B Goyani', '2025-07-28 09:16:23', NULL, 'done', NULL, '2025-08-02 02:19:44', NULL, NULL),
(103, 19, 'Add new tab at university site of vidhyadeep college of pharmacy', '2025-07-28 09:17:49', NULL, 'done', NULL, '2025-08-02 02:19:37', NULL, NULL),
(104, 19, 'At website page correct font of Vidhyadeep College of Pharmacy', '2025-07-28 09:19:35', NULL, 'done', NULL, '2025-08-02 02:18:28', NULL, NULL),
(105, 19, 'Add d.pharm fees 38587.\r\nChange admission 2024-25 to admission 225-26', '2025-07-28 09:21:26', NULL, 'done', NULL, '2025-08-02 02:18:20', NULL, NULL),
(106, 19, 'Add admission 2025-26', '2025-07-28 09:21:44', NULL, 'done', NULL, '2025-08-02 02:18:15', NULL, NULL),
(107, 4, 'Instead of Ms.Anjana sanghani \r\nNew Name (HoD): Dr.Pooja Desai \r\n                       Assistant professor (Microbiology) \r\n                       Experience: 16 year', '2025-07-28 12:57:56', '1753707476_Dr. Pooja C Desai_Photo.jpg', 'done', NULL, '2025-07-28 23:55:02', NULL, 76),
(108, 4, 'Remove  Ms. Miral Ramani (B.Sc../M.Sc Physical Chemistry).\r\nNew Name: Mr. Naitik Patel\r\n                   Teaching Assistant (Adhoc)\r\n                  (B.Sc./M.Sc. Physical Chemistry)\r\n                             Fresher', '2025-07-28 13:03:55', '1753707835_naitik Patel (Science).jpeg', 'done', NULL, '2025-07-28 23:54:59', NULL, NULL),
(109, 21, 'flash this pdf in website front page', '2025-08-09 11:24:20', '1754738660_Vicait.jpg', 'done', NULL, '2025-08-13 00:29:31', NULL, NULL),
(110, 21, 'flash this in website page', '2025-08-09 11:24:55', '1754738695_Vicait.pdf', 'done', NULL, '2025-08-13 00:29:28', NULL, NULL),
(111, 3, 'Who will Teach You?\r\n1. Dr. Jayeshkumar Dhirubhai Patel - Remove \r\n2. Mr. Sagar Dineshbhai Tandel - Add  (Designation Assistant Professor, M.Sc., M.Ed., GSET (Education), Experiance 1 Year)', '2025-08-11 09:57:14', '1754906234_Sagar Photo.jfif', 'done', NULL, '2025-08-13 00:34:45', NULL, 14),
(112, 3, 'Who will Teach You?\r\n1. Dr. Jayeshkumar Dhirubhai Patel - Remove \r\n2. Mr. Sagar Dineshbhai Tandel - Add  (Designation Assistant Professor, M.Sc., M.Ed., GSET (Education), Experiance 1 Year)', '2025-08-11 09:58:26', '1754906306_Sagar Photo.jfif', 'done', NULL, '2025-08-13 00:34:51', NULL, 14),
(113, 14, 'Upload PCI Approval Letter for 2025-2026.\r\nVidhyadeep Institute of Pharmacy', '2025-08-22 07:09:24', '1755846564_PCI APPROVAL 2025-2026.pdf', 'done', NULL, '2025-08-22 00:17:18', NULL, NULL),
(114, 4, 'Change Principal name, HoD name, academic coordinator name with photograph and designation (interchange names & images)\r\nNew :-\r\nI/C Principal name : Dr.Pooja Desai \r\nHoD and academic coordinator : Dr.Siddhi Shah', '2025-08-26 06:36:32', NULL, 'done', NULL, '2025-09-03 22:31:37', NULL, NULL),
(116, 14, 'Please upload at website', '2025-09-13 07:46:53', '1757749613_IMG-20250913-WA0003.jpg', 'done', NULL, '2025-09-18 00:25:21', NULL, 115),
(117, 17, 'Display this image on the website\'s front page.', '2025-09-16 08:27:04', '1758011224_WhatsApp Image 2025-09-13 at 3.46.48 PM.jpeg', 'stuck', 'I can upload this but i have to remove Current popup are you agree with this?', NULL, NULL, NULL),
(118, 17, 'Greetings from the Department of Computer & Information Technology, Vidhyadeep University.\r\n\r\nWe are pleased to inform you that our institute is organizing the Internal Hackathon - 2025 This event aims to provide a platform for students to showcase their technical skills, creativity, and problem-solving abilities while working on real-world challenges.  \r\n\r\nðŸ“… Date: 18th â€“ 19th September 2025\r\nâ° Time: 9:30 AM â€“ 3:30 PM\r\nðŸ“ Venue: Vidhyadeep University Campus (Lab 110)\r\n     Team Size: Maximum 6 members per team\r\n\r\nCoordinators:\r\nMs. Priti Dhimmar â€“ Assistant Professor\r\nMs. Jyoti Maurya â€“ Assistant Professor', '2025-09-16 08:27:26', NULL, 'stuck', 'What should i do for this...', NULL, NULL, NULL),
(121, 8, '2025 BHMS 4 year ranker/toper jpg', '2025-09-19 05:32:24', '1758259944_4 year toper.jpeg', 'pending', NULL, NULL, NULL, NULL),
(122, 4, 'NEW Employee added,\r\nName of Employee :  Dr.Harsha Agrawal\r\nDesignation : Assistant Professor (Chemistry)\r\nExperience : 3 year', '2025-09-19 05:34:15', '1758260055_Dr. Harsha Agrawal.jpeg', 'done', NULL, '2025-09-20 02:58:37', NULL, NULL),
(123, 4, 'Remove : Ms. Shreya Patel (B.Sc. Physics)\r\n\r\nNew Employee Added,\r\nName of Employee : Mr. Naitik Patel\r\nB.Sc./M.Sc. / Ph.D - pursuing  \r\nDesignation : Teaching Assistant (Analytical Chemistry)\r\nExperience : 01 year', '2025-09-19 05:40:21', '1758260421_Mr. Naitik Patel.jpeg', 'done', NULL, '2025-09-20 02:58:29', NULL, NULL),
(124, 15, 'Electrical Department experience change in Harshad Joshi 8 years and MTech(EPE) Pursuing (MSU Baroda)', '2025-09-20 05:36:18', NULL, 'done', NULL, '2025-11-13 21:51:16', NULL, 49),
(125, 15, 'Yes Remove all Photos of lab of Chemical Department', '2025-09-20 05:37:27', NULL, 'done', NULL, '2025-12-11 20:49:37', NULL, 44),
(126, 15, 'Remove Lab Photos from Diploma Electrical Engineering\r\n\r\nlabeled as below  \r\n1.Electrical machine Lab\r\n2.Electrical and Electronics Engineering Lab\r\n3.Digital electronics Lab\r\n4.Power Electronics Lab', '2025-09-20 05:38:15', NULL, 'done', NULL, '2025-09-21 22:24:57', NULL, 43),
(127, 15, 'Add This Faculty in Diploma Electrical Department\r\nVruttikbhai Ratilalbhai Gamit\r\nLECTURER\r\nB.E-ELECTRICAL ENGINRRNG', '2025-09-20 09:50:34', '1758361834_vrutik.png', 'done', NULL, '2025-09-21 22:24:05', NULL, NULL),
(128, 15, 'Add This Faculty in Diploma Computer Department\r\nMISS. AENI NARENDRAKUMAR PARMAR\r\nLECTURER\r\nB.E-COMPUTER ENGINEERING', '2025-09-20 09:53:59', '1758362039_AENI.png', 'done', NULL, '2025-09-21 22:22:10', NULL, NULL),
(129, 15, 'Add This Faculty in Diploma IT Department\r\nMR. DARSH CHIRAGBHAI MEHTA\r\nLECTURER\r\nB.E-COMPUTER ENGINEERING', '2025-09-20 09:57:14', '1758362234_DARSH.png', 'done', NULL, '2025-09-21 22:19:44', NULL, NULL),
(130, 15, 'From Diploma Chemical Department Remove 5th and 6th semester syllabus.', '2025-09-20 10:00:50', NULL, 'done', NULL, '2025-09-21 22:17:26', NULL, NULL),
(131, 15, 'Change Message from the HOD in Diploma Information Technology.\r\n\r\nMessage from the Head of Department \r\n\r\nDear Students,\r\nOur Information Technology Department is dedicated to providing a strong foundation in computing principles while preparing you to excel in the fast changing digital world. We foster an environment of creativity, problem-solving, and hands-on learning to equip you with the skills needed for real-world applications.\r\n\r\nAs future IT professionals, you will play a key role in driving innovation, improving connectivity, and shaping the future of technology. Our faculty is committed to guiding you throughout your academic journey and encouraging you to achieve your full potential.\r\n\r\nI urge you to engage actively in learning, collaborate with peers, and make the most of opportunities through projects, internships, and industry partnerships.\r\n\r\nMrs. Twinkal Solanki\r\nI/C Head of Department', '2025-09-20 10:21:34', NULL, 'done', NULL, '2025-09-21 22:16:25', NULL, NULL),
(132, 15, 'Change Message from the HOD in Diploma Computer.\r\n\r\nMessage from the Head of Department\r\n\r\nDear Students,\r\n\r\nOur Computer Engineering Department is committed to building a strong foundation in computing and innovation. We strive to create an environment that promotes critical thinking, creativity, and practical skills essential for solving real-world challenges.\r\n\r\nAs future computer engineers, you will shape the digital future by driving advancements in technology and improving lives. I encourage you to engage fully in learning, collaborate with peers, and explore opportunities through projects, internships, and research.\r\n\r\nMr. Jaydeep Baria\r\nI/C Head of Department', '2025-09-20 10:27:09', NULL, 'done', NULL, '2025-09-21 22:14:26', NULL, NULL),
(133, 9, 'One New faculty in BBA&MBA program\r\n-Rutviksinh Thakor\r\nTwo Faculty Resigned\r\n-Mrs. Nilofar Shaikh \r\n-Dr. Kiran Patel', '2025-09-23 08:30:07', '1758616207_Website August.docx', 'done', NULL, '2025-09-23 02:21:51', NULL, NULL),
(134, 7, 'kindly remove the the name of Dr batul Hammid  and shubham varma', '2025-09-23 09:11:12', NULL, 'done', NULL, '2025-10-09 22:02:36', NULL, NULL),
(135, 7, 'add the name of new faculty siddhi Dalwala', '2025-09-23 09:12:20', '1758618740_WhatsApp Image 2025-09-22 at 3.42.41 PM.jpeg', 'stuck', 'please upload proper image and designation', NULL, NULL, NULL),
(136, 15, 'Remove \"Fire Technology and Safety\" from Programs We Offer \r\nhttps://vieat.dip.vidhyadeepuni.ac.in/', '2025-09-23 09:26:12', NULL, 'done', NULL, '2025-11-13 21:48:04', NULL, NULL),
(137, 15, 'Write two time Zero (00XXXXXX) before all subject code (1st Sem, 2nd Sem, 3rd Sem) in Diploma Civil Engineering Branch curriculum .', '2025-09-23 09:40:19', '1758620419_Screenshot 2025-09-23 132749.png', 'done', NULL, '2025-11-15 00:27:44', NULL, NULL),
(138, 7, 'how we can edit in already created blog ..because at the time of posting it doesn\'t show any error ?', '2025-09-23 09:59:37', NULL, 'done', NULL, '2025-12-11 20:49:04', NULL, NULL),
(139, 7, 'in message Principal by Dr Batul hammid replace with Hemal shastri', '2025-09-24 06:34:37', NULL, 'done', NULL, '2025-10-09 21:52:08', NULL, NULL),
(140, 4, 'Change Image\r\n  I/C Principal : Dr. Pooja Desai \r\nAssistant professor\r\nExperience : 16 years (Microbiology)', '2025-09-24 09:28:45', '1758706125_Dr.Pooja Desai.jpeg', 'done', NULL, '2025-09-24 22:40:36', NULL, NULL),
(141, 8, 'Admission Overview (bhms  some change)', '2025-09-24 09:57:29', '1758707849_Admission Overview.docx', 'done', NULL, '2025-10-09 22:04:53', NULL, NULL),
(142, 8, 'Hospital Staff List 2025', '2025-09-25 04:41:01', '1758775261_Hospital Staff List 2025.docx', 'done', NULL, '2025-10-09 21:19:58', NULL, NULL),
(143, 23, 'I am  Nikhil Trivedi Teaching Assistan of Vidhyadeep Institute of Liberal Arts in English\r\nExperience :- 10 years in school\r\nM.A (English Literature) \r\nPh. D Pursuing ( English Literature) \r\nPlz add my image in arts faculty instead of Ms Archana Ranjan. \r\nRemove Ms.Archana ranjan image of Arts Faculty', '2025-09-27 04:29:43', '1758947383_IMG-20250927-WA0006.jpg', 'done', NULL, '2025-09-26 22:42:49', NULL, NULL),
(144, 23, 'Plz change Activity design, programe show in footer.', '2025-09-27 05:46:56', NULL, 'done', NULL, '2025-09-26 23:01:34', NULL, NULL),
(145, 23, 'Plz Add Banner,', '2025-09-27 05:48:00', NULL, 'done', NULL, '2025-12-11 20:49:49', NULL, NULL),
(146, 11, 'REQUEST TO UPDATE SYALLUBUS IN WEBSITE\r\n(SYALLABUS IS UPDATED IN GOOGLE DRIVE)', '2025-09-30 09:27:02', NULL, 'done', NULL, '2025-10-09 21:23:33', NULL, NULL),
(147, 9, 'Request to update syllabus in website\r\n( syllabus is updated in the drive)', '2025-09-30 09:47:09', NULL, 'done', NULL, '2025-10-09 21:23:45', NULL, NULL),
(148, 9, 'Two new faculties in BBA & MBA program;\r\nDr. Zankhana Atodariya \r\nMs. Hetasvi Patel', '2025-09-30 09:48:06', NULL, 'done', NULL, '2025-10-06 03:45:34', NULL, 40),
(149, 9, 'Two new faculties in VIBA\r\n- Mr. Sachin Singh\r\nMBA in Finance\r\n1+years\r\n- Mr. Navendu Bakaya\r\nMBA in Business Analytics\r\n4+ Years', '2025-10-01 06:01:39', '1759298499_NEW FACULTY IMAGE.docx', 'done', NULL, '2025-10-04 02:40:33', NULL, NULL),
(150, 10, 'Instead of  ANM course syllabus uploaded engineering syllabus please change this syllabus which i attached', '2025-10-03 06:29:58', '1759472998_ANM.pdf', 'done', NULL, '2025-10-04 02:40:24', NULL, NULL),
(151, 10, 'instead of GNM syllabus you uploaded engineering department syllabus, please change this syllabus which i attached file with', '2025-10-03 06:31:19', '1759473079_GNM.pdf', 'done', NULL, '2025-10-04 02:40:21', NULL, NULL),
(153, 10, 'In breastfeeding week on event date is 01-jan-1970 and photo have not seen instead of these dates 29-09-2025 date have to mention on website and photos', '2025-10-06 04:48:35', '1759726115_heart day 2.PNG', 'done', NULL, '2025-10-06 03:44:30', NULL, NULL),
(154, 8, 'anatomy 1  2025 1 year', '2025-10-08 04:56:51', '1759899411_anatomy 1  2025 1 year.pdf', 'done', NULL, '2025-10-09 00:33:45', NULL, NULL),
(155, 8, 'anatomy 2 2025 1year', '2025-10-08 04:57:10', '1759899430_anatomy 2 2025 1year.pdf', 'done', NULL, '2025-10-09 00:33:54', NULL, NULL),
(156, 8, 'fmt 2025 2 year', '2025-10-08 04:57:27', '1759899447_fmt 2025 2 year.pdf', 'done', NULL, '2025-10-09 00:40:03', NULL, NULL),
(157, 8, 'gynac 1 2025 3 year', '2025-10-08 04:57:43', '1759899463_gynac 1 2025 3 year.pdf', 'done', NULL, '2025-10-09 00:50:40', NULL, NULL),
(158, 8, 'gynac 2  2025 3 year', '2025-10-08 04:57:58', '1759899478_gynac 2  2025 3 year.pdf', 'done', NULL, '2025-10-09 00:50:47', NULL, NULL),
(159, 8, 'mm 1 2025 4 year', '2025-10-08 04:58:10', '1759899490_mm 1 2025 4 year.pdf', 'done', NULL, '2025-10-09 00:26:22', NULL, NULL),
(160, 8, 'mm 2 2025 2 year', '2025-10-08 04:58:25', '1759899505_mm 2 2025 2 year.pdf', 'done', NULL, '2025-10-09 00:24:10', NULL, NULL),
(161, 8, 'mm 2 2025 4 year', '2025-10-08 04:58:45', '1759899525_mm 2 2025 4 year.pdf', 'done', NULL, '2025-10-09 00:24:03', NULL, NULL),
(162, 8, 'organon 2025 2 year', '2025-10-08 04:58:59', '1759899539_organon 2025 2 year.pdf', 'done', NULL, '2025-10-09 00:09:02', NULL, NULL),
(163, 8, 'organon 2025 3 year', '2025-10-08 04:59:15', '1759899555_organon 2025 3 year.pdf', 'done', NULL, '2025-10-09 00:04:19', NULL, NULL),
(164, 8, 'organon 2025 3 year', '2025-10-08 04:59:25', '1759899565_organon 2025 3 year.pdf', 'stuck', 'need to upload related paper.', NULL, NULL, NULL),
(165, 8, 'patho 1 2025 2 year', '2025-10-08 04:59:42', '1759899582_patho 1 2025 2 year.pdf', 'done', NULL, '2025-10-09 01:05:45', NULL, NULL),
(166, 8, 'pharmacy 2025 1 year', '2025-10-08 04:59:56', '1759899596_pharmacy 2025 1 year.pdf', 'done', NULL, '2025-10-08 23:51:10', NULL, NULL),
(167, 8, 'physio 1 2025 1 year', '2025-10-08 05:00:08', '1759899608_physio 1 2025 1 year.pdf', 'done', NULL, '2025-10-08 23:48:25', NULL, NULL),
(168, 8, 'physio 2 2025 1 year', '2025-10-08 05:00:29', '1759899629_physio 2 2025 1 year.pdf', 'done', NULL, '2025-10-08 23:39:38', NULL, NULL),
(169, 8, 'surgery 1 2025 3year', '2025-10-08 05:00:41', '1759899641_surgery 1 2025 3year.pdf', 'done', NULL, '2025-10-08 23:34:11', NULL, NULL),
(170, 8, 'surgery 2 2025 3 year', '2025-10-08 05:00:57', '1759899657_surgery 2 2025 3 year.pdf', 'done', NULL, '2025-10-08 23:30:41', NULL, NULL),
(171, 8, 'Hospital Staff List 2025 new', '2025-10-08 09:05:11', '1759914311_Hospital Staff List 2025 (2).docx', 'done', NULL, '2025-10-08 23:10:43', NULL, NULL),
(172, 8, 'Website Staff List 2025-26 UPDATE 40 STAFF UPDATE new', '2025-10-08 09:14:57', '1759914897_Website Staff List 2025-26 UPDATE 40 STAFF UPDATE.docx', 'done', NULL, '2025-10-08 22:19:54', NULL, NULL),
(173, 8, 'VIDHYADEEP HOMOEOPATHIC MEDICAL COLLEGE 1 year 2025', '2025-10-08 09:20:47', '1759915247_VIDHYADEEP HOMOEOPATHIC MEDICAL COLLEGE 1 year 2025.docx', 'done', NULL, '2025-10-09 02:29:18', NULL, NULL),
(174, 8, 'organon 2025 3 year  aavuj chhe  exam paper', '2025-10-09 08:46:34', '1759999594_organon 2025 3 year.pdf', 'done', NULL, '2025-10-09 02:19:01', NULL, 164),
(175, 8, 'Admission Details', '2025-10-09 08:48:57', '1759999737_Admission Details  new.docx', 'done', NULL, '2025-10-09 02:29:23', NULL, NULL),
(176, 3, 'Principal Biography\r\n\r\nFull Name:\r\nDr. Sanjaykumar Bhikhabhai Patel\r\n\r\nDesignation:\r\nPrincipal\r\n\r\nQualification:\r\nPh.D. in Education (Shri Govind Guru University, Godhra)\r\nM.Ed. (Sardar Patel University, Vallabh Vidyanagar, Anand)\r\nM.A. (Entire Sanskrit, Veer Narmad South Gujarat University, Surat)\r\n\r\nExperience:\r\nOver 14 years of academic and administrative experience in teacher education.\r\n\r\nArea of Expertise / Research Interest:\r\nEducational Technology, Digital Pedagogy, Communication Skills in Education, Sanskrit Pedagogy, and Functional Language Competence Development.\r\n\r\nAchievements / Awards / Recognitions:\r\n\r\nPresented multiple research papers at national and international seminars.\r\n\r\nServed as coordinator and chairperson in academic conferences.\r\n\r\nEditor of the Journal of Youngish Teacher Interaction Forum (YTIF), ISSN: 2395â€“6437.\r\n\r\nActive contributor to policy discussions, including participation as an expert in the State-Level Round Table Conference on the Draft National Education Policy (2019).\r\n\r\nRecognized for research contributions in digital learning and innovative teaching practices.\r\n\r\nMessage from the Principal:\r\nEducation is the most powerful medium for shaping individuals and societies. I believe in preparing students and teachers who are digitally competent, ethically grounded, and lifelong learners. My mission is to create an environment where innovation meets tradition, and technology enhances the human touch in teaching. Through collaborative learning, digital integration, and value-based education, we aim to nurture professionals who contribute meaningfully to our nationâ€™s educational growth and global progress.', '2025-10-10 05:40:13', '1760074813_8bc520fb-6029-4ca6-b79a-6b71978e8925.jfif', 'stuck', 'Hold From higher Authorities.', NULL, NULL, NULL),
(177, 8, 'Principalâ€™s Biography for the university website', '2025-10-10 06:20:58', '1760077258_Principalâ€™s Biography for the university website10102025.docx', 'stuck', 'Hold From higher Authorities.', NULL, NULL, NULL),
(178, 1, 'Create new alumni page', '2025-10-13 04:53:15', NULL, 'done', NULL, '2025-10-12 21:53:28', NULL, NULL),
(179, 1, 'anti ragging pdf change', '2025-10-13 06:56:58', NULL, 'done', NULL, '2025-10-12 23:57:06', NULL, NULL),
(180, 8, '2 year ranker list  - student  corner', '2025-10-13 07:03:04', '1760338984_2ND YEAR_page-0001.jpg', 'pending', NULL, NULL, NULL, NULL),
(181, 24, 'Technosys(VICAIT E-Magazine) VOL-I Jan-June 2025 (1)', '2025-10-13 10:06:21', '1760349981_Technosys(VICAIT E-Magazine) VOL-I Jan-June 2025 (1).pdf', 'pending', NULL, NULL, NULL, NULL),
(182, 4, 'Upload E-Magazine-2024-25 on VIS site.', '2025-10-13 10:19:52', '1760350792_E-Magazine 2024-25.pdf', 'pending', NULL, NULL, NULL, NULL),
(183, 3, 'E Magizine Data', '2025-10-13 10:21:37', '1760350897_E Magazine 2.pdf', 'pending', NULL, NULL, NULL, NULL),
(184, 24, 'Principal Biography  Dr. Jaynesh H. Desai', '2025-10-13 10:26:29', '1760351189_Principal Biography (Dr. Jaynesh H. Desai).docx', 'stuck', 'Hold From higher Authorities.', NULL, NULL, NULL),
(185, 11, 'RES.SIR\r\nHERE I SUBMITTED PRINCIPAL BIOGRAPHRY ALONG WITH PHOTO GRAPH', '2025-10-13 10:28:51', '1760351331_Principal biography.docx', 'stuck', 'Hold From higher Authorities.', NULL, NULL, NULL),
(186, 4, 'Upload Science- Principal Biography', '2025-10-13 10:57:55', '1760353075_Science Principal\'s Biography.docx', 'stuck', 'Hold From higher Authorities.', NULL, NULL, NULL),
(187, 9, 'Principal Biography of Management Department', '2025-10-13 11:07:47', '1760353667_Principal biography_Management.docx', 'pending', NULL, NULL, NULL, NULL),
(189, 24, 'Principal Biography  Dr. Jaynesh H. Desai', '2025-10-14 05:01:55', NULL, 'stuck', 'Hold From higher Authorities.', NULL, NULL, 184),
(190, 24, 'Principal Biography  Dr. Jaynesh H. Desai', '2025-10-14 05:02:56', NULL, 'stuck', 'Hold From higher Authorities.', NULL, NULL, 184),
(191, 24, 'Principal Biography  Dr. Jaynesh H. Desai', '2025-10-14 05:03:33', '1760418213_Principal Biography (Dr. Jaynesh H. Desai).docx', 'stuck', 'Hold From higher Authorities.', NULL, NULL, 184),
(192, 10, 'UPLOAD THIS ACADEMIC CALENDAR FOR MSC NURSING COURSE', '2025-10-14 05:23:54', '1760419434_MSC N AC .pdf', 'pending', NULL, NULL, NULL, NULL),
(193, 10, 'UPLOAD THIS ACADEMIC CALENDAR FOR POST BASIC NURSING COURSE', '2025-10-14 05:24:55', '1760419495_PB BSC N AC.pdf', 'pending', NULL, NULL, NULL, NULL),
(194, 10, 'UPLOAD THIS ACADEMIC CALENDAR FOR BSC NURSING COURSE', '2025-10-14 05:25:41', '1760419541_BSC N AC.pdf', 'pending', NULL, NULL, NULL, NULL),
(195, 10, 'UPLOAD THIS E MAGAZINE ON OUR WEBSITE', '2025-10-14 05:41:07', '1760420467_VIN MAGAZINE (11)_compressed.pdf', 'pending', NULL, NULL, NULL, NULL),
(196, 8, 'Publication - ma  E-Magazine   \r\ntopic \r\n\r\nOBESITY\r\n& ITS HOMOEOPATHIC MANAGEMENT', '2025-10-14 09:25:01', '1760433901_VIDHYADEEP MAGAZINE-5.pdf', 'pending', NULL, NULL, NULL, NULL),
(197, 25, 'Add principal biography  and photo', '2025-10-15 05:25:25', '1760505925_principal biography- Vidhyadeep physiotherapy College.docx', 'stuck', 'Hold From higher Authorities.', NULL, NULL, NULL),
(198, 25, 'Add principal biography  and photo', '2025-10-15 05:25:36', '1760505936_principal biography- Vidhyadeep physiotherapy College.docx', 'stuck', 'Hold From higher Authorities.', NULL, NULL, NULL),
(199, 25, 'Add principal biography  and photo', '2025-10-15 05:26:03', '1760505963_principal biography- Vidhyadeep physiotherapy College.docx', 'stuck', 'Hold From higher Authorities.', NULL, NULL, NULL),
(200, 25, 'Change faculty photo of \r\nDr.Ruchita vasava', '2025-10-15 05:53:30', '1760507610_f7949f31-a6fd-4902-8390-6506128bea7b.jpeg', 'done', NULL, '2025-10-15 03:32:28', NULL, NULL),
(201, 25, 'Add faculty member photo of\r\nDr.Jemini Parmar\r\nAssistant professor\r\nBPT,MPT\r\nExperience:1+year', '2025-10-15 06:22:09', '1760509329_Dr.jemini Parmar.JPG', 'done', NULL, '2025-10-15 03:37:28', NULL, NULL),
(202, 8, 'student  conner â€“ result \r\n\r\n4 th  year vnsgu', '2025-10-15 09:40:54', '1760521254_4 th  year vnsgu.docx', 'done', NULL, '2025-10-15 03:55:40', NULL, NULL),
(203, 8, 'student  conner â€“ result \r\n\r\n\r\n\r\n2 year BHMS 2024-25 VNSGUS (august)', '2025-10-15 09:41:32', '1760521292_2 year BHMS 2024-25 VNSGUS (august).docx', 'done', NULL, '2025-10-15 03:52:06', NULL, NULL),
(204, 8, 'student  conner â€“ result \r\n\r\n\r\nFY 1 year  BHMS VDU result', '2025-10-15 09:41:54', '1760521314_FY 1 year  BHMS VDU result.docx', 'done', NULL, '2025-10-15 03:52:10', NULL, NULL),
(205, 14, 'Vidhyadeep Institute of Pharmacy - \r\nRequest to upload circular', '2025-11-05 05:03:41', '1762319021_IMG_20251105_100538384~2.jpg', 'done', NULL, '2025-11-05 01:31:35', NULL, NULL),
(206, 19, 'Add advertisement', '2025-11-05 05:19:53', '1762319993_IMG-20251105-WA0000.jpg', 'done', NULL, '2025-11-05 01:31:42', NULL, NULL),
(207, 26, 'Please create convocation page as described in the email.', '2025-11-05 05:42:43', NULL, 'done', NULL, '2025-11-04 22:44:09', NULL, NULL),
(208, 14, 'Vidhyadeep Institute of Pharmacy - Please upload circular- more clear file', '2025-11-05 08:05:20', '1762329920_Vacant seat advertisement.pdf.pdf', 'done', NULL, '2025-11-05 01:35:07', NULL, 205),
(209, 15, 'Remove faculty Mrs. Twinkal Solanki from Diploma Computer and IT', '2025-11-07 05:54:26', NULL, 'done', NULL, '2025-11-13 00:08:20', NULL, NULL),
(210, 7, 'request to update new faculties name on Vidhyadeep Law College Website.', '2025-11-15 09:05:32', NULL, 'done', NULL, '2025-11-15 03:51:50', NULL, NULL),
(211, 7, 'Request to Remove following faculties name from concern website:\r\n\r\nManagement:\r\n1. Govind Langariya\r\n2. Nisha Dangar\r\n3. Dr. Zankhana Atodariya\r\n\r\nArts:\r\n1. Dr. Minaxi chavda\r\n2. Nikhil Patel\r\n3. Divyesh (New Few faculty)\r\n\r\nBCA\r\n1. Hiren Jodhani\r\n\r\nB.ed:\r\n1. Dr. Amit Yadav\r\n\r\nPharmacy:\r\n1. Purvil Patel (Show this name as Law Librarian on Vidhyadeep Law College)', '2025-11-15 09:10:49', NULL, 'done', NULL, '2025-12-11 20:48:14', NULL, NULL),
(212, 15, 'add faculty in Diploma Mechanical Department\r\nName :- MR. HITARTH RAJESHKUMAR SURATI\r\nDegree:- ME - IC Engine and Automobile\r\nExperience :- 0.5 Year', '2025-11-18 04:38:14', '1763440694_Hitarth_Surati.jpg', 'done', NULL, '2025-11-24 02:12:12', NULL, NULL),
(213, 15, 'add faculty in Diploma Computer Department\r\nName :- MR. Darsh Chiragbhai Mehta\r\nDegree:- BE (Computer), M.Tech Pursuing \r\nExperience :- 04+ Years\r\n\r\nalso update in Diploma IT Department\r\n\r\nRemove Twinkal Solanki From Diploma IT Department', '2025-11-18 04:48:46', '1763441326_1758362234_DARSH.png', 'done', NULL, '2025-11-24 02:18:34', NULL, NULL),
(214, 15, '1.Remove the title \'Head of the Department\' from Sapna Patel and assign her the title of \'Lecturer\' in Diploma Computer and IT. \r\n\r\n2.Assign the title \'Head of the Department\' to Jaydeep Baria.\r\n\r\n3. Remove the title \'Sr. Lecturer\' from Sapna Patel and assign her the title of \'Lecturer\' in Diploma Computer and IT. \r\n\r\n4. Add miss. aeni narendrakumar parmar profile in IT also available in Computer\r\n\r\n5. Update faculty in Diploma IT Department\r\nName :- MR. Darsh Chiragbhai Mehta\r\nDegree:- BE (Computer), M.Tech Pursuing\r\nExperience :- 04+ Years', '2025-11-18 04:56:59', NULL, 'done', NULL, '2025-11-24 02:23:54', NULL, NULL),
(215, 15, 'Remove the title \'Sr. Lecturer\' from Meghna Patel and assign her the title of \'Lecturer\' in Diploma Computer and IT.', '2025-11-18 04:57:40', NULL, 'done', NULL, '2025-11-24 02:01:23', NULL, NULL),
(216, 15, 'Update below in Diploma in Mechanical Engineering\r\n\r\nAbout Diploma in Mechanical Engineering\r\nThe Diploma Mechanical Engineering Department of Vidhyadeep Institute of Engineering & Technology (VIEAT) was established in the year 2013 with 60 intake capacity.\r\n\r\nMechanical engineering is a broad field of engineering that focuses on the design, development, and production of mechanical systems and devices. It combines principles of physics, mathematics, and material science to create solutions for various industries, from manufacturing to robotics and energy systems. Mechanical engineers work on the development of machines, tools, engines, heating and cooling systems, and other mechanical structures. This discipline emphasizes problem-solving and innovation to improve efficiency, sustainability, and functionality in mechanical systems.', '2025-11-18 04:59:33', NULL, 'done', NULL, '2025-11-24 02:26:53', NULL, NULL),
(217, 10, 'Immunization Day was celebrated at Vidhyadeep University organized by Nursing Department on 10th November 2025 to promote awareness on the importance of vaccines. Mr. Ashok Sardhara, CHO PHC KIM, &  Ms. Vibhaben Parekh , FHW served as the chief guest and delivered an informative session. Nursing students  participated in Quiz Competition &  interactive discussions. The event highlighted the role of immunization in preventing diseases. Overall, the program successfully enhanced public health awareness among students.', '2025-11-18 05:11:11', '1763442671_WhatsApp Image 2025-11-18 at 10.40.38 AM.jpeg', 'stuck', 'Please Add this from the event list', NULL, NULL, NULL),
(218, 8, 'About VHMCRC \r\n\r\nchange image \r\nadd new image', '2025-11-21 06:29:29', '1763706569_VHMC and rc.jpg', 'pending', NULL, NULL, NULL, NULL),
(219, 27, 'Please remove this Professor\'s details from Website as she isn\'t part of Vidhyadeep family now', '2025-11-22 15:34:06', '1763825646_Screenshot_2025-11-22-20-46-51-80_40deb401b9ffe8e1df2f1cc5ba480b12.jpg', 'done', NULL, '2025-11-24 02:32:09', NULL, NULL),
(220, 27, 'She is a new faculty at Vidhyadeep Institute of Physiotherapy so please upload her name and details..\r\nDr.Nishita.V.Patel \r\nAssistant professor \r\nBPT,MPT', '2025-11-22 15:44:06', '1763826246_IMG-20251122-WA0010.jpg', 'done', NULL, '2025-11-24 02:39:21', NULL, NULL),
(221, 27, 'Please remove this faculty\'s details as well.. She isn\'t part of Vidhuni family now.', '2025-11-22 15:48:44', '1763826524_Screenshot_2025-11-22-21-17-12-11_40deb401b9ffe8e1df2f1cc5ba480b12.jpg', 'done', NULL, '2025-11-24 02:33:12', NULL, NULL),
(222, 27, 'New faculty ..\r\nDr.Gayatri.D.Vaswani\r\nAssistant professor \r\nBPT,MPT', '2025-11-22 15:56:05', '1763826965_IMG_20251122_211919.png', 'done', NULL, '2025-11-24 02:41:22', NULL, NULL),
(223, 3, 'For the vmrj website create a issue 3 page and also add the front page for all the pages.', '2025-11-24 04:56:09', NULL, 'done', NULL, '2025-11-23 21:58:01', NULL, NULL),
(224, 7, 'Moot Court Presentation Report: Vidhyadeep Law College\r\n\r\nEvent Overview: Vidhyadeep Law College\r\nrecently organized an intra-collegiate Moot Court Presentation as a part of curriculum activity aimed at enhancing students\' legal acumen and advocacy skills.\r\n\r\nTen students participated, presenting arguments on four diverse legal cases spanning family, domestic violence, criminal, and civil law.\r\n\r\nJudging Panel: \r\nThe presentations were evaluated by a distinguished panel comprising:\r\n\r\nAdvocate Krishna Soni\r\n\r\nHemal Shastri\r\n\r\n\r\nTeacher Coordinator: Reena Jain\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nCase Summaries:\r\n\r\n1.	Anurag v/s Prerna Case â€“ case regarding restitution of Conjugal Rights\r\n\r\n2.	Dr. Sashank Shergil Case- Case was relating to murder \r\n\r\n\r\nOutstanding Performers, the following students were recognized for their exceptional performance:\r\n\r\nIrfan Khatki\r\n\r\nKamil Belim\r\n\r\nJenny Donda\r\n\r\n\r\nConclusion: The Moot Court Presentation at\r\nVidhyadeep Law College provided an invaluable platform for students to engage in practical legal exercises, fostering critical thinking and advocacy skills. The judges commended the participants for their thorough preparation and articulate presentations, contributing to the event\'s overall success.', '2025-11-24 08:39:46', '1763973586_Second Moot Court-2.JPG', 'stuck', 'please add in event', NULL, NULL, NULL),
(225, 7, 'Second Moot Court', '2025-11-24 08:40:11', '1763973611_Second Moot Court-1.JPG', 'stuck', 'please add in event', NULL, NULL, NULL),
(226, 27, 'Alumna talk by Dr.Nidhi Modi (MPT ortho) on 15th November 2025\r\nTopic - Clinical diagnosis of anterior knee pain.\r\nPlease add this event in activities.', '2025-11-24 10:33:33', '1763980413_IMG-20251119-WA0002.jpg', 'done', NULL, '2025-12-11 20:52:04', NULL, NULL),
(227, 27, 'Clinical Readiness Workshop - Basic Life support,First aid, Biomedical waste management on 21st and 22nd November 2025.\r\nAdd this activity as well please.', '2025-11-24 10:40:50', '1763980850_IMG_20251124_160703.jpg', 'pending', NULL, NULL, NULL, NULL);
INSERT INTO `change_requests` (`id`, `user_id`, `description`, `created_at`, `file`, `status`, `remarks`, `done_at`, `certificate`, `edited_from`) VALUES
(228, 27, 'Please add speciality of each faculty . Speciality is given below.\r\nDr.Maitri - Cardiopulmonary Sciences\r\nDr.Nishita - Musculoskeletal Sciences\r\nDr. Ruchita - Musculoskeletal and sports sciences\r\nDr Jemini - Rehabilitation Sciences\r\nDr Esha - Musculoskeletal disorders and sports\r\nDr Gayatri - Physiotherapy in Cardiopulmonary disorders and Intensive Care unit.\r\nDr Parita - Musculoskeletal Sciences\r\nDr Jignasha - Neurological Sciences\r\nDr Prisha - Neurological Sciences\r\nDr Fenal - Neurological Sciences', '2025-11-25 10:14:33', NULL, 'stuck', 'please send remain faculty\'s speciality', NULL, NULL, NULL),
(229, 3, 'Hello,\r\nPlease update the website with the latest VMRJ Journal content. Volume 1, Issue 1 and Issue 2 are ready to be uploaded. Kindly add both issues to the journal section with the correct formatting, download links, and cover page images.\r\nIf you need any files or clarification, let me know.\r\nThank you for your support.\r\n\r\nWebsite Coordinator', '2025-11-26 06:21:28', NULL, 'done', NULL, '2025-12-11 20:51:48', NULL, NULL),
(230, 28, 'Subject: Change of Coordinator Name â€“ BPT Department\r\n\r\nHello,\r\nPlease update the coordinatorâ€™s name for the BPT Department on the website. The current name listed needs to be replaced with the new coordinatorâ€™s name.\r\nLet me know if you need any details or documents for this update.\r\nThank you.', '2025-11-26 06:28:24', NULL, 'stuck', 'please provide me name  of coordinator.', NULL, NULL, NULL),
(231, 28, 'Subject: Upload of Alumni Program Report\r\n\r\nHello,\r\nPlease upload the Alumni Programme Report to the website. Make sure it is placed in the appropriate alumni section with proper formatting and a clear title.\r\nIf you need the file in a different format or need any additional details, please let me know.\r\nThank you.', '2025-11-26 06:35:59', NULL, 'pending', NULL, NULL, NULL, NULL),
(232, 28, 'Subject: Upload Student Success Stories b.ed. department \r\n\r\nHello,\r\nPlease upload the Student Success Stories to the website. Place them in the designated section and ensure the layout, photos, and text appear clearly.\r\nIf you need any files or further details, let me know.\r\nThank you.', '2025-11-26 06:42:58', '1764139378_WhatsApp Image 2025-11-12 at 6.40.34 PM.jpeg', 'stuck', 'where to data upload ?alumni or b.ed page?', NULL, NULL, NULL),
(233, 24, 'Changing the name on the website in the Computer & IT Department.\r\nReplace â€˜Welcome to Vidhyadeep College of Computer and Information Technologyâ€™ with\r\nâ€˜Welcome to Vidhyadeep Institute of Computer & Information Technologyâ€™.', '2025-12-02 06:42:30', '1764657750_VICAIT.png', 'done', NULL, '2025-12-03 23:20:34', NULL, NULL),
(234, 27, 'Please Remove Dr.Esha Pandya and Dr.Prisha Bhagat from website as they aren\'t part of Vidhuni Family now.', '2025-12-03 03:06:29', NULL, 'done', NULL, '2025-12-03 01:46:33', NULL, NULL),
(235, 27, 'Please add speciality of each faculty . Speciality is given below.\r\nDr.Maitri - Cardiopulmonary Sciences\r\nDr.Nishita - Musculoskeletal Sciences\r\nDr. Ruchita - Musculoskeletal and sports sciences\r\nDr Jemini - Rehabilitation Sciences\r\nDr Esha - Musculoskeletal disorders and sports\r\nDr Gayatri - Physiotherapy in Cardiopulmonary disorders and Intensive Care unit.\r\nDr Parita - Musculoskeletal Sciences\r\nDr Jignasha - Neurological Sciences\r\nDr Prisha - Neurological Sciences\r\nDr Fenal - Neurological Sciences\r\nDr Pratik - Musculoskeletal Sciences\r\nDr Rakesh - Musculoskeletal Sciences', '2025-12-04 08:41:49', NULL, 'done', NULL, '2025-12-04 01:50:05', NULL, 228),
(236, 27, 'MOU between hospitals and Vidhyadeep Institute of Physiotherapy\r\n1. VCT hospital\r\n2. Sadhna Kutir Hospital\r\n3. Jivan Raksha Hospital\r\n4. Unity Hospital\r\n5. SIMS hospital \r\n6. BAPS hospital\r\n7. Anand Hospital\r\n8. Shree Prannath \r\n9. Prannath Hospital\r\n10. Universal Hospital\r\nVidhyadeep Institute of Physiotherapy has signed MOUs with 10 hospitals to provide BPT students with exceptional clinical exposure, hands-on practical training, and real-time learning in advanced healthcare environments. Through these strong hospital collaborations, our students gain valuable experience under expert physiotherapists and medical professionals, helping them develop essential clinical skills, confidence, and industry readiness. These partnerships ensure high-quality internships, practical sessions, and placement supportâ€”making Vidhyadeep Institute of Physiotherapy one of the most trusted and career-focused choices for students who wish to excel in the field of physiotherapy and healthcare.', '2025-12-04 08:58:15', NULL, 'pending', NULL, NULL, NULL, NULL),
(237, 27, 'In master\'s of physiotherapy, please change the year to 2025-2026', '2025-12-04 09:38:47', NULL, 'done', NULL, '2025-12-04 03:46:18', NULL, NULL),
(238, 27, 'Message from the Head of Department\r\n\r\nDear Students,\r\n\r\nWelcome to the Master of Physiotherapy (MPT) program at our Department of Physiotherapy. Our mission is to provide advanced education and hands-on clinical training to prepare students for a successful career in physiotherapy, rehabilitation sciences, and healthcare leadership.\r\n\r\nThe MPT curriculum emphasizes both specialized clinical skills and research-based knowledge, ensuring students gain expertise in areas such as musculoskeletal physiotherapy, neurorehabilitation, cardiopulmonary care, and sports rehabilitation. With highly experienced faculty, modern laboratories, and cutting-edge clinical facilities, students are exposed to real-world healthcare challenges through workshops, seminars, hospital rotations, and community outreach programs.\r\n\r\nWe focus on developing not only technical proficiency but also critical thinking, ethical practice, and compassionate patient care. Our program encourages students to engage in research projects, innovative treatments, and evidence-based practices, empowering them to become leaders in physiotherapy and rehabilitation.\r\n\r\nJoin us to enhance your professional skills, expand your clinical knowledge, and make a meaningful contribution to improving healthcare outcomes. At our department, we are committed to nurturing skilled, responsible, and forward-thinking physiotherapy professionals who are ready to impact the lives of patients and communities positively.\r\n\r\nDr. Sunil Bhavsar\r\nHead of Department\r\n\r\nPlease add this message in masters of physiotherapy part of website', '2025-12-04 09:45:12', NULL, 'done', NULL, '2025-12-04 03:45:45', NULL, NULL),
(239, 27, '*Message from Dr. Sunil Bhavsar - Dean, Department of Physiotherapy*\r\nWelcome to the Department of Physiotherapy, a vibrant centre of learning, innovation, and compassionate healthcare at our university. Our institute is committed to nurturing skilled, confident, and ethical physiotherapists who are prepared to serve the community with excellence.\r\nWe focus on holistic development, combining strong academic foundations with advanced clinical exposure. Our well-structured teaching programs, modern laboratories, research-driven environment, and experienced faculty ensure that every student receives the highest standard of education.\r\nA special emphasis is placed on our Child Development and Rehabilitation Program, designed to support children in achieving their maximum growth potential. Through early intervention, therapeutic activities, and family-centered care, we aim to enhance motor skills, cognition, communication, and overall wellbeing. Our team is dedicated to creating a nurturing and supportive environment where children can learn, grow, and thrive.\r\nAt our institute, we believe in education that transformsâ€”shaping professionals who not only treat but also inspire, empower, and uplift lives.\r\nI welcome you to be a part of this enriching journey toward knowledge, service, and human development.\r\nWarm regards,\r\n*Dr. Sunil Bhavsar - Dean,Department of Physiotherapy*', '2025-12-04 14:31:44', NULL, 'done', NULL, '2025-12-04 22:02:47', NULL, NULL),
(240, 27, 'Please link VIP website to our instagram page - vdu_physiotherapy as it is linked with engineering page.', '2025-12-04 14:57:38', NULL, 'done', NULL, '2025-12-04 21:18:01', NULL, NULL),
(241, 27, 'Please add this new faculty \r\n\r\nDr Kanika Sehgal\r\nAssistant professor \r\nBPT , MPT Neuroscience \r\nExperience - 1+', '2025-12-08 08:20:35', '1765182035_IMG-20251207-WA0050.jpg', 'done', NULL, '2025-12-15 00:12:02', NULL, NULL),
(242, 8, 'principal bhms new add  biography', '2025-12-10 05:04:55', '1765343095_Principal  r p bio 101225 .docx', 'pending', NULL, NULL, NULL, NULL),
(243, 27, 'Please add this image to the homepage in WORKSHOP AND SEMINAR part', '2025-12-12 04:51:47', '1765515107_WhatsApp Image 2025-12-12 at 10.19.17.jpeg', 'done', NULL, '2025-12-15 01:30:02', NULL, NULL),
(244, 27, 'please add this image to the homepage in the ATTACHED HOSPITAL part', '2025-12-12 04:58:42', '1765515522_WhatsApp Image 2025-12-12 at 10.27.07.jpeg', 'done', NULL, '2025-12-15 01:56:02', NULL, NULL),
(245, 27, 'PLEASE ADD ALUMNI SUCCESS STORY TO OUR BACHELOR OF PHYSIOTHERAPY HOMEPAGE\r\n \r\n1. Hi. I am Dr Ayush Pathak (BATCH 2016-2020) MPT Orthopaedics, Fellowship in Knee Rehab, PhD Scholar. \r\nI belong to the first batch of Vidhyadeep Institute of Physiotherapy from the year. I am currently practicing in Surat, Gujarat.\r\nI am very happy to share my experience at Vidhyadeep Institute of Physiotherapy because choosing this institute was one of the best decisions of my career. VIP did not only focus on academic excellence but also helped me grow in every practical and professional area of physiotherapy.\r\nOne of the most memorable parts of my journey was the strong sports culture. Both indoor and outdoor activities were encouraged and this helped us stay active, disciplined and connected with our classmates.\r\nThe conference culture at VIP was also remarkable. We attended several physiotherapy conferences, participated in presentations and gained exposure that shaped our confidence. VIP also organised its own conference during my time and the entire event was managed by the students. This experience developed real leadership, teamwork and management skills.\r\nThe faculty was always supportive and motivating. They guided us not only in academics but also in building our character and professional approach. I also had the chance to mentor juniors which enriched my own learning journey.\r\nCampus life was vibrant because every festival and function was celebrated with great enthusiasm. This created a warm and positive environment and made the institute feel like a family.\r\nVIP played a major role in shaping me into a confident, skilled and adaptable physiotherapist who can work effectively in different clinical setups in India and abroad. I am genuinely very happy with my journey at VIP and I truly recommend this institute to anyone who wishes to pursue physiotherapy.', '2025-12-12 05:23:50', '1765517030_WhatsApp Image 2025-12-12 at 10.30.30.jpeg', 'done', NULL, '2026-01-21 03:08:13', NULL, NULL),
(246, 27, 'ALUMNI SUCCESS STORY (BPT)\r\nHi. I am Steve Vaghela, BPT (Batch 2017-2022). Currently, Iâ€™m located in North Bay, Ontario, Canada, working as an Assistant PT and an Assistant professor in an OTA/PTA program at Canadore College. Pursuing my BPT from VIP was certainly a good decision. VIP didnâ€™t just focus on the academics, but helped me explore all the other areas of the field and helped me become a competent Physiotherapist to work in any clinical setups inside and outside of India. I would surely rate my experience 9/10 at VIP.', '2025-12-12 05:26:47', '1765517207_WhatsApp Image 2025-12-12 at 10.30.27.jpeg', 'done', NULL, '2026-01-21 00:18:41', NULL, NULL),
(247, 27, 'ALUMNI SUCCESS STORY (BPT)\r\nHi, I am Dr. Akshara Pandya, BPT (Batch 2018â€“2023).\r\nCurrently, I am working as a Pediatric Physiotherapist and Owner at Kshitij Mental Health & Physiotherapy Care, Surat.\r\nPursuing my BPT from VIP was an important step in my professional journey. The academic foundation and constant guidance from my teachers helped me develop discipline, clarity, and confidence as a physiotherapist. VIP provided me with the right platform to explore my interest in pediatric physiotherapy and build myself step by step.\r\n\r\nToday, as a practicing pediatric physiotherapist and clinic owner, I truly value the basics and mindset that were developed during my time at VIP. I would surely rate my overall experience at VIP as 9/10, and I wish the institute continued success in shaping future physiotherapists.', '2025-12-12 05:33:39', '1765517619_IMG_5755.PNG', 'done', NULL, '2026-01-21 00:18:28', NULL, NULL),
(248, 27, 'ALUMNI SUCCESS STORY (BPT)\r\nHi. I am Chaudhary Shivam, BPT (Batch 2020-2025). Currently, Iâ€™m located in Surat, Gujarat, India. Choosing VIP for my physiotherapy journey was one of my best decisions. VIP didnâ€™t just teach me academicsâ€”it shaped me into a confident, skilled, and adaptable physiotherapist ready to work in any clinical/hospital setup in India or abroad.\r\nFrom hands-on clinical exposure to supportive faculty and modern labs, the learning experience was truly transformative.My overall experience at VIP: 9/10.', '2025-12-12 05:37:39', '1765517859_WhatsApp Image 2025-12-12 at 10.29.54.jpeg', 'done', NULL, '2026-01-21 00:18:32', NULL, NULL),
(249, 27, 'PLEASE ADD THIS ALUMNI SUCCESS STORY IN THE MASTERS OF PHYSIOTHERAPY PART\r\nHi. I am Dr Nidhi Modi Champaneria, MPT (Batch 2022-24). I passed my BPT in 2011.I\'m working at Baps hospital as a consultant physiotherapist since 2012 ... Pursuing my MPT from VIDHYADEEP INSTITUTE OF PHYSIOTHERAPY after 10 years of BPT was like a dream come true. It helped me to fulfil my dream of doing practical seminars for physio students...currently, I\'m HOD of physiotherapy department of BAPS hospital and also organising practical seminars on clinical diagnosis topic where most of the students lack in skill...So...VIP was a great turning point in my career and life both....', '2025-12-12 05:41:56', '1765518116_WhatsApp Image 2025-12-05 at 11.19.43.jpeg', 'done', NULL, '2026-01-21 00:18:22', NULL, NULL),
(250, 9, 'Faculty Photo Update', '2025-12-12 08:42:48', '1765528968_Faculty Photos.docx', 'done', NULL, '2025-12-15 02:07:46', NULL, NULL),
(251, 9, 'One Faculty Resigned \r\n-Mr. Hafiza Khatun', '2025-12-12 08:46:07', NULL, 'done', NULL, '2025-12-15 01:59:19', NULL, NULL),
(252, 9, 'Syllabus Update Of BBA Sem- 1 and\r\nAdding Syllabus of BBA Sem-1 Digital Marketing  \r\n(I have Updated the same in the Google Drive)', '2025-12-12 08:55:23', NULL, 'done', NULL, '2025-12-16 00:34:59', NULL, NULL),
(253, 27, 'Please connect our vidhyadeep institute of physiotherapy facebook page with our website as when we\'re clicking on Facebook then we\'re entering into engineering facebook page.', '2025-12-12 16:39:12', NULL, 'stuck', 'please give me  a  facebook link', NULL, NULL, NULL),
(254, 27, 'Message from Students for Vidhyadeep Institute of Physiotherapy home page\r\n\r\nThe teaching methods are interactive & professors encourage innovative thinking, which make learning more engaging.Overall Vidhyadeep Institute of Physiotherapy offers a great academic environment.', '2025-12-13 15:57:12', '1765641432_IMG-20251213-WA0046.jpg', 'done', NULL, '2025-12-14 22:27:04', NULL, NULL),
(255, 27, 'Message from Head of Department, Dr.Sunil Bhavsar - please add it to bachelor\'s of Physiotherapy \r\n\r\nDear Students,\r\n\r\nWelcome to the Department of Physiotherapy (Bachelor of Physiotherapy â€“ BPT). We are proud to offer a dynamic academic environment focused on excellence in physiotherapy education, clinical training, and professional development.\r\n\r\nOur department is committed to preparing competent and compassionate physiotherapy professionals equipped with strong theoretical knowledge and evidence-based practical skills. The BPT program emphasizes hands-on learning, early clinical exposure, and skill-oriented training to meet the growing demands of the healthcare and rehabilitation sector.\r\n\r\nWith a team of experienced and qualified faculty, state-of-the-art physiotherapy laboratories, and collaborations with hospitals and healthcare centers, students gain extensive exposure through clinical postings, workshops, seminars, guest lectures, and research-oriented activities. This structured learning approach helps develop critical thinking, ethical practice, and patient care.\r\n\r\nWe encourage our students to actively participate in academic and clinical learning, develop lifelong learning habits, and contribute positively to the healthcare system. Our goal is to nurture skilled physiotherapists who can make a meaningful impact on society.\r\n\r\nWishing you a successful and fulfilling journey in the field of physiotherapy.\r\n\r\nDr. Sunil Bhavsar\r\nHead of Physiotherapy Department.', '2025-12-13 16:11:42', NULL, 'done', NULL, '2025-12-15 00:12:37', NULL, NULL),
(256, 27, 'MESSAGE FROM STUDENT\r\n\r\nThe professors and staff members are extremely kind, helpful, and supportive, treating all students equally without any bias. They make sincere efforts to ensure that every student understands the subject by delivering well-structured lectures with clear and practical examples. Our college is dedicated to providing quality education and building a strong foundation in the field of healthcare.', '2025-12-13 16:13:34', '1765642414_IMG-20251213-WA0045.jpg', 'done', NULL, '2025-12-14 22:26:45', NULL, NULL),
(257, 27, 'Vidhyadeep university, learning goes beyond the classrooms.\r\nA college that nurture talent, encourage innovation and build strong foundation for success .\r\nProud to be a part of an institute shaping Tommorow\'s leaders', '2025-12-13 16:19:04', '1765642744_IMG-20251213-WA0047.jpg', 'done', NULL, '2025-12-14 22:26:23', NULL, NULL),
(258, 27, 'please add this image in TRANSPORTATION part on the homepage of the website.', '2025-12-19 04:33:39', '1766118819_WhatsApp Image 2025-12-19 at 10.02.12.jpeg', 'done', NULL, '2025-12-19 21:23:32', NULL, NULL),
(259, 27, 'Please upload this to the SCHOLARSHIP PROGRAM part on home-page.', '2025-12-19 06:34:05', '1766126045_Screenshot (268).png', 'done', NULL, '2025-12-19 21:20:54', NULL, NULL),
(260, 8, 'add  BHMS 2025 - 2026\r\npathway \r\nhttps://vhmcrc.vidhyadeepuni.ac.in/students-list.php', '2025-12-23 08:59:38', '1766480378_1 YEAR BHMS ENROLLMENT LIST 2025-26  (20-12-2025).pdf', 'done', NULL, '2026-01-05 22:10:54', NULL, NULL),
(261, 8, 'workshop \r\nabove page name \r\nsub title \r\nIntegration of CBDC with NEP-2020', '2025-12-23 09:02:22', '1766480542_VIDHYADEEP HOMOEOPATHIC MEDICAL COLLEGE &RESEARCH CENTER_20251222_143841_0000_page-0001.jpg', 'pending', NULL, NULL, NULL, NULL),
(262, 8, 'award and achivement \r\n\r\nhttps://vhmcrc.vidhyadeepuni.ac.in/awards.php', '2025-12-23 09:10:45', '1766481045_A proud moment for Vidhyadeep University achivement.docx', 'pending', NULL, NULL, NULL, NULL),
(263, 8, 'award and achivement\r\n\r\nhttps://vhmcrc.vidhyadeepuni.ac.in/awards.php', '2025-12-31 09:25:42', '1767173142_Stsh pic.docx', 'pending', NULL, NULL, NULL, NULL),
(264, 8, '2\r\nworkshop\r\nabove page name\r\nsub title\r\nIntegration of CBDC with NEP-2020', '2025-12-31 09:31:40', '1767173500_ðŸ”¥ðŸ“š Repertory Rendezvous.docx', 'pending', NULL, NULL, NULL, NULL),
(265, 19, 'Addition of faculties as per below:\r\nName & Department:\r\n1) Bilkisbibi S. Shaikh- Ph\'ceutical Chemistry \r\n2) Nilkumar J. Prajapati- Ph\'Ceutics\r\n3) Preetkumar H. Modi- Ph\' Ceutics\r\n4) Dikshitkumar P. Dhameliya- Ph\' Ceutics', '2026-01-16 05:17:45', NULL, 'done', NULL, '2026-01-16 02:41:32', NULL, NULL),
(266, 19, 'Addition of faculties as per below:\r\nName & Department:\r\n1) Bilkisbibi S. Shaikh- Ph\'ceutical Chemistry \r\n2) Nilkumar J. Prajapati- Ph\'Ceutics\r\n3) Preetkumar H. Modi- Ph\' Ceutics\r\n4) Dikshitkumar P. Dhameliya- Ph\' Ceutics', '2026-01-16 05:17:46', NULL, 'done', NULL, '2026-01-16 02:41:35', NULL, NULL),
(267, 14, 'URGENT: As PCI inspection on 17/01/2026\r\nAddition of faculty name as per department as per below:\r\nThe Department & Faculty name:\r\n1) Pharmacology- 1)REMOVE- Pranjal Gujarathi & ADD- Dr. Achla Vyas\r\n2) Pharmaceutics- 1)REMOVE- Patel Mitali & ADD- Ms. Nikita Thakar\r\n3) Pharmaceutical Chemistry- ADD- 1) Vidhi K. Rana\r\n                                                          2) Sonali P. Gohil\r\n                                                          3) Rajesh Bhimani\r\n                                                          4) Hiren Thakkar', '2026-01-16 05:42:23', NULL, 'done', NULL, '2026-01-16 03:00:30', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(128) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token`, `expires_at`, `created_at`) VALUES
(3, 1, '03f0f500b401cb38b12b3aa9ad5c78cfa5f9f161a4c2ef9c0feddedd3e49878d', '2025-09-23 11:28:49', '2025-09-23 03:28:49'),
(6, 20, '3d9ff7f35611939b3b1df4303738c1e2f7e75119e9ea7ca42c81601e940374e4', '2025-11-17 06:37:50', '2025-11-16 22:37:50'),
(14, 27, '1c27bca0c0a123ba4b3440e81179ac15589b05714d5007b2a0b261840ff8504b', '2025-12-15 05:17:00', '2025-12-14 21:17:00'),
(15, 14, 'b66912fc4afe93f2695c92a559214947fe27db8ab9abde2322cee91481a27bbb', '2026-01-16 06:24:50', '2026-01-15 22:24:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `institute` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `principal_email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `role` enum('user','admin') DEFAULT 'user',
  `department` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `institute`, `email`, `principal_email`, `password`, `mobile`, `created_at`, `last_login`, `status`, `role`, `department`) VALUES
(1, 'Bharatlal Shrivastav', 'Website', 'website@vidhyadeepuni.ac.in', 'ar@vidhyadeepuni.ac.in', '$2y$10$Nduf1Qx9IC2ySsWJWF39FOx8xYr7Abb66JJcicwfyP3.h9DhmEjJK', '7041502002', '2025-06-14 05:40:31', '2026-01-29 22:44:05', 1, 'admin', 'vhmcrc'),
(2, 'Anjali Ezhava ', 'VICAIT', 'anjali.ezhava@vidhyadeepuni.ac.in', 'principal_bca@vidhyadeepuni.ac.in', '$2y$10$6TAwGzusN.gg4AZfi/wX8u1b2r/FrSrkF3rR1sRxLjHibduckQkjq', '8320579495', '2025-06-26 08:48:22', '2025-06-26 01:48:47', 1, 'user', 'vicit'),
(3, 'AMITKUMAR SIYARAM YADAV', 'Shri S. R. Patel B.Ed. College', 'amit.yadav@vidhyadeepuni.ac.in', 'principal_bed@vidhyadeepuni.ac.in', '$2y$10$tb0kMFdpH.c3UoLhUSngL.EkRtU7wxvz7weT9/5CUk6PPqgXP4LV2', '9723952922', '2025-06-26 09:02:11', '2025-12-11 23:55:31', 1, 'user', 'education'),
(4, 'Mr. Vivek goswami', 'Vidhyadeep institute of science ', 'vivek.goswami@vidhyadeepuni.ac.in', 'principal_bsc@vidhyadeepuni.ac.in', '$2y$10$PIRsif3uIwJWWweE1XY0O.Z6SyMSejMfgwMhZey0ZF9rejHuEYvFq', '8347622122', '2025-06-26 09:02:42', '2026-01-12 09:27:55', 1, 'user', 'science'),
(7, 'Hemal V Shastri', 'Vidhyadeep Law College ', 'hemal.shastri@vidhyadeepuni.ac.in', 'principal_law@vidhyadeepuni.ac.in', '$2y$10$i0LfeGSIf/JxSiPPG/bOXOdKG4pTeqkaiyA1.5BUM4QGEXwqo4zXO', '8866810876', '2025-06-26 09:11:31', '2026-01-22 23:36:21', 1, 'user', 'law'),
(8, 'dr. milan dayani ', 'vidhyadeep homoeopathic medical college and research', 'homoeopathy159@gmail.com', 'principal_bhms@vidhyadeepuni.ac.in', '$2y$10$xc92BbfraM3WyO/6EjSq7eJxB95.ZYVOQ9voUNzf2MxPlHBvyROYa', '9898298365', '2025-06-26 09:11:49', '2026-01-15 23:05:31', 1, 'user', 'vhmcrc'),
(9, 'Patel Hetasvi', 'Vidhyadeep Institute of Business Administration', 'hetasvi.patel@vidhyadeepuni.ac.in', 'dr.sachin.godhani@vidhyadeepuni.ac.in', '$2y$10$Ax0kJzqdeCgwa.w.wlWuneYueg0VcKqJYoD4MXKj4p5WifUXZPOba', '7436070573', '2025-06-26 10:13:03', '2026-01-16 00:06:23', 1, 'user', 'Bussiness'),
(10, 'Manish Dafda', 'Vidhyadeep Institute of Nursing ', 'manish.dafda@vidhyadeepuni.ac.in', 'principal_nursing@vidhyadeepuni.ac.in', '$2y$10$USdjSOwkozsQeXlXG0O70OkdIKD.wmTpJPr2tErtCrmwqWAqFZdxm', '7698958292', '2025-06-26 15:20:20', '2025-12-02 02:57:59', 1, 'user', 'nursing'),
(11, 'Dr. Mayur Patel', 'Vidhyadeep Institute of Commerce ', 'dr.mayur@vidhyadeepuni.ac.in', 'principal_commerce@vidhyadeepuni.ac.in', '$2y$10$fnrir0jwg6w1oKdQ2y2trOYQeu.kvuDStrEiuGnVU/PIS0IaHzITq', '8153856233', '2025-06-27 04:42:50', '2026-01-20 21:42:19', 1, 'user', 'commerce'),
(12, 'Dr.Naznin Noorbasar Ansari', 'Vidhyadeep institute of physiotherapy', 'naznin.ansari@vidhyadeepuni.ac.in', 'Principal_bpt@vidhyadeepuni.ac.in', '$2y$10$q7NzFkZAEyu8N9cOOD.l6eFQpFmGF83e5.LQmInk9zm9HqO96EtIm', '7046686902', '2025-06-28 05:37:38', '2025-07-19 01:37:49', 1, 'user', 'vip'),
(14, 'Tejal Nirav Gheewala ', 'Vidhyadeep Institute of Pharmacy ', 'tejal.gheewala@vidhyadeepuni.ac.in', 'principal_pharmacy@vidhyadeepuni.ac.in', '$2y$10$7JV0lBfKjIjY9nVlMEMKHeFeQQ9mm084.ktlVZvJwQZyio1TeT2Oe', '9033407880', '2025-07-01 07:53:26', '2026-01-16 03:10:57', 1, 'user', 'VIPH'),
(15, 'Jaydeep Kantibhai Baria', 'VIEAT Diploma', 'jaydeep.baria@vidhyadeepuni.ac.in', 'principal_de@vidhyadeepuni.ac.in', '$2y$10$glByp773TBXKkob45Je.g./Fei.FduNsHJF8fXr2G.w9SKVQvDo62', '9998307969', '2025-07-04 06:24:22', '2026-01-06 21:25:32', 1, 'user', 'Diploma'),
(16, 'hiren ', 'vidhyadeep ', 'hiren.jodhani@vidhyadeepuni.ac.in', 'principal_bca@vidhyadeepuni.ac.in', '$2y$10$ntCJjUXCuKccUO3VV28T7ukh.WBTFnLlzxm/Q5PDUEBRMdxR9f3O.', '6359334806', '2025-07-09 05:49:18', '2025-07-08 22:49:51', 1, 'user', 'vicit'),
(17, 'Hiren Jodhani', 'VICAIT', 'hirenjodhanidd99799@gmail.com', 'principal_bca@vidhyadeepuni.ac.in', '$2y$10$QzR4ClMVTt3v2CSoejiXjO2.T2RibDFCDpK2bQoMgvQ62uX7CwkNq', '6359334806', '2025-07-11 06:17:38', '2025-09-21 17:39:51', 1, 'user', 'vicit'),
(18, 'Nisha R. Dangar', 'Provost Office', 'osd_provost@vidhyadeepuni.ac.in', 'osd_provost@vidhyadeepuni.ac.in', '$2y$10$t7v6ERdWf7wXFYU8Pch.d.hDJa2BYNhXBocRFVh6FZFRKjHY5/1WO', '9054213342', '2025-07-15 06:13:36', '2025-07-30 21:06:37', 1, 'admin', 'main'),
(19, 'Neetu Dharu ', 'Vidhyadeep college of pharmacy ', 'neetu.dharu@vidhyadeepuni.ac.in', 'neetu.dharu@vidhyadeepuni.ac.in', '$2y$10$X1dzx5hCVOgaBmBSCEv7TOK246SI34.fJpTTlMEB063ep/E.O1fFG', '9924551856', '2025-07-15 10:00:18', '2026-01-27 23:37:28', 1, 'user', 'vip'),
(20, 'kruti Chaudhari', 'Vidhyadeep Institute of Engineering and Technology', 'kruti.chaudhari@vidhyadeepuni.ac.in', 'principal_be@vidhyadeepuni.ac.in', '$2y$10$Nduf1Qx9IC2ySsWJWF39FOx8xYr7Abb66JJcicwfyP3.h9DhmEjJK', '7069854566', '2025-07-18 10:58:56', '2025-07-18 04:27:40', 1, 'user', 'posts'),
(21, 'hiren', 'vidhyadeep institute of computer and information technology ', 'hirenacdiry@gmail.com', 'principal_bca@vidhyadeepuni.ac.in', '$2y$10$PCjERGssBro3JQl16f3uS.lOisnL2R1bILrFH2Q50TlYee8s9TQ3K', '6359334806', '2025-08-09 11:22:33', '2025-08-11 00:32:14', 1, 'user', 'vicit'),
(22, 'DIVYESH PATEL', 'VIDHYADEEP UNIVERSITY', 'hod_diploma.civil@vidhyadeepuni.ac.in', 'executive_registrar@vidhyadeepuni.ac.in', '$2y$10$NP1v56qXTNdcynoWdPF.8uYNWGVl7ClU6DWD08UHH7p7y5wNyPwW.', '8469706963', '2025-09-19 03:48:15', '2026-01-27 02:59:28', 1, 'user', 'main'),
(23, 'Trivedi Nikhil kumar Jayantilal', 'Vidhyadeep Institute of Liberal Arts', 'nikhil.trivedi@vidhyadeepuni.ac.in', 'principal_arts@vidhyadeepuni.ac.in', '$2y$10$KSrEr37Nu5q8QbWnVK.gEOk6e/3e7szdtrEFKr1TLtjxvaTkeHTWi', '9023234667', '2025-09-25 08:14:03', '2025-11-24 21:24:44', 1, 'user', 'arts'),
(24, 'Hiren Jodhani', 'VICAIT', 'hirenjodhani99799@gmail.com', 'principal_bca@vidhyadeepuni.ac.in', '$2y$10$N/3ufnokOht20tIZgfbffOvxnPEls/V802OQulNgNbUsPjf79tQfa', '6359334806', '2025-09-27 08:41:23', '2026-01-18 22:15:30', 1, 'user', 'vicit'),
(25, 'Dr.Ruchita B vasava', 'Vidhyadeep institute of Physiotherapy ', 'ruchita.vasava@vidhyadeepuni.ac.in', 'sunil.bhavsar@vidhyadeepuni.ac.in', '$2y$10$V3yf/QXwnZGTA2Wi/AI66uela5M06plOZuhJ6Hs8Tk1yyT0mD/4t6', '9265077587', '2025-10-13 10:12:38', '2025-10-15 21:09:25', 1, 'user', NULL),
(26, 'AMITKUMAR HASMUKHBHAI PATEL ', 'EXAM DEPARTMENT ', 'amit.patel@vidhyadeepuni.ac.in', 'coe@vidhyadeepuni.ac.in', '$2y$10$Q3NpC4iCqfyHSBG1T563ou9jlWUji35phPb0n22H.Q6B2cdC3VTtq', '9925636280', '2025-11-05 05:41:01', '2025-11-04 22:54:31', 1, 'user', NULL),
(27, 'Gayatri Vaswani', 'Vidhyadeep Institute of Physiotherapy', 'gayatri.vaswani@vidhyadeepuni.ac.in', 'gayatri.vaswani@vidhyadeepuni.ac.in', '$2y$10$jHgj9bxP8uOl/b1aPp06IeXelV/6Ec592Xd.axMSpQo.8w4rz4rsm', '7567773740', '2025-11-22 09:27:22', '2026-01-06 19:30:01', 1, 'user', 'vip'),
(28, 'Dr. Sangeeta Parshotambhai Parmar ', 'Shri S. R. Patel B.Ed. College, Anita, Kim.', 'sangeeta.parmar@vidhyadeepuni.ac.in', 'principal_bed@vidhyadeepuni.ac.in', '$2y$10$opfmoXUFdp4r8c9OM4sE/O3gGundOc/nTfHw/v5EnrS1/LOWoSVzO', '8238883321', '2025-11-24 05:04:26', '2025-11-25 23:23:04', 1, 'user', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `change_requests`
--
ALTER TABLE `change_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `token` (`token`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `change_requests`
--
ALTER TABLE `change_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=270;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `change_requests`
--
ALTER TABLE `change_requests`
  ADD CONSTRAINT `change_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
