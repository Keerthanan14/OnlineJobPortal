DROP DATABASE IF EXISTS `iwt-jobportal`;
CREATE DATABASE `iwt-jobportal`;
USE `iwt-jobportal`;

-- Table structure for table `recruiter`

CREATE TABLE `recruiter` (
  `Recruiter_ID` varchar(5) NOT NULL,
  `FirstName` varchar(40)  NOT NULL,
  `LastName` varchar(40) NOT NULL ,
  `NIC` varchar(12) NOT NULL ,
  `Img` varchar(255)  NULL ,
  `Email` varchar(40) NOT NULL ,
  `Phone` varchar(15) NOT NULL ,
  `DOB` date NOT NULL ,
  `Gender` char(1) NOT NULL ,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  CONSTRAINT `pk_recruiter` PRIMARY KEY (`Recruiter_ID`)
);

-- Table structure for table `company`

CREATE TABLE `company` (
  `Company_ID` varchar(5) NOT NULL,
  `CompanyName` varchar(25) NOT NULL,
  `Email` varchar(40) NOT NULL,
  `CompanyWebsite` varchar(40) NOT NULL,
  `Phone` varchar(15) NOT NULL,
  `Img` varchar(255)  NULL ,
  `Address` varchar(50) NOT NULL,
  `Description` varchar(50) NOT NULL,
  `CompanyType` varchar(20) NOT NULL,
  `Manager_ID` varchar(5) NOT NULL,
  CONSTRAINT `pk_company` PRIMARY KEY (`Company_ID`),
  CONSTRAINT `fk_company` FOREIGN KEY (`Manager_ID`) REFERENCES `recruiter`(`Recruiter_ID`) on delete cascade
);

-- Table structure for table `supportstaff`

CREATE TABLE `staff` (
  `Staff_ID` varchar(5) NOT NULL,
  `FirstName` varchar(40) NOT NULL ,
  `LastName` varchar(40) NOT NULL ,
  `NIC` varchar(12) NOT NULL ,
  `Img` varchar(255)  NULL ,
  `Email` varchar(40)  NOT NULL,
  `DOB` date  NOT NULL ,
  `Gender` char(1)  NOT NULL,
  `Salary` decimal(10,2)  NOT NULL,
  `HireDate` date  NOT NULL,
  `Role_Type` varchar(10) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  CONSTRAINT `pk_staff` PRIMARY KEY (`Staff_ID`)
);


-- Table structure for table `seeker`

CREATE TABLE `seeker` (
  `Seeker_ID` varchar(5) NOT NULL,
  `FirstName` varchar(40)  NOT NULL,
  `LastName` varchar(40)  NOT NULL,
  `NIC` varchar(12)  NOT NULL,
  `Img` varchar(255)   NULL,
  `Email` varchar(40)  NOT NULL,
  `Phone` varchar(15)  NOT NULL,
  `DOB` date  NOT NULL,
  `Gender` char(1)  NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  CONSTRAINT `pk_seeker` PRIMARY KEY (`Seeker_ID`)
);

-- Table structure for table `job`

CREATE TABLE `job` (
  `Job_ID` varchar(6) NOT NULL,
  `JobName` varchar(25) NOT NULL,
  `Department` varchar(20) NOT NULL,
  `PostedDate` date NOT NULL,
  `Deadline` date NOT NULL,
  `Type` varchar(10) NOT NULL,
  `JobDescription` varchar(100) NOT NULL,
  `Qualification` varchar(100) NOT NULL,
  `Skills` varchar(25) NOT NULL,
  `WorkLocation` varchar(10) NOT NULL,
  `ExperienceLevel` varchar(25) NOT NULL,
  `Benefits` varchar(25) NOT NULL,
  `Bonus` varchar(25) NOT NULL,
  `Salary` decimal(10,2) NOT NULL,
  `Recruiter_ID` varchar(5) NOT NULL,
   CONSTRAINT `pk_job` PRIMARY KEY (`Job_ID`),
   CONSTRAINT `fk_job` FOREIGN KEY (`Recruiter_ID`) REFERENCES `recruiter`(`Recruiter_ID`)on delete cascade
);

