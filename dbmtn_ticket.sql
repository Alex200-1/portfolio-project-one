-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 26, 2024 at 08:25 PM
-- Server version: 10.4.17-MariaDB
-- PHP Version: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbmtn_ticket`
--

-- --------------------------------------------------------

--
-- Stand-in structure for view `qry_booking`
-- (See below for the actual view)
--
CREATE TABLE `qry_booking` (
`bookingid` varchar(50)
,`bookingdate` varchar(50)
,`customerid` varchar(50)
,`name` varchar(50)
,`phone` varchar(50)
,`email` varchar(50)
,`status` varchar(50)
,`scheduleid` varchar(50)
,`datefrom` varchar(50)
,`dateto` varchar(50)
,`price` int(11)
,`tourpackagename` varchar(50)
,`noofpeople` int(11)
,`amount` int(11)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `qry_feedback`
-- (See below for the actual view)
--
CREATE TABLE `qry_feedback` (
`feedbackid` varchar(50)
,`bookingid` varchar(50)
,`bookingdate` varchar(50)
,`customerid` varchar(50)
,`name` varchar(50)
,`phone` varchar(50)
,`email` varchar(50)
,`status` varchar(50)
,`scheduleid` varchar(50)
,`datefrom` varchar(50)
,`dateto` varchar(50)
,`price` int(11)
,`tourpackagename` varchar(50)
,`noofpeople` int(11)
,`amount` int(11)
,`date` varchar(50)
,`feedback` varchar(500)
);

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `adminid` varchar(50) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`adminid`, `name`, `email`, `password`, `phone`) VALUES
('A-000001', 'Min Thu', 'mt@gmail.com', '111', '091246767222'),
('A-000002', 'administrator', 'admin@gmail.com', '111', '09888888877'),
('A-000003', 'su su', 'su@gmail.com', '111', '0977867678');

-- --------------------------------------------------------

--
-- Table structure for table `tblbooking`
--

CREATE TABLE `tblbooking` (
  `bookingid` varchar(50) NOT NULL,
  `bookingdate` varchar(50) DEFAULT NULL,
  `customerid` varchar(50) DEFAULT NULL,
  `totalamount` int(11) DEFAULT NULL,
  `paymenttypeid` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblbooking`
--

INSERT INTO `tblbooking` (`bookingid`, `bookingdate`, `customerid`, `totalamount`, `paymenttypeid`, `status`) VALUES
('Bk-000001', '2024-04-07', 'Cus-000002', 1000000, 'PT-000002', 'booked'),
('Bk-000002', '2024-04-07', 'Cus-000002', 480000, 'PT-000001', 'booked'),
('Bk-000003', '2024-04-08', 'Cus-000002', 240000, 'PT-000001', 'confimed');

-- --------------------------------------------------------

--
-- Table structure for table `tblbookingdetail`
--

