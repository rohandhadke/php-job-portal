-- Migration 013: Seed Universal Technical Streams & Domains
-- Ensures universal tech career specializations exist in departments

INSERT IGNORE INTO `departments` (`name`, `code`) VALUES
('Software Engineering', 'SWE'),
('Full Stack Web Development', 'FSWD'),
('Data Science & AI', 'DSAI'),
('Cloud & DevOps', 'DEVOPS'),
('Cybersecurity & InfoSec', 'CYBER'),
('Mobile App Development', 'MOB'),
('UI/UX & Product Design', 'UIUX'),
('QA & Automation Testing', 'QA'),
('Product & Tech Management', 'PM'),
('Data Analytics & BI', 'DABI'),
('Blockchain & Web3', 'WEB3'),
('Embedded Systems & IoT', 'IOT'),
('Computer Engineering', 'CE'),
('Information Technology', 'IT'),
('Electronics & Telecommunication', 'EXTC'),
('Mechanical Engineering', 'MECH'),
('Civil Engineering', 'CIVIL'),
('Chemical Engineering', 'CHEM');
