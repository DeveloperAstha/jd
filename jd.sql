-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 16, 2019 at 08:49 AM
-- Server version: 10.1.37-MariaDB
-- PHP Version: 7.3.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jd`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `cid` int(11) NOT NULL,
  `cicon` varchar(50) NOT NULL,
  `cimg` varchar(50) NOT NULL,
  `cname` varchar(25) NOT NULL,
  `ctags` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`cid`, `cicon`, `cimg`, `cname`, `ctags`) VALUES
(5, 'fas fa-car', 'auto1.jpg', 'automobile', 'cars,second-car,vehicals,car-showrooms'),
(6, 'fas fa-city', 'banquet.jpg', 'banquet', 'hotels,restaurants,gardens'),
(7, 'fas fa-pizza-slice', 'caterers.jpg', 'caterers', 'restaurants,hotals,cantien'),
(8, 'far fa-file', 'coriur.jpg', 'courier', 'post,parsel,envlop'),
(10, 'far fa-calendar-alt', 'event.jpg', 'event org', 'decorators,parties,events,'),
(12, 'fas fa-dumbbell', 'fitness.jpg', 'fitness', 'gym,yoga,fitness'),
(13, 'fas fa-heartbeat', 'hos.jpg', 'hospitals', 'docters,clenics,hospitals'),
(14, 'fas fa-briefcase-medical', 'doctor.jpg', 'doctors', 'hospitals,doctors,clenics'),
(15, 'fab fa-keybase', 'construction.jpg', 'construction', 'home,buildings,shops'),
(16, 'fas fa-shipping-fast', 'packer.jpg', 'packers and movers', 'transporters'),
(17, 'far fa-gem', 'jew.jpg', 'jewellery', 'ornaments shop'),
(18, 'fas fa-stopwatch', 'sport.jpg', 'sports coach', 'none');

-- --------------------------------------------------------

--
-- Table structure for table `enquiry`
--

CREATE TABLE `enquiry` (
  `enqid` int(11) NOT NULL,
  `enqdate` date NOT NULL,
  `sendername` varchar(50) NOT NULL,
  `senderemail` varchar(50) NOT NULL,
  `senderenquiry` varchar(200) NOT NULL,
  `dealername` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `enquiry`
--

INSERT INTO `enquiry` (`enqid`, `enqdate`, `sendername`, `senderemail`, `senderenquiry`, `dealername`) VALUES
(6, '2019-03-06', 'astha', 'munmmuns104@gmail.com', 'i have a query.', 'abc@gmail.com'),
(7, '2019-03-06', 'astha', 'munmmuns104@gmail.com', 'i have a query.', 'abc@gmail.com'),
(8, '2019-03-15', 'sdfksjk', 'sjdfkljs@ljdflsl.sjdfk', 'sdjfskldjf', 'shipra.purohit@gmail.com'),
(9, '2019-03-19', 'astha', 'astha@gmail.com', 'i have a problem.', 'pooja@gmail.com'),
(10, '2019-03-19', 'fksdf', 'sjdfkljs@ljdflsl.sjdfk', 'ldfjdkgu', 'pooja@gmail.com'),
(11, '2019-03-28', 'astha', 'sjdfkljs@ljdflsl.sjdfk', 'sdfsdf', 'abc@gmail.com'),
(12, '2019-04-01', 'pooja', 'pooja@gmail.com', 'hello', 'abc@gmail.com'),
(13, '2019-04-16', 'astha', 'munmmuns104@gmail.com', 'djffkdsfhfdu', 'abc@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `rating`
--

CREATE TABLE `rating` (
  `ratingid` int(11) NOT NULL,
  `did` int(11) NOT NULL,
  `rating` float NOT NULL,
  `rdate` date NOT NULL,
  `remailid` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `rating`
--

INSERT INTO `rating` (`ratingid`, `did`, `rating`, `rdate`, `remailid`) VALUES
(3, 4, 5, '2019-03-02', 'shipra.purohit@gmail.com'),
(4, 4, 1, '2019-03-02', 'shipra.purohit@gmail.com'),
(5, 1, 3.5, '2019-03-04', 'sha@gmail.com'),
(6, 1, 4, '2019-03-06', ''),
(7, 1, 4, '2019-03-06', 'stu@gmail.com'),
(8, 5, 5, '2019-03-08', 'sha@gmail.com'),
(9, 7, 3, '2019-03-11', 'ami@gmail.com'),
(10, 7, 2.5, '2019-03-11', 'avi@gmail.com'),
(11, 10, 5, '2019-03-13', 'panchal@gmail.com'),
(12, 1, 3.5, '2019-04-01', ''),
(13, 1, 4, '2019-04-01', ''),
(14, 1, 4, '2019-04-01', ''),
(15, 8, 3, '2019-04-09', 'munmuns104@gmail.com'),
(16, 1, 4.5, '2019-04-16', ''),
(17, 1, 1, '2019-04-16', ''),
(18, 1, 4.5, '2019-04-16', ''),
(19, 1, 5, '2019-04-16', 'munmuns104@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `dealerid` int(11) NOT NULL,
  `dname` varchar(50) NOT NULL,
  `contact1` varchar(10) NOT NULL,
  `contact2` varchar(10) NOT NULL,
  `daddress` varchar(100) NOT NULL,
  `cname` varchar(50) NOT NULL,
  `tags` varchar(100) NOT NULL,
  `website` varchar(100) NOT NULL,
  `emailid` varchar(50) NOT NULL,
  `quickinfo` text NOT NULL,
  `images` varchar(500) NOT NULL,
  `modeofpayment` varchar(100) NOT NULL,
  `yestablished` int(11) NOT NULL,
  `varifiedstatus` varchar(15) NOT NULL,
  `dpassword` varchar(15) NOT NULL,
  `profilepic` varchar(50) NOT NULL,
  `otp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`dealerid`, `dname`, `contact1`, `contact2`, `daddress`, `cname`, `tags`, `website`, `emailid`, `quickinfo`, `images`, `modeofpayment`, `yestablished`, `varifiedstatus`, `dpassword`, `profilepic`, `otp`) VALUES