-- Table structure for table `seeker_job`

CREATE TABLE `seeker_job` (
  `Seeker_ID` varchar(5) NOT NULL,
  `Job_ID` varchar(6) NOT NULL,
  `ApplicationDate` date NOT NULL,
  CONSTRAINT `pk_seeker_job` PRIMARY KEY (`Seeker_ID`,`Job_ID`),
  CONSTRAINT `fk1_seeker_job` FOREIGN KEY (`Seeker_ID`) REFERENCES `seeker`(`Seeker_ID`)on delete cascade,
  CONSTRAINT `fk2_seeker_job` FOREIGN KEY (`Job_ID`) REFERENCES `job`(`Job_ID`)on delete cascade
);

-- Table structure for table `contact`

CREATE TABLE `contact` (
  `Message_ID` varchar(6) NOT NULL,
  `FirstName` varchar(40) NOT NULL,
  `LastName` varchar(40) NOT NULL,
  `Email` varchar(40) NOT NULL,
  `Message` varchar(255) NOT NULL,
  `Recruiter_ID` varchar(5) NULL,
  `Seeker_ID` varchar(5) NULL,
  CONSTRAINT `pk_contact` PRIMARY KEY (`Message_ID`),
  CONSTRAINT `fk1_contact` FOREIGN KEY (`Seeker_ID`) REFERENCES `seeker`(`Seeker_ID`)on delete cascade,
  CONSTRAINT `fk2_contact` FOREIGN KEY (`Recruiter_ID`) REFERENCES `recruiter`(`Recruiter_ID`)on delete cascade
);

-- Table structure for table `supportstaff_contact`

CREATE TABLE `staff_contact` (
  `Staff_ID` varchar(5) NOT NULL,
  `Message_ID` varchar(6) NOT NULL,
  CONSTRAINT `pk_staff_contact` PRIMARY KEY (`Staff_ID`,`Message_ID`),
  CONSTRAINT `fk1_staff_contact` FOREIGN KEY (`Staff_ID`) REFERENCES `staff`(`Staff_ID`)on delete cascade,
  CONSTRAINT `fk2_staff_contact` FOREIGN KEY (`Message_ID`) REFERENCES `contact`(`Message_ID`)on delete cascade
);


