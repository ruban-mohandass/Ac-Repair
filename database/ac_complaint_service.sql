-- phpMyAdmin SQL Dump
-- version 2.11.6
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Mar 30, 2021 at 08:09 AM
-- Server version: 5.0.51
-- PHP Version: 5.2.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `ac_complaint_service`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_products`
--

CREATE TABLE `add_products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `description` varchar(100) NOT NULL,
  `amount` varchar(100) NOT NULL,
  `warranty` varchar(100) NOT NULL,
  `quantity` varchar(100) NOT NULL,
  `rdate` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `add_products`
--

INSERT INTO `add_products` (`id`, `product_name`, `brand`, `description`, `amount`, `warranty`, `quantity`, `rdate`) VALUES
(1, 'ac', 'LG', 'good work', '14000', '2 year', '3', '30-03-21');

-- --------------------------------------------------------

--
-- Table structure for table `add_service_man`
--

CREATE TABLE `add_service_man` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `contact` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(200) NOT NULL,
  `salary` varchar(50) NOT NULL,
  `join_date` varchar(50) NOT NULL,
  `uname` varchar(50) NOT NULL,
  `pass` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL,
  `rdate` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `add_service_man`
--

INSERT INTO `add_service_man` (`id`, `name`, `contact`, `email`, `address`, `salary`, `join_date`, `uname`, `pass`, `status`, `rdate`) VALUES
(1, 'cherry', '9876543210', 'mickey@gmail.com', 'trihcy', '20000', '2021-03-31', 'cherry', '1234', '0', '30-03-21');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `password`) VALUES
('admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `customer_request`
--

CREATE TABLE `customer_request` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `uid` varchar(100) NOT NULL,
  `product_id` varchar(100) NOT NULL,
  `problem` varchar(100) NOT NULL,
  `description` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  `s_prlm` varchar(100) NOT NULL,
  `amount` varchar(100) NOT NULL,
  `sname` varchar(100) NOT NULL,
  `rdate` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer_request`
--

INSERT INTO `customer_request` (`id`, `username`, `uid`, `product_id`, `problem`, `description`, `status`, `s_prlm`, `amount`, `sname`, `rdate`) VALUES
(2, 'mickey', '1', 'ac', 'pain    ', 'dfdfdf', '2', 'sdsdsd', '1000', '0', '30-03-21');

-- --------------------------------------------------------

--
-- Table structure for table `user_purchase`
--

CREATE TABLE `user_purchase` (
  `id` int(11) NOT NULL,
  `uname` varchar(100) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `p_name` varchar(100) NOT NULL,
  `pid` varchar(100) NOT NULL,
  `quanty` varchar(100) NOT NULL,
  `amount_total` varchar(100) NOT NULL,
  `date` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  `cardno` varchar(100) NOT NULL,
  `cvvno` varchar(100) NOT NULL,
  `vdate` varchar(100) NOT NULL,
  `h_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_purchase`
--

INSERT INTO `user_purchase` (`id`, `uname`, `brand`, `p_name`, `pid`, `quanty`, `amount_total`, `date`, `status`, `cardno`, `cvvno`, `vdate`, `h_name`) VALUES
(1, 'mickey', 'LG', 'ac', '1', '2', '28000', '30-03-21 12:44:19', '0', '565764671245', '345', '2021-03-31', 'cherry');

-- --------------------------------------------------------

--
-- Table structure for table `user_register`
--

CREATE TABLE `user_register` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `contact` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `rdate` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_register`
--

INSERT INTO `user_register` (`id`, `name`, `address`, `contact`, `email`, `username`, `password`, `rdate`) VALUES
(1, 'mickey', 'trichy', '9876543210', 'mickey@gmail.com', 'mickey', '1234', '30-03-21');