(1, 'astha sharma', '9876543210', '4648945869', 'dewas', 'automobile', 'cars,car-showrooms', 'www.skffdhj.com', 'abc@gmail.com', 'moto', 'auto2.jpg,1Photo1118.jpg,1Photo1122.jpg,1Photo1126.jpg,', '2000', 2010, 'verified', '123', 'auto2.jpg', 3257),
(4, 'ramasraya hotel', '987456321', '6548648568', 'ijrejfifrfggrgggg', '', 'html,css,php', '', 'def@gmail.com', '', 'auto.jpg', '', 0, 'verified', 'yes', 'banquet.jpg', 9900),
(5, 'trsyhch xcxv cx ', '9632587410', '', '', 'automobile', 'second-car,vehicals,', '', 'abc5@gmail.com', '', '', '', 0, 'pending', 'sdfghy34', 'automobile.jpg', 2677),
(6, ' ', '', '', '', '', '', '', 'abcg@gmail.com', '', '', '', 0, 'pending', 'ytynyuty566', 'Doctors.jpg', 3315),
(7, 'daga palace', '987456321', '', '', 'banquet', 'hotels,restaurants,gardens', '', 'abc8@gmail.com', '', '', '', 0, 'verified', '111111', 'auto2.jpg', 8671),
(8, 'ramasraya hotel', '987456321', '123456789', 'indore', 'banquet', 'hotels,gardens', '', 'mno@gmail.com', '', '', '', 0, 'verified', '123', 'hotel.jpg', 2097),
(9, 'jashn  garden', '9876543210', '4567891230', 'A.B. Road Dewas', 'caterers', 'hotels,restaurants,gardens', 'www.jashn.com', 'munmun@gmail.com', 'Cuisines Pan Asian ,North Indian ,Tandoori ,Barbeque ,Mughlai ,Indian Type Fine Dining ,Bar Known For Barbeque Dishes', 'IMG_20161225_180239.jpg,restaurant.jpg,auto2.jpg', 'cod', 2001, 'verified', '12345', 'IMG_20161225_184020.jpg', 6617),
(10, 'nandan kanan', '9876543210', '', '', 'coriur', 'post,parsel,envlop', '', 'pooja@gmail.com', '', '', '', 0, 'verified', 'pooja', '', 5701),
(11, 't-time restaurant', '987456321', '7896541230', 'keladevi road dewas', 'caterers', '', 'www.t-time.com', 'xyz@gmail.com', 'moto', ',', 'cod', 2010, 'verified', '000', ',', 9720),
(12, 'shree engineering works shipra joshi', '1234567890', '8999999999', 'asasas', 'hospitals', 'parties,yoga', 'www.works.com', 'shipra.purohit@gmail.com', '', 'Photo1100.jpg,', 'cod', 1995, 'verified', '123456', 'auto.jpg', 5992),
(13, 'hema beauty parlour hema', '9876543210', '', '', '', '', '', 'hema@gmail.com', '', '', '', 0, 'verified', 'hema', '', 4181),
(14, 'nandan sharma', '9876543210', '', '', 'banquet', 'hotels,restaurants,gardens', '', 'abck@gmail.com', '', '', '', 0, 'verified', '123', 'about-img.jpg', 4054);

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `rid` int(11) NOT NULL,
  `did` int(11) NOT NULL,
  `comment` varchar(200) NOT NULL,
  `cname` varchar(50) NOT NULL,
  `cdate` date NOT NULL,
  `cemailid` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`rid`, `did`, `comment`, `cname`, `cdate`, `cemailid`) VALUES
