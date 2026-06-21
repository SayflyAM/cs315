CREATE DATABASE IF NOT EXISTS `mosque_turkey` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `mosque_turkey`;

-- 1. جدول المستخدمين: يحتوي على بيانات الحساب والصلاحية
CREATE TABLE IF NOT EXISTS `user_info` (
  `u_no` INT AUTO_INCREMENT PRIMARY KEY,
  `u_name` VARCHAR(50) NOT NULL UNIQUE,
  `Password` VARCHAR(255) NOT NULL,
  `Priv` INT NOT NULL, -- 1 = مدير النظام (admin), 2 = زبون عادي (user)
  `Name` VARCHAR(100) NOT NULL,
  `Address` VARCHAR(200) NOT NULL,
  `Telphone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 2. جدول الصالات: يحتوي على مواصفات وسعر الصالات
CREATE TABLE IF NOT EXISTS `mosque_info` (
  `no` INT AUTO_INCREMENT PRIMARY KEY,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 3. جدول الحجوزات: يربط المستخدم بالصالة وتاريخ الحجز وحالته
CREATE TABLE IF NOT EXISTS `resv_Info` (
  `r_no` INT AUTO_INCREMENT PRIMARY KEY,
  `u_no` INT NOT NULL,
  `Paid` DECIMAL(10,2) NOT NULL,
  `r_date` DATE NOT NULL,
  `Type` INT NOT NULL, -- 0 = حجز مبدئي (pending), 1 = حجز مؤكد (confirmed)
  `no` INT NOT NULL,
  FOREIGN KEY (`u_no`) REFERENCES `user_info` (`u_no`) ON DELETE CASCADE,
  FOREIGN KEY (`no`) REFERENCES `mosque_info` (`no`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 4. جدول الصور: يحتوي على صور الصالات المختلفة
CREATE TABLE IF NOT EXISTS `Picture` (
  `pic_no` INT AUTO_INCREMENT PRIMARY KEY,
  `Pic_path` VARCHAR(255) NOT NULL,
  `no` INT NOT NULL,
  FOREIGN KEY (`no`) REFERENCES `mosque_info` (`no`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- إدخال بيانات تجريبية للمستخدمين والمدراء
INSERT INTO `user_info` (`u_name`, `Password`, `Priv`, `Name`, `Address`, `Telphone`, `email`) VALUES
('admin', 'admin123', 1, 'مدير النظام', 'طرابلس', '0910000000', 'admin@example.com'),
('user1', 'user123', 2, 'أحمد علي', 'طرابلس', '0920000000', 'ahmed@example.com');

-- إدخال صالات تجريبية
INSERT INTO `mosque_info` (`description`, `price`) VALUES
('الصالة الكبرى - سعة 300 شخص مجهزة بالكامل بالتكييف والإنارة الفاخرة', 1500.00),
('الصالة الصغرى - سعة 100 شخص مناسبة للمناسبات الصغيرة والاجتماعات', 600.00);
