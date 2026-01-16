-- phpMyAdmin SQL Dump
-- version 2.11.6
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Oct 30, 2021 at 11:24 AM
-- Server version: 5.0.51
-- PHP Version: 5.2.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `taradb`
--

-- --------------------------------------------------------

--
-- Table structure for table `accesstbl`
--

CREATE TABLE `accesstbl` (
  `id` int(11) NOT NULL auto_increment,
  `book_id` text NOT NULL,
  `date_req` text NOT NULL,
  `date_app` text NOT NULL,
  `expiration` int(11) NOT NULL,
  `status` text NOT NULL,
  `username` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `accesstbl`
--

INSERT INTO `accesstbl` (`id`, `book_id`, `date_req`, `date_app`, `expiration`, `status`, `username`) VALUES
(1, '4', '2021-10-10', '2021-10-15', 17, 'approved', 'rebanclifffajardo@gmail.com'),
(2, '1', '2021-10-25', '2021-10-25', 20, 'pending', 'rebanclifffajardo@gmail.com'),
(5, '3', '2021-10-26', '', 30, 'pending', 'samsepiol');

-- --------------------------------------------------------

--
-- Table structure for table `adminnotiftbl`
--

CREATE TABLE `adminnotiftbl` (
  `id` int(11) NOT NULL auto_increment,
  `request_id` text NOT NULL,
  `type` text NOT NULL,
  `title` text NOT NULL,
  `content` text NOT NULL,
  `date_` text NOT NULL,
  `time_` text NOT NULL,
  `datetime_` text NOT NULL,
  `username` text NOT NULL,
  `status` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `adminnotiftbl`
--

INSERT INTO `adminnotiftbl` (`id`, `request_id`, `type`, `title`, `content`, `date_`, `time_`, `datetime_`, `username`, `status`) VALUES
(1, '1', 'archive', 'Archive Request', 'Sam D. Sepiol uploaded a document for archive.', '2021-10-26', '08:00:00', '2021-10-24 08:00:00', 'rebanclifffajardo@gmail.com', 'pending'),
(2, '2', 'access', 'Access Request', 'Sam D. Sepiol requested a document for access.', '2021-10-26', '20:00:00', '2021-10-26 20:00:00', 'rebanclifffajardo@gmail.com', 'pending'),
(3, '0', 'access', 'New Access Request', 'Sam Sepiol requested a document for access.', '2021-10-26', '12:52:53', '2021-10-26  12:52:53', 'samsepiol', 'pending'),
(4, '0', 'archive', 'New Archive Request', 'Sam Sepiol uploaded a document for archive.', '2021-10-26', '12:57:45', '2021-10-26  12:57:45', 'samsepiol', 'pending'),
(5, '0', 'archive', 'New Archive Request', 'Sam Sepiol uploaded a document for archive.', '2021-10-20', '13:08:30', '2021-10-20  13:08:30', 'samsepiol', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `admintbl`
--

CREATE TABLE `admintbl` (
  `id` int(11) NOT NULL auto_increment,
  `name` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `picture` text NOT NULL,
  `type` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `admintbl`
--

INSERT INTO `admintbl` (`id`, `name`, `email`, `password`, `picture`, `type`) VALUES
(1, 'Administrator 1', 'admin', 'admin', '', 'superadmin'),
(2, 'Administrator 2', 'admin1', 'admin1', '', 'admin'),
(4, 'admin2', 'admin2', 'admin2', '', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `booktbl`
--

CREATE TABLE `booktbl` (
  `id` int(11) NOT NULL auto_increment,
  `title` text NOT NULL,
  `author` text NOT NULL,
  `publishdate` text NOT NULL,
  `abstracttext` text NOT NULL,
  `username` text NOT NULL,
  `usercode` text NOT NULL,
  `turnitin` text NOT NULL,
  `fulldocument` text NOT NULL,
  `date_` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `booktbl`
--

INSERT INTO `booktbl` (`id`, `title`, `author`, `publishdate`, `abstracttext`, `username`, `usercode`, `turnitin`, `fulldocument`, `date_`) VALUES
(1, 'Book 1', 'Raye Ban, Sam Sepiol, Cliff Rocks', '2021-07-01', 'This course covers the principles and theories of Technopreneurship.  This    course prepares the students to be budding technopreneurs through a journey of gradual process of self-mastery, environment mastery, enterprise mastery and the development of business plan (SEED course model). At the end of the course, the students are expected to develop a feasible IT business plan using lean startup model and present it. Furthermore, it is hoped that they pursue their business plans as start-ups and eventually transform them into stable Multimedia enterprises. ', 'rayedban@gmail.com', 'rebanclifffajardo@gmail.com-84d9ee44e457ddef7f2c4f25dc8fa865', 'uploads/rayedban@gmail.com/96da2f590cd7246bbde0051047b0d6f7.html', 'uploads/rayedban@gmail.com/76dc611d6ebaafc66cc0879c71b5db5c.pdf', '2021-10-23'),
(3, 'Book 2', 'Raye Ban, Sam Sepiol, Cliff Rocks', '2021-07-12', 'There has been a growing need of handyman services in most countries around the world which is attributed to several contributing factors which include, local demand, market influence, having second homes, commercial property maintenance and peoples lives becoming busier and more hectic with more people now looking for help with odd-jobs around their home, like changing light fittings, or putting up shelves. The existing handyman services solutions striving to solve this problem are defragmented offering contacts scattered in the web and there is no structured method of determining the Location and quality of service provided by these handymen. The proposed model is a mobile application for locating handyman services within a locality to help in streamlining this process and provide a structured approach for determining location and quality of service to be provided by the handymen. The application was developed in android operating system because of its popularity among many mobile users.', 'rebanclifffajardo@gmail.com', 'rebanclifffajardo@gmail.com-84d9ee44e457ddef7f2c4f25dc8fa865', 'uploads/rebanclifffajardo@gmail.com/96da2f590cd7246bbde0051047b0d6f7.html', 'uploads/rebanclifffajardo@gmail.com/76dc611d6ebaafc66cc0879c71b5db5c.pdf', '2021-10-22'),
(4, 'Media and Information Literacy', 'Reban Cliff A. Fajardo', '2020-01-01', 'In the long run and on your own, you will be able to discover more and to have a deeper understanding of yourself during your middle and late adolescence stage in relation to your knowledge of who Jesus is. In this quarter, we aim that you, in the long run as you apply all the essential skills given in this subject, you will be able to live harmoniously in the community applying the ethical and moral behavior towards individual as Gods unique creation.In this quarter, we aim that you, in the long run as you apply all the essential skills given in this subject, you will be able to live harmoniously in the community applying the ethical and moral behavior towards individual as Gods unique creation. The said activity will provide an avenue to weigh your prior knowledge with the topic at hand and at the same time it will always provide the guidance of the subject. Answer the following questions based on the space provided in the table below.\r\n    ', 'samsepiol', 'samsepiol-bf8229696f7a3bb4700cfddef19fa23f', 'uploads/samsepiol/eb160de1de89d9058fcb0b968dbbbd68.html', 'uploads/samsepiol/a5e00132373a7031000fd987a3c9f87b.pdf', '2021-10-21');

-- --------------------------------------------------------

--
-- Table structure for table `countnotiftbl`
--

CREATE TABLE `countnotiftbl` (
  `id` int(11) NOT NULL auto_increment,
  `username` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=18 ;

--
-- Dumping data for table `countnotiftbl`
--

INSERT INTO `countnotiftbl` (`id`, `username`) VALUES
(3, 'rebanclifffajardo@gmail.com'),
(6, 'rebanclifffajardo@gmail.com'),
(9, 'admin'),
(10, 'admin1'),
(11, 'admin2'),
(12, 'admin'),
(13, 'admin1'),
(14, 'admin2'),
(15, 'admin'),
(16, 'admin1'),
(17, 'admin2');

-- --------------------------------------------------------

--
-- Table structure for table `expirationtbl`
--

CREATE TABLE `expirationtbl` (
  `id` int(11) NOT NULL auto_increment,
  `days` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `expirationtbl`
--

INSERT INTO `expirationtbl` (`id`, `days`) VALUES
(1, 30);

-- --------------------------------------------------------

--
-- Table structure for table `notiftbl`
--

CREATE TABLE `notiftbl` (
  `id` int(11) NOT NULL auto_increment,
  `request_id` int(11) NOT NULL,
  `type` text NOT NULL,
  `title` text NOT NULL,
  `content` text NOT NULL,
  `date_` text NOT NULL,
  `time_` text NOT NULL,
  `datetime_` text NOT NULL,
  `username` text NOT NULL,
  `status` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=19 ;

--
-- Dumping data for table `notiftbl`
--

INSERT INTO `notiftbl` (`id`, `request_id`, `type`, `title`, `content`, `date_`, `time_`, `datetime_`, `username`, `status`) VALUES
(1, 1, 'access', 'Access Request Approved', 'Your access request has been approved.', '2021-10-24', '08:00:00', '2021-10-24 08:00:00', 'rebanclifffajardo@gmail.com', 'approved'),
(2, 2, 'archive', 'Archive Request Pending', 'Your archive request is subject for approval.', '2021-10-24', '20:00:00', '2021-10-24 20:00:00', 'rebanclifffajardo@gmail.com', 'pending'),
(3, 1, 'access', 'Access Request Approved', 'Your access request has been approved.', '2021-10-24', '22:05:57', '2021-10-24  22:05:57', 'rebanclifffajardo@gmail.com', 'approved'),
(4, 1, 'access', 'Access Request Approved', 'Your access request has been approved.', '2021-10-24', '22:06:34', '2021-10-24  22:06:34', 'rebanclifffajardo@gmail.com', 'approved'),
(7, 3, 'archive', 'Archive Request Approved', 'Your archive request has been approved.', '2021-10-24', '22:13:19', '2021-10-24  22:13:19', 'samsepiol', 'approved'),
(8, 1, 'access', 'Access Request Denied', 'Your access request has been denied.', '2021-10-24', '22:14:30', '2021-10-24  22:14:30', 'rebanclifffajardo@gmail.com', 'denied'),
(9, 3, 'archive', 'Archive Request Denied', 'Your archive request has been denied.', '2021-10-24', '22:14:56', '2021-10-24  22:14:56', 'samsepiol', 'denied'),
(10, 3, 'archive', 'Archive Request Approved', 'Your archive request has been approved.', '2021-10-24', '22:15:05', '2021-10-24  22:15:05', 'samsepiol', 'approved'),
(11, 1, 'access', 'Access Request Approved', 'Your access request has been approved.', '2021-10-24', '22:15:10', '2021-10-24  22:15:10', 'rebanclifffajardo@gmail.com', 'approved'),
(12, 1, 'access', 'Access Request Approved', 'Your access request has been approved.', '2021-10-24', '22:21:13', '2021-10-24  22:21:13', 'rebanclifffajardo@gmail.com', 'approved'),
(13, 3, 'archive', 'Archive Request Approved', 'Your archive request has been approved.', '2021-10-24', '22:21:28', '2021-10-24  22:21:28', 'samsepiol', 'approved'),
(14, 3, 'archive', 'Archive Request Approved', 'Your archive request has been approved.', '2021-10-25', '09:27:05', '2021-10-25  09:27:05', 'samsepiol', 'approved'),
(15, 3, 'archive', 'Archive Request Approved', 'Your archive request has been approved.', '2021-10-25', '09:27:42', '2021-10-25  09:27:42', 'samsepiol', 'approved'),
(16, 1, 'access', 'Access Request Approved', 'Your access request has been approved.', '2021-10-25', '09:31:20', '2021-10-25  09:31:20', 'rebanclifffajardo@gmail.com', 'approved'),
(17, 3, 'archive', 'Archive Request Denied', 'Your archive request has been denied.', '2021-10-25', '09:42:42', '2021-10-25  09:42:42', 'samsepiol', 'denied'),
(18, 3, 'archive', 'Archive Request Approved', 'Your archive request has been approved.', '2021-10-25', '09:42:45', '2021-10-25  09:42:45', 'samsepiol', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `progtbl`
--

CREATE TABLE `progtbl` (
  `id` int(11) NOT NULL auto_increment,
  `label` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `progtbl`
--

INSERT INTO `progtbl` (`id`, `label`) VALUES
(1, 'Program 1'),
(2, 'Program 2');

-- --------------------------------------------------------

--
-- Table structure for table `regtbl`
--

CREATE TABLE `regtbl` (
  `id` int(11) NOT NULL auto_increment,
  `label` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `regtbl`
--

INSERT INTO `regtbl` (`id`, `label`) VALUES
(1, 'Type 1'),
(2, 'Type 2');

-- --------------------------------------------------------

--
-- Table structure for table `remarkstbl`
--

CREATE TABLE `remarkstbl` (
  `id` int(11) NOT NULL auto_increment,
  `request_id` text NOT NULL,
  `remarks` text NOT NULL,
  `date_` text NOT NULL,
  `status` text NOT NULL,
  `type` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=24 ;

--
-- Dumping data for table `remarkstbl`
--

INSERT INTO `remarkstbl` (`id`, `request_id`, `remarks`, `date_`, `status`, `type`) VALUES
(1, '1', 'invalid', '2021-10-23', 'denied', 'access'),
(2, '1', 'lack requirements', '2021-10-23', 'denied', 'access'),
(3, '3', 'document for evaluation', '2021-10-24', 'pending', 'archive'),
(4, '2', 'validating the document.', '2021-10-24', 'pending', 'archive'),
(5, '3', 'Document approved.', '2021-10-24', 'approved', 'archive'),
(6, '1', 'Document approved.', '2021-10-24', 'approved', 'access'),
(7, '1', 'Document approved.', '2021-10-24', 'approved', 'access'),
(8, '1', 'Document approved.', '2021-10-24', 'approved', 'access'),
(9, '1', 'Document approved.', '2021-10-24', 'approved', 'access'),
(10, '3', 'Document approved.', '2021-10-24', 'approved', 'archive'),
(11, '3', 'Document approved.', '2021-10-24', 'approved', 'archive'),
(12, '3', 'Document approved.', '2021-10-24', 'approved', 'archive'),
(13, '1', 'not allowed', '2021-10-24', 'denied', 'access'),
(14, '3', 'rejected', '2021-10-24', 'denied', 'archive'),
(15, '3', 'Document approved.', '2021-10-24', 'approved', 'archive'),
(16, '1', 'Document approved.', '2021-10-24', 'approved', 'access'),
(17, '1', 'Document approved.', '2021-10-24', 'approved', 'access'),
(18, '3', 'Document approved.', '2021-10-24', 'approved', 'archive'),
(19, '3', 'Document approved.', '2021-10-25', 'approved', 'archive'),
(20, '3', 'Document approved.', '2021-10-25', 'approved', 'archive'),
(21, '1', 'Document approved.', '2021-10-25', 'approved', 'access'),
(22, '3', 'denied', '2021-10-25', 'denied', 'archive'),
(23, '3', 'Document approved.', '2021-10-25', 'approved', 'archive');

-- --------------------------------------------------------

--
-- Table structure for table `uploadtbl`
--

CREATE TABLE `uploadtbl` (
  `id` int(11) NOT NULL auto_increment,
  `title` text NOT NULL,
  `author` text NOT NULL,
  `publishdate` text NOT NULL,
  `abstracttext` text NOT NULL,
  `username` text NOT NULL,
  `usercode` text NOT NULL,
  `turnitin` text NOT NULL,
  `fulldocument` text NOT NULL,
  `status` text NOT NULL,
  `progress` int(11) NOT NULL,
  `date_` text NOT NULL,
  `date_app` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `uploadtbl`
--

INSERT INTO `uploadtbl` (`id`, `title`, `author`, `publishdate`, `abstracttext`, `username`, `usercode`, `turnitin`, `fulldocument`, `status`, `progress`, `date_`, `date_app`) VALUES
(2, 'Book 2', 'Raye Ban, Sam Sepiol, Cliff Rocks', 'May 26, 2021', 'This is an abstract.', 'rebanclifffajardo@gmail.com', 'rebanclifffajardo@gmail.com-84d9ee44e457ddef7f2c4f25dc8fa865', 'uploads/rebanclifffajardo@gmail.com/96da2f590cd7246bbde0051047b0d6f7.html', 'uploads/rebanclifffajardo@gmail.com/76dc611d6ebaafc66cc0879c71b5db5c.pdf', 'pending', 89, '2021-10-12', '2021-10-23'),
(3, 'Media and Information Literacy', 'Reban Cliff A. Fajardo', '2020-01-01', 'In the long run and on your own, you will be able to discover more and to have a deeper understanding of yourself during your middle and late adolescence stage in relation to your knowledge of who Jesus is.     ', 'samsepiol', 'samsepiol-bf8229696f7a3bb4700cfddef19fa23f', 'uploads/samsepiol/eb160de1de89d9058fcb0b968dbbbd68.html', 'uploads/samsepiol/a5e00132373a7031000fd987a3c9f87b.pdf', 'approved', 20, '2021-10-23', '2021-10-24'),
(4, 'CCE 102L UNIT LEARNING OUTCOME (ULO)', 'John Jefferson L. Dela Cruz', 'August 1, 2021', 'This ULO discusses the program structure and the basic elements of Java\nprogramming and apply them appropriately in a program. It also uses Control structures to efficiently implement branch and looping algorithms in programs. This will explore user-defined methods and ways of manipulating\nrecords and correctly applying all concepts in a self-developed\napplication', 'samsepiol', 'samsepiol-47d1e990583c9c67424d369f3414728e', 'uploads/samsepiol/3636638817772e42b59d74cff571fbb3.html', 'uploads/samsepiol/cfecdb276f634854f3ef915e2e980c31.pdf', 'pending', 20, '2021-10-26', ''),
(5, '1', '1', '1', 'sample abstract.', 'samsepiol', 'samsepiol-0336dcbab05b9d5ad24f4333c7658a0e', 'uploads/samsepiol/b3e3e393c77e35a4a3f3cbd1e429b5dc.html', 'uploads/samsepiol/3644a684f98ea8fe223c713b77189a77.pdf', 'pending', 20, '2021-10-26', '');

-- --------------------------------------------------------

--
-- Table structure for table `usertbl`
--

CREATE TABLE `usertbl` (
  `id` int(11) NOT NULL auto_increment,
  `name` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `type` text NOT NULL,
  `program` text NOT NULL,
  `picture` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `usertbl`
--

INSERT INTO `usertbl` (`id`, `name`, `email`, `password`, `type`, `program`, `picture`) VALUES
(1, 'Raye D. Ban', 'rebanclifffajardo@gmail.com', 'rebancliff', 'Type 2', 'Program 2', 'uploads/rebanclifffajardo@gmail.com/084b6fbb10729ed4da8c3d3f5a3ae7c9.jpg'),
(6, 'Sam Sepiol', 'samsepiol', 'samsepiol', 'Type 2', 'Program 2', '');

-- --------------------------------------------------------

--
-- Table structure for table `verifytbl`
--

CREATE TABLE `verifytbl` (
  `id` int(11) NOT NULL auto_increment,
  `name` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `type` text NOT NULL,
  `program` text NOT NULL,
  `code` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `verifytbl`
--

INSERT INTO `verifytbl` (`id`, `name`, `email`, `password`, `type`, `program`, `code`) VALUES
(2, 'rc.fajardo@smctagum.edu.ph', 'rc.fajardo@smctagum.edu.ph', 'rc.fajardo@smctagum.edu.ph', 'Type 2', 'Program 2', '12345');