CREATE TABLE `tblbookingdetail` (
  `bookingid` varchar(50) NOT NULL,
  `scheduleid` varchar(50) NOT NULL,
  `noofpeople` int(11) DEFAULT NULL,
  `amount` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblbookingdetail`
--

INSERT INTO `tblbookingdetail` (`bookingid`, `scheduleid`, `noofpeople`, `amount`) VALUES
('Bk-000001', 'S-000001', 5, 600000),
('Bk-000001', 'S-000002', 2, 400000),
('Bk-000002', 'S-000001', 4, 480000),
('Bk-000003', 'S-000001', 2, 240000);

-- --------------------------------------------------------

--
-- Table structure for table `tblcustomer`
--

CREATE TABLE `tblcustomer` (
  `customerid` varchar(50) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `nrc` varchar(50) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblcustomer`
--

INSERT INTO `tblcustomer` (`customerid`, `name`, `email`, `password`, `phone`, `nrc`, `address`) VALUES
('Cus-000001', 'hayman', 'hayman@gmail.com', '111', '0983509438', '12/32646687678', 'ygn'),
('Cus-000002', 'khin khin', 'khin@gmail.com', '111', '09678687678', '12/SakHaNa(N)080988', 'ygn'),
('Cus-000003', 'Cherry', 'cherry@gmail.com', '111', '0989879879869', '12/SakHaNa(N)080989', 'ygn');

-- --------------------------------------------------------

--
-- Table structure for table `tblfeedback`
--

CREATE TABLE `tblfeedback` (
  `feedbackid` varchar(50) NOT NULL,
  `date` varchar(50) DEFAULT NULL,
  `bookingid` varchar(50) DEFAULT NULL,
  `feedback` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblfeedback`
--

INSERT INTO `tblfeedback` (`feedbackid`, `date`, `bookingid`, `feedback`) VALUES
('FB-000001', '2024-04-08', 'Bk-000003', 'Good. thank you');

-- --------------------------------------------------------

--
-- Table structure for table `tblhotel`
--

CREATE TABLE `tblhotel` (
  `hotelid` varchar(50) NOT NULL,
  `hotelname` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblhotel`
--

INSERT INTO `tblhotel` (`hotelid`, `hotelname`, `status`) VALUES
('H-000001', 'Sedona', '5Stars'),
('H-000002', 'Goldren Dream', '3Stars'),
('H-000003', 'Starppp', '2Stars');

-- --------------------------------------------------------

--
-- Table structure for table `tblpayment`
--

CREATE TABLE `tblpayment` (
  `paymentid` varchar(50) NOT NULL,
  `paymentdate` varchar(50) DEFAULT NULL,
  `bookingid` varchar(50) DEFAULT NULL,
  `totalamount` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblpayment`
--

INSERT INTO `tblpayment` (`paymentid`, `paymentdate`, `bookingid`, `totalamount`) VALUES
('Pmt-000001', '2024-04-07', 'Bk-000001', 1000000),
('Pmt-000002', '2024-04-07', 'Bk-000002', 480000),
('Pmt-000003', '2024-04-08', 'Bk-000003', 240000);

-- --------------------------------------------------------

--
-- Table structure for table `tblpaymenttype`
--

CREATE TABLE `tblpaymenttype` (
  `paymenttypeid` varchar(50) NOT NULL,
  `paymenttype` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblpaymenttype`
--

INSERT INTO `tblpaymenttype` (`paymenttypeid`, `paymenttype`) VALUES
('PT-000001', 'KPay'),
('PT-000002', 'CBPay');

-- --------------------------------------------------------

--
-- Table structure for table `tblrole`
--

CREATE TABLE `tblrole` (
  `roleid` varchar(50) NOT NULL,
  `rolename` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblrole`
--

INSERT INTO `tblrole` (`roleid`, `rolename`, `status`) VALUES
('R-000001', 'Manager', 'Active'),
('R-000002', 'Sale Manager', 'Active'),
('R-000003', 'Supervisor', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `tblschedule`
--

CREATE TABLE `tblschedule` (
  `scheduleid` varchar(50) NOT NULL,
  `datefrom` varchar(50) DEFAULT NULL,
  `dateto` varchar(50) DEFAULT NULL,
  `maxpassenger` varchar(50) DEFAULT NULL,
  `noofavailable` varchar(50) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `tourpackageid` varchar(50) DEFAULT NULL,
  `hotelid` varchar(50) DEFAULT NULL,
  `tourleaderid` varchar(50) DEFAULT NULL,
  `description` varchar(100) DEFAULT NULL,
  `scheduleimage` varchar(500) DEFAULT NULL,
  `vote` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblschedule`
--

INSERT INTO `tblschedule` (`scheduleid`, `datefrom`, `dateto`, `maxpassenger`, `noofavailable`, `price`, `tourpackageid`, `hotelid`, `tourleaderid`, `description`, `scheduleimage`, `vote`) VALUES
('S-000001', '2024-04-12', '2024-04-18', '30', '18', 120000, 'TP-000001', 'H-000001', 'L-000001', 'good', 'destination-2.jpg', 0),
('S-000002', '2024-04-18', '2024-04-20', '20', '16', 200000, 'TP-000002', 'H-000002', 'L-000002', 'good', 'destination-1.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbltourleader`
--

CREATE TABLE `tbltourleader` (
  `tourleaderid` varchar(50) NOT NULL,
  `tourleadername` varchar(50) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbltourleader`
--

INSERT INTO `tbltourleader` (`tourleaderid`, `tourleadername`, `address`, `phone`, `email`) VALUES
('L-000001', 'Kaythi', 'Mdy', '0978787878', 'kt@gmail.com'),
('L-000002', 'yu', 'Mdy', '09678686999', 'yu@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tbltourpackage`
--

CREATE TABLE `tbltourpackage` (
  `tourpackageid` varchar(50) NOT NULL,
  `tourpackagename` varchar(50) DEFAULT NULL,
  `description` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbltourpackage`
--

INSERT INTO `tbltourpackage` (`tourpackageid`, `tourpackagename`, `description`) VALUES
('TP-000001', 'Taunggyi', 'Taunggyi-Inlay-Kalaw'),
('TP-000002', 'Ngwesaung', 'Yangon-Ngwesaung'),
('TP-000003', 'Chaungthar', 'goodddd');

-- --------------------------------------------------------

--
-- Table structure for table `tblvoting`
--

CREATE TABLE `tblvoting` (
  `votingid` varchar(50) NOT NULL,
  `customerid` varchar(50) DEFAULT NULL,
  `scheduleid` varchar(50) DEFAULT NULL,
  `votingdate` varchar(50) DEFAULT NULL,
  `voting` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblvoting`
--

INSERT INTO `tblvoting` (`votingid`, `customerid`, `scheduleid`, `votingdate`, `voting`) VALUES
('V-000001', 'Cus-000002', 'S-000002', '2024-04-26', 1),
('V-000002', 'Cus-000001', 'S-000002', '2024-04-26', 1),
('V-000003', 'Cus-000003', 'S-000002', '2024-04-26', -1);

-- --------------------------------------------------------

--
-- Structure for view `qry_booking`
--
DROP TABLE IF EXISTS `qry_booking`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `qry_booking`  AS SELECT `b`.`bookingid` AS `bookingid`, `b`.`bookingdate` AS `bookingdate`, `c`.`customerid` AS `customerid`, `c`.`name` AS `name`, `c`.`phone` AS `phone`, `c`.`email` AS `email`, `b`.`status` AS `status`, `s`.`scheduleid` AS `scheduleid`, `s`.`datefrom` AS `datefrom`, `s`.`dateto` AS `dateto`, `s`.`price` AS `price`, `tp`.`tourpackagename` AS `tourpackagename`, `bd`.`noofpeople` AS `noofpeople`, `bd`.`amount` AS `amount` FROM ((((`tblbooking` `b` join `tblbookingdetail` `bd`) join `tblcustomer` `c`) join `tbltourpackage` `tp`) join `tblschedule` `s`) WHERE `b`.`bookingid` = `bd`.`bookingid` AND `bd`.`scheduleid` = `s`.`scheduleid` AND `s`.`tourpackageid` = `tp`.`tourpackageid` AND `c`.`customerid` = `b`.`customerid` ;

-- --------------------------------------------------------

--
-- Structure for view `qry_feedback`
--
DROP TABLE IF EXISTS `qry_feedback`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `qry_feedback`  AS SELECT `f`.`feedbackid` AS `feedbackid`, `b`.`bookingid` AS `bookingid`, `b`.`bookingdate` AS `bookingdate`, `c`.`customerid` AS `customerid`, `c`.`name` AS `name`, `c`.`phone` AS `phone`, `c`.`email` AS `email`, `b`.`status` AS `status`, `s`.`scheduleid` AS `scheduleid`, `s`.`datefrom` AS `datefrom`, `s`.`dateto` AS `dateto`, `s`.`price` AS `price`, `tp`.`tourpackagename` AS `tourpackagename`, `bd`.`noofpeople` AS `noofpeople`, `bd`.`amount` AS `amount`, `f`.`date` AS `date`, `f`.`feedback` AS `feedback` FROM (((((`tblfeedback` `f` join `tblbooking` `b`) join `tblbookingdetail` `bd`) join `tblcustomer` `c`) join `tbltourpackage` `tp`) join `tblschedule` `s`) WHERE `b`.`bookingid` = `bd`.`bookingid` AND `bd`.`scheduleid` = `s`.`scheduleid` AND `s`.`tourpackageid` = `tp`.`tourpackageid` AND `c`.`customerid` = `b`.`customerid` AND `f`.`bookingid` = `b`.`bookingid` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`adminid`);

--
-- Indexes for table `tblbooking`
--
ALTER TABLE `tblbooking`
  ADD PRIMARY KEY (`bookingid`);

--
-- Indexes for table `tblbookingdetail`
--
ALTER TABLE `tblbookingdetail`
  ADD PRIMARY KEY (`bookingid`,`scheduleid`),
  ADD KEY `scheduleid` (`scheduleid`);

--
-- Indexes for table `tblcustomer`
--
ALTER TABLE `tblcustomer`
  ADD PRIMARY KEY (`customerid`);

--
-- Indexes for table `tblfeedback`
--
ALTER TABLE `tblfeedback`
  ADD PRIMARY KEY (`feedbackid`);

--
-- Indexes for table `tblhotel`
--
ALTER TABLE `tblhotel`
  ADD PRIMARY KEY (`hotelid`);

--
-- Indexes for table `tblpayment`
--
ALTER TABLE `tblpayment`
  ADD PRIMARY KEY (`paymentid`);

--
-- Indexes for table `tblpaymenttype`
--
ALTER TABLE `tblpaymenttype`
  ADD PRIMARY KEY (`paymenttypeid`);

--
-- Indexes for table `tblrole`
--
ALTER TABLE `tblrole`
  ADD PRIMARY KEY (`roleid`);

--
-- Indexes for table `tblschedule`
--
ALTER TABLE `tblschedule`
  ADD PRIMARY KEY (`scheduleid`),
  ADD KEY `tourpackageid` (`tourpackageid`),
  ADD KEY `hotelid` (`hotelid`),
  ADD KEY `tourleaderid` (`tourleaderid`);

--
-- Indexes for table `tbltourleader`
--
ALTER TABLE `tbltourleader`
  ADD PRIMARY KEY (`tourleaderid`);

--
-- Indexes for table `tbltourpackage`
--
ALTER TABLE `tbltourpackage`
  ADD PRIMARY KEY (`tourpackageid`);

--
-- Indexes for table `tblvoting`
--
ALTER TABLE `tblvoting`
  ADD PRIMARY KEY (`votingid`),
  ADD KEY `scheduleid` (`scheduleid`),
  ADD KEY `customerid` (`customerid`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblbookingdetail`
--
ALTER TABLE `tblbookingdetail`
  ADD CONSTRAINT `tblbookingdetail_ibfk_1` FOREIGN KEY (`bookingid`) REFERENCES `tblbooking` (`bookingid`),
  ADD CONSTRAINT `tblbookingdetail_ibfk_2` FOREIGN KEY (`scheduleid`) REFERENCES `tblschedule` (`scheduleid`);

--
-- Constraints for table `tblschedule`
--
ALTER TABLE `tblschedule`
  ADD CONSTRAINT `tblschedule_ibfk_1` FOREIGN KEY (`tourpackageid`) REFERENCES `tbltourpackage` (`tourpackageid`),
  ADD CONSTRAINT `tblschedule_ibfk_2` FOREIGN KEY (`hotelid`) REFERENCES `tblhotel` (`hotelid`),
  ADD CONSTRAINT `tblschedule_ibfk_3` FOREIGN KEY (`tourleaderid`) REFERENCES `tbltourleader` (`tourleaderid`);

--
-- Constraints for table `tblvoting`
--
ALTER TABLE `tblvoting`
  ADD CONSTRAINT `tblvoting_ibfk_1` FOREIGN KEY (`scheduleid`) REFERENCES `tblschedule` (`scheduleid`),
  ADD CONSTRAINT `tblvoting_ibfk_2` FOREIGN KEY (`customerid`) REFERENCES `tblcustomer` (`customerid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