(9, 4, 'my review', 'shipra', '0000-00-00', 'shipra.purohit@gmail.com'),
(10, 4, 'fdsdfsdfsd', 'shipra', '0000-00-00', 'shipra.purohit@gmail.com'),
(11, 4, 'fsdfsdfsdfsdfsdf', 'shipra', '2019-03-02', 'shipra.purohit@gmail.com'),
(12, 1, 'dislike', 'diksa', '2019-03-04', 'sha@gmail.com'),
(13, 1, 'good place for visit', 'sss', '2019-03-06', ''),
(14, 1, 'completly setisfied', 'sarika', '2019-03-06', 'stu@gmail.com'),
(15, 5, 'best work in this place i very like it.', 'astha', '2019-03-08', 'sha@gmail.com'),
(16, 1, 'best work in this place i very like it.', 'shipra', '2019-03-09', 'shipra.purohit@gmail.com'),
(17, 1, 'best work in this place i very like it.', 'shipra', '2019-03-09', 'shipra.purohit@gmail.com'),
(18, 7, 'good place for calm', 'Ami', '2019-03-11', 'ami@gmail.com'),
(19, 7, 'my review', 'avi', '2019-03-11', 'avi@gmail.com'),
(20, 10, 'my review', 'panchal', '2019-03-13', 'panchal@gmail.com'),
(21, 1, 'my review', 'pooja', '2019-04-01', 'stu@gmail.com'),
(22, 1, 'my review', 'pooja', '2019-04-01', 'stu@gmail.com'),
(23, 1, '', '', '2019-04-01', ''),
(24, 1, '', '', '2019-04-01', ''),
(25, 1, '', '', '2019-04-01', ''),
(26, 8, '', '', '2019-04-09', 'munmuns104@gmail.com'),
(27, 1, '', '', '2019-04-16', ''),
(28, 1, 'das electronic subject are good', '', '2019-04-16', ''),
(29, 1, '', '', '2019-04-16', ''),
(30, 1, '', 'astha', '2019-04-16', 'munmuns104@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `enquiry`
--
ALTER TABLE `enquiry`
  ADD PRIMARY KEY (`enqid`);

--
-- Indexes for table `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`ratingid`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`dealerid`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`rid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `cid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `enquiry`
--
ALTER TABLE `enquiry`
  MODIFY `enqid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `rating`
--
ALTER TABLE `rating`
  MODIFY `ratingid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `dealerid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `rid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