INSERT INTO `recruiter` (`Recruiter_ID`, `FirstName`, `LastName`, `NIC`,`Img` ,`Email`, `Phone`, `DOB`, `Gender`, `Username`, `Password`) VALUES
('RC001', 'John', 'Doe', '123456789V','r1.jpg', 'john.doe@example.com', '0771234567', '1985-04-10', 'M', 'Keerthi', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('RC002', 'Jane', 'Smith', '987654321V','r.jpeg', 'jane.smith@example.com', '0777654321', '1990-05-22','M', 'recru1', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('RC003', 'Peter', 'Parker', '456789123V','r.jpeg', 'peter.parker@example.com', '0712345678', '1988-01-15', 'M','recru2', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('RC004', 'Mary', 'Watson', '654321987V','r.jpeg', 'mary.watson@example.com', '0789876543', '1992-09-30', 'F', 'recru', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('RC005', 'Mary', 'Parker', '654321987V','r.jpeg', 'mary.watson@example.com', '0777654321', '1992-09-30', 'F', 'recru', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('RC006', 'Smith', 'Parker', '45658913V','r.jpeg', 'peter.parker@example.com', '0712345678', '1988-01-15', 'M','recru2', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('RC007', 'Watson', 'Watson', '632987V','r.jpeg', 'mary.watson@example.com', '0789876543', '1992-09-30', 'F', 'recru', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('RC008', 'Peter', 'Watson', '5822522252V','r.jpeg', 'mary.watson@example.com', '0777654321', '1992-09-30', 'F', 'recru', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G');

INSERT INTO `company` (`Company_ID`, `CompanyName`, `Email`, `CompanyWebsite`, `Phone`, `Img`, `Address`, `Description`, `CompanyType`, `Manager_ID`) VALUES
('CM001', 'Face Book', 'support@facebook.com', 'www.facebook.com', '0779876543', 'c1.jpg', '1 Hacker Way, Menlo Park, CA', 'Leading Social Media Platform', 'IT', 'RC001'),
('CM002', 'Google', 'info@google.com', 'www.google.com', '0718765432', 'c2.png', '1600 Amphitheatre Parkway, Mountain View, CA', 'Global Technology Leader', 'IT', 'RC002'),
('CM003', 'Spotify', 'support@spotify.com', 'www.spotify.com', '0787654321','c3.jpg', '150 Greenwich St, New York, NY', 'Music Streaming Platform', 'Entertainment', 'RC003'),
('CM004', 'Instagram', 'help@instagram.com', 'www.instagram.com', '0766543219','c4.png', '181 Fremont St, San Francisco, CA', 'Popular Social Media App', 'Social Media', 'RC004'),
('CM005', 'Whatsapp', 'support@whatsapp.com', 'www.whatsapp.com', '0775432109','c5.jpg', '1 Hacker Way, Menlo Park, CA', 'Instant Messaging Application', 'Social Media', 'RC005'),
('CM006', 'Telegram', 'support@telegram.org', 'www.telegram.org', '0775432109','c6.jpg', 'Docklands, London, UK', 'Secure Messaging Platform', 'Social Media', 'RC006'),
('CM007', 'Twitter', 'help@twitter.com', 'www.twitter.com', '0775432109','c7.jpg', '1355 Market St, San Francisco, CA', 'Microblogging and Social Networking Service', 'Social Media', 'RC007'),
('CM008', 'Netflix', 'info@netflix.com', 'www.netflix.com', '0775432109','c8.jpg', '100 Winchester Cir, Los Gatos, CA', 'Entertainment Streaming Service', 'Entertainment', 'RC008');


INSERT INTO `staff` (`Staff_ID`, `FirstName`, `LastName`, `NIC`,`Img`, `Email`, `DOB`, `Gender`, `Salary`, `HireDate`,  `Role_Type`, `Username`, `Password`) VALUES
('ST001', 'Paul', 'Adams', '123456123V','a.jpg', 'paul.adams@example.com', '1985-02-25', 'M', 45000.00, '2020-01-15', 'Admin', 'admin', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('ST002', 'Linda', 'Jones', '789456789V','r.jpeg', 'linda.jones@example.com', '1992-11-30', 'F', 47000.00, '2021-05-20', 'Staff', 'Staff', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('ST003', 'Gary', 'White', '654987321V','r.jpeg', 'gary.white@example.com', '1988-06-12', 'M', 50000.00, '2019-09-10', 'Staff', 'Staff1', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('ST004', 'Monica', 'Hill', '123654789V','r.jpeg', 'monica.hill@example.com', '1990-07-21', 'F', 48000.00, '2020-03-05', 'Staff', 'Staff2', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('ST005', 'Steve', 'Black', '456123789V','r.jpeg','steve.black@example.com', '1987-03-19', 'M', 46000.00, '2021-11-28', 'Staff', 'Staff3', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G');


INSERT INTO `seeker` (`Seeker_ID`, `FirstName`, `LastName`, `NIC`,`Img`, `Email`, `Phone`, `DOB`, `Gender`, `Username`, `Password`) VALUES
('SK001', 'Pakeerathan', '.B', '456123456V','s1.jpg', 'alex.mason@example.com', '0772345678', '1995-07-15',  'M', 'Paki', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('SK002', 'Samantha', 'Green', '321654987V','s.jpeg', 'samantha.green@example.com', '0712348765', '1997-03-22',  'F', 'user', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('SK003', 'Tom', 'Brown', '789321456V','s.jpeg', 'tom.brown@example.com', '0769876543', '1992-08-05',  'M', 'user2', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('SK004', 'Emily', 'Taylor', '654987123V','s.jpeg', 'emily.taylor@example.com', '0785432109', '1994-11-10',  'F', 'user3', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G'),
('SK005', 'James', 'Wilson', '987654123V','s.jpeg', 'james.wilson@example.com', '0745674321', '1991-05-27', 'M', 'user4', '$2y$10$2b1a8XemDeikOFc/lzfAoO6fM8Ndmt6GtHj1wkE0eQgI7XUg4ri6G');


INSERT INTO `job` (`Job_ID`, `JobName`, `Department`, `PostedDate`, `Deadline`, `Type`, `JobDescription`, `Qualification`, `Skills`, `WorkLocation`, `ExperienceLevel`, `Benefits`, `Bonus`, `Salary`, `Recruiter_ID`) VALUES
('Job001', 'Software Engineer', 'IT', '2024-09-01', '2024-10-15', 'Full-Time', 'Develop software solutions', 'B.Sc in Computer Science', 'Java, Python', 'Onsite', 'Mid', 'Health Insurance', 'Performance Bonus', 120000.00, 'RC001'),
('Job002', 'Graphic Designer', 'Design', '2024-09-05', '2024-10-20', 'Part-Time', 'Design graphics for marketing', 'Diploma in Graphic Design', 'Photoshop, Illustrator', 'Remote', 'Junior', 'Flexible Hours', 'Project Bonus', 50000.00, 'RC001'),
('Job003', 'Data Analyst', 'IT', '2024-09-10', '2024-11-01', 'Contract', 'Analyze data trends', 'B.Sc in Data Science', 'Excel, SQL', 'Onsite', 'Senior', 'Stock Options', 'Annual Bonus', 90000.00, 'RC004'),
('Job004', 'Construction Manager', 'Construction', '2024-09-12', '2024-10-30', 'Full-Time', 'Manage construction projects', 'B.Sc in Civil Engineering', 'Project Management', 'Onsite', 'Senior', 'Company Car', 'Performance Bonus', 150000.00, 'RC001'),
('Job005', 'Retail Consultant', 'Retail', '2024-09-15', '2024-11-15', 'Full-Time', 'Consult retail businesses', 'MBA in Retail Management', 'Communication, Strategy', 'Onsite', 'Mid', 'Travel Allowances', 'Sales Bonus', 100000.00, 'RC001'),
('Job006', 'Software Engineer', 'IT', '2024-09-01', '2024-10-15', 'Full-Time', 'Develop software solutions', 'B.Sc in Computer Science', 'Java, Python', 'Onsite', 'Mid', 'Health Insurance', 'Performance Bonus', 120000.00, 'RC004'),
('Job007', 'Graphic Designer', 'Design', '2024-09-05', '2024-10-20', 'Part-Time', 'Design graphics for marketing', 'Diploma in Graphic Design', 'Photoshop, Illustrator', 'Remote', 'Junior', 'Flexible Hours', 'Project Bonus', 50000.00, 'RC003'),
('Job008', 'Data Analyst', 'IT', '2024-09-10', '2024-11-01', 'Contract', 'Analyze data trends', 'B.Sc in Data Science', 'Excel, SQL', 'Onsite', 'Senior', 'Stock Options', 'Annual Bonus', 90000.00, 'RC002'),
('Job009', 'Construction Manager', 'Construction', '2024-09-12', '2024-10-30', 'Full-Time', 'Manage construction projects', 'B.Sc in Civil Engineering', 'Project Management', 'Onsite', 'Senior', 'Company Car', 'Performance Bonus', 150000.00, 'RC002'),
('Job010', 'Retail Consultant', 'Retail', '2024-09-15', '2024-11-15', 'Full-Time', 'Consult retail businesses', 'MBA in Retail Management', 'Communication, Strategy', 'Onsite', 'Mid', 'Travel Allowances', 'Sales Bonus', 100000.00, 'RC002'),
('Job011', 'Marketing Specialist', 'Marketing', '2024-09-18', '2024-11-20', 'Full-Time', 'Develop marketing strategies', 'BBA in Marketing', 'SEO, Content Creation', 'Remote', 'Mid', 'Health Insurance', 'Project Bonus', 80000.00, 'RC006'),
('Job012', 'Product Manager', 'Product Development', '2024-09-22', '2024-11-25', 'Full-Time', 'Manage product lifecycle', 'MBA in Product Management', 'Leadership, Strategy', 'Onsite', 'Senior', 'Stock Options', 'Performance Bonus', 150000.00, 'RC008'),
('Job013', 'Human Resources Manager', 'HR', '2024-09-25', '2024-11-30', 'Full-Time', 'Manage HR operations', 'MBA in Human Resources', 'Recruitment, Payroll', 'Onsite', 'Senior', 'Health Insurance', 'Annual Bonus', 110000.00, 'RC002'),
('Job014', 'Digital Marketing Analyst', 'Marketing', '2024-09-28', '2024-11-22', 'Part-Time', 'Analyze digital marketing data', 'BBA in Marketing', 'Google Analytics, SEO', 'Remote', 'Junior', 'Flexible Hours', 'Performance Bonus', 60000.00, 'RC002'),
('Job015', 'Operations Manager', 'Operations', '2024-10-01', '2024-12-10', 'Full-Time', 'Manage daily operations', 'MBA in Operations Management', 'Logistics, Leadership', 'Onsite', 'Senior', 'Travel Allowances', 'Annual Bonus', 130000.00, 'RC008'),
('Job016', 'Business Analyst', 'Business Development', '2024-10-03', '2024-12-15', 'Contract', 'Analyze business processes', 'B.Sc in Business Analytics', 'Excel, SQL, Power BI', 'Remote', 'Mid', 'Stock Options', 'Project Bonus', 90000.00, 'RC003'),
('Job017', 'Technical Writer', 'IT', '2024-10-05', '2024-12-20', 'Part-Time', 'Write technical documents', 'B.A in English', 'Writing, Research', 'Remote', 'Junior', 'Flexible Hours', 'Project Bonus', 50000.00, 'RC007'),
('Job018', 'UX Designer', 'Design', '2024-10-07', '2024-12-25', 'Full-Time', 'Design user interfaces', 'Diploma in UX Design', 'Figma, Adobe XD', 'Onsite', 'Mid', 'Health Insurance', 'Performance Bonus', 85000.00, 'RC003'),
('Job019', 'Network Engineer', 'IT', '2024-10-10', '2024-12-30', 'Full-Time', 'Manage network infrastructure', 'B.Sc in Computer Networking', 'Cisco, Firewalls', 'Onsite', 'Mid', 'Health Insurance', 'Annual Bonus', 100000.00, 'RC004'),
('Job020', 'Sales Executive', 'Sales', '2024-10-12', '2024-12-20', 'Full-Time', 'Manage sales operations', 'BBA in Sales', 'Communication', 'Onsite', 'Junior', 'Travel Allowances', 'Sales Bonus', 70000.00, 'RC004'),
('Job021', 'Financial Analyst', 'Finance', '2024-10-15', '2024-12-28', 'Contract', 'Analyze financial data', 'B.Sc in Finance', 'Excel, Financial Modeling', 'Remote', 'Senior', 'Stock Options', 'Performance Bonus', 120000.00, 'RC004'),
('Job022', 'Content Writer', 'Marketing', '2024-10-17', '2024-12-30', 'Part-Time', 'Write content for campaigns', 'B.A in English', 'SEO, Copywriting', 'Remote', 'Junior', 'Flexible Hours', 'Project Bonus', 55000.00, 'RC004'),
('Job023', 'Customer Service Manager', 'Customer Service', '2024-10-20', '2024-12-31', 'Full-Time', 'Manage customer service operations', 'Diploma in Customer Service', ' Problem-Solving', 'Onsite', 'Mid', 'Health Insurance', 'Annual Bonus', 90000.00, 'RC005'),
('Job024', 'Account Manager', 'Finance', '2024-10-22', '2024-12-28', 'Full-Time', 'Manage client accounts', 'B.Sc in Accounting', 'Excel, QuickBooks', 'Onsite', 'Senior', 'Health Insurance', 'Performance Bonus', 95000.00, 'RC005'),
('Job025', 'Front-End Developer', 'IT', '2024-10-25', '2024-12-31', 'Full-Time', 'Develop web interfaces', 'B.Sc in Computer Science', 'HTML, CSS, JavaScript', 'Remote', 'Junior', 'Flexible Hours', 'Project Bonus', 70000.00, 'RC005'),
('Job026', 'DevOps Engineer', 'IT', '2024-10-27', '2024-12-31', 'Full-Time', 'Manage infrastructure and deployment', 'B.Sc in IT', 'AWS, Jenkins', 'Onsite', 'Mid', 'Stock Options', 'Annual Bonus', 130000.00, 'RC003'),
('Job027', 'Mobile App Developer', 'IT', '2024-10-30', '2024-12-31', 'Contract', 'Develop mobile applications', 'B.Sc in Computer Science', 'Swift, Kotlin', 'Remote', 'Junior', 'Health Insurance', 'Project Bonus', 80000.00, 'RC005'),
('Job028', 'Project Manager', 'Project Management', '2024-11-01', '2024-12-31', 'Full-Time', 'Manage IT projects', 'PMP Certification', 'Agile, Scrum', 'Onsite', 'Senior', 'Travel Allowances', 'Performance Bonus', 140000.00, 'RC005'),
('Job029', 'HR Executive', 'HR', '2024-11-03', '2024-12-31', 'Full-Time', 'Assist in HR activities', 'BBA in Human Resources', 'Recruitment, Payroll', 'Onsite', 'Junior', 'Health Insurance', 'Annual Bonus', 70000.00, 'RC003'),
('Job030', 'Assurance Engineer', 'IT', '2024-11-05', '2024-12-31', 'Full-Time', 'Test software applications', 'B.Sc in IT', 'Selenium, JIRA', 'Onsite', 'Mid', 'Health Insurance', 'Performance Bonus', 90000.00, 'RC002');


INSERT INTO `seeker_job` (`Seeker_ID`, `Job_ID`, `ApplicationDate`) VALUES
('SK001', 'Job001', '2024-09-05'),
('SK001', 'Job002', '2024-09-06'),
('SK001', 'Job004', '2024-09-07'),
('SK001', 'Job005', '2024-09-08'),
('SK001', 'Job023', '2024-09-09'),
('SK001', 'Job022', '2024-09-05'),
('SK002', 'Job002', '2024-09-06'),
('SK002', 'Job021', '2024-09-07'),
('SK002', 'Job005', '2024-09-08'),
('SK003', 'Job023', '2024-09-09'),
('SK003', 'Job005', '2024-09-08'),
('SK003', 'Job011', '2024-09-09'),
('SK004', 'Job012', '2024-09-05'),
('SK004', 'Job022', '2024-09-06'),
('SK004', 'Job014', '2024-09-07'),
('SK005', 'Job005', '2024-09-08'),
('SK005', 'Job003', '2024-09-09');


INSERT INTO `contact` (`Message_ID`, `FirstName`, `LastName`, `Email`, `Message`, `Recruiter_ID`, `Seeker_ID`) VALUES
('MSG001', 'Alex', 'Mason', 'alex.mason@example.com', 'I need help with the application', NULL, 'SK001'),
('MSG002', 'Samantha', 'Green', 'samantha.green@example.com', 'How to update my profile?', NULL, 'SK002'),
('MSG003', 'John', 'Doe', 'john.doe@example.com', 'Looking for urgent hiring', 'RC001', NULL),
('MSG004', 'Jane', 'Smith', 'jane.smith@example.com', 'Interested in a partnership', 'RC002', NULL),
('MSG005', 'Peter', 'Parker', 'peter.parker@example.com', 'How to post a job listing?', 'RC003', NULL),
('MSG006', 'Alex', 'Mason', 'alex.mason@example.com', 'I need help with the application', NULL, 'SK003'),
('MSG007', 'Samantha', 'Green', 'samantha.green@example.com', 'How to update my profile?', NULL, 'SK004'),
('MSG008', 'John', 'Doe', 'john.doe@example.com', 'Looking for urgent hiring', 'RC004', NULL),
('MSG009', 'Jane', 'Smith', 'jane.smith@example.com', 'Interested in a partnership', 'RC005', NULL),
('MSG010', 'Peter', 'Parker', 'peter.parker@example.com', 'How to post a job listing?', 'RC002', NULL);
