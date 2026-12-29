-- ============================================================================
-- Ansari Foundation Assam — Complete MySQL Schema & Initial Data
-- Engine: InnoDB | Charset: utf8mb4 | Collation: utf8mb4_unicode_ci
-- 15 Tables (including `notices` with doc_type VARCHAR(120))
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `afa_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `afa_db`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin','manager','editor') NOT NULL DEFAULT 'manager',
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `last_login` DATETIME NULL DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. settings
CREATE TABLE IF NOT EXISTS `settings` (
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. campaigns
CREATE TABLE IF NOT EXISTS `campaigns` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `category` VARCHAR(80) NOT NULL DEFAULT 'Education',
  `location` VARCHAR(160) NOT NULL DEFAULT 'Bongaigaon, Assam',
  `target_amount` DECIMAL(12,2) NOT NULL DEFAULT 100000.00,
  `raised_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `beneficiaries` INT UNSIGNED NOT NULL DEFAULT 0,
  `status` ENUM('ongoing','completed','paused') NOT NULL DEFAULT 'ongoing',
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `accepts_donations` TINYINT(1) NOT NULL DEFAULT 0,
  `image` VARCHAR(255) NULL DEFAULT NULL,
  `short_desc` VARCHAR(400) NOT NULL,
  `description` LONGTEXT NULL,
  `impact_updates` TEXT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_campaigns_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. donations
CREATE TABLE IF NOT EXISTS `donations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `receipt_no` VARCHAR(40) NOT NULL,
  `campaign_id` INT UNSIGNED NULL DEFAULT NULL,
  `donor_name` VARCHAR(160) NOT NULL,
  `donor_email` VARCHAR(160) NULL DEFAULT NULL,
  `donor_phone` VARCHAR(30) NOT NULL,
  `donor_pan` VARCHAR(20) NULL DEFAULT NULL,
  `donor_address` VARCHAR(300) NULL DEFAULT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `payment_method` ENUM('UPI','Razorpay','Bank Transfer','Cash','Cheque') NOT NULL DEFAULT 'UPI',
  `payment_ref` VARCHAR(120) NULL DEFAULT NULL,
  `payment_status` ENUM('verified','pending','failed') NOT NULL DEFAULT 'pending',
  `is_80g` TINYINT(1) NOT NULL DEFAULT 1,
  `notes` VARCHAR(300) NULL DEFAULT NULL,
  `whatsapp_sent` TINYINT(1) NOT NULL DEFAULT 0,
  `donated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_donations_receipt` (`receipt_no`),
  KEY `idx_donations_campaign` (`campaign_id`),
  KEY `idx_donations_status` (`payment_status`),
  CONSTRAINT `fk_donations_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. members
CREATE TABLE IF NOT EXISTS `members` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `member_code` VARCHAR(40) NOT NULL,
  `full_name` VARCHAR(160) NOT NULL,
  `email` VARCHAR(160) NULL DEFAULT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `district` VARCHAR(100) NOT NULL DEFAULT 'Bongaigaon',
  `state` VARCHAR(100) NOT NULL DEFAULT 'Assam',
  `membership_type` ENUM('General Member','Active Member','Life Member','Patron') NOT NULL DEFAULT 'General Member',
  `designation` VARCHAR(120) NOT NULL DEFAULT 'Member',
  `address` VARCHAR(300) NULL DEFAULT NULL,
  `photo` VARCHAR(255) NULL DEFAULT NULL,
  `id_ref` VARCHAR(60) NULL DEFAULT NULL,
  `status` ENUM('pending','verified','inactive','rejected') NOT NULL DEFAULT 'pending',
  `joined_at` DATE NULL DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_members_code` (`member_code`),
  KEY `idx_members_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. volunteers
CREATE TABLE IF NOT EXISTS `volunteers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ref_code` VARCHAR(40) NOT NULL,
  `full_name` VARCHAR(160) NOT NULL,
  `email` VARCHAR(160) NULL DEFAULT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `district` VARCHAR(100) NOT NULL DEFAULT 'Bongaigaon',
  `state` VARCHAR(100) NOT NULL DEFAULT 'Assam',
  `skills` VARCHAR(255) NULL DEFAULT NULL,
  `availability` VARCHAR(80) NOT NULL DEFAULT 'Weekends',
  `motivation` TEXT NULL,
  `status` ENUM('pending','approved','active','inactive') NOT NULL DEFAULT 'pending',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_volunteers_ref` (`ref_code`),
  KEY `idx_volunteers_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. events
CREATE TABLE IF NOT EXISTS `events` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `category` VARCHAR(80) NOT NULL DEFAULT 'Relief Drive',
  `event_date` DATE NOT NULL,
  `event_time` VARCHAR(40) NULL DEFAULT NULL,
  `venue` VARCHAR(220) NOT NULL,
  `district` VARCHAR(100) NOT NULL DEFAULT 'Bongaigaon',
  `image` VARCHAR(255) NULL DEFAULT NULL,
  `description` TEXT NULL,
  `status` ENUM('upcoming','completed','cancelled') NOT NULL DEFAULT 'upcoming',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_events_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. news_posts
CREATE TABLE IF NOT EXISTS `news_posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(220) NOT NULL,
  `slug` VARCHAR(240) NOT NULL,
  `category` VARCHAR(80) NOT NULL DEFAULT 'Press Release',
  `excerpt` VARCHAR(400) NOT NULL,
  `content` LONGTEXT NOT NULL,
  `image` VARCHAR(255) NULL DEFAULT NULL,
  `author` VARCHAR(120) NOT NULL DEFAULT 'AFA Editorial Desk',
  `status` ENUM('published','draft') NOT NULL DEFAULT 'published',
  `published_at` DATE NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_news_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. gallery_items
CREATE TABLE IF NOT EXISTS `gallery_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(180) NOT NULL,
  `media_type` ENUM('photo','video') NOT NULL DEFAULT 'photo',
  `file_path` VARCHAR(255) NULL DEFAULT NULL,
  `video_url` VARCHAR(300) NULL DEFAULT NULL,
  `category` VARCHAR(80) NOT NULL DEFAULT 'Community',
  `district` VARCHAR(100) NOT NULL DEFAULT 'Assam',
  `caption` VARCHAR(300) NULL DEFAULT NULL,
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. documents
CREATE TABLE IF NOT EXISTS `documents` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `category` ENUM('Registration','NGO Darpan','80G & 12A','Annual Report','Financial Audit','Policy','Other') NOT NULL DEFAULT 'Registration',
  `doc_number` VARCHAR(120) NULL DEFAULT NULL,
  `issue_date` DATE NULL DEFAULT NULL,
  `description` VARCHAR(300) NULL DEFAULT NULL,
  `file_path` VARCHAR(255) NULL DEFAULT NULL,
  `is_public` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. certificates
CREATE TABLE IF NOT EXISTS `certificates` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cert_code` VARCHAR(40) NOT NULL,
  `recipient_name` VARCHAR(160) NOT NULL,
  `cert_type` ENUM('Appreciation Certificate','Volunteer Certificate','Membership Certificate','Authorization Letter','80G Acknowledgment') NOT NULL DEFAULT 'Appreciation Certificate',
  `issue_date` DATE NOT NULL,
  `ref_note` VARCHAR(255) NULL DEFAULT NULL,
  `remarks` TEXT NULL,
  `status` ENUM('valid','revoked') NOT NULL DEFAULT 'valid',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_certs_code` (`cert_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. team_members
CREATE TABLE IF NOT EXISTS `team_members` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(160) NOT NULL,
  `role` VARCHAR(120) NOT NULL,
  `category` ENUM('Founder & Core','Executive Committee','District Lead') NOT NULL DEFAULT 'Executive Committee',
  `district` VARCHAR(100) NOT NULL DEFAULT 'Bongaigaon, Assam',
  `bio` VARCHAR(350) NULL DEFAULT NULL,
  `photo` VARCHAR(255) NULL DEFAULT NULL,
  `display_order` INT NOT NULL DEFAULT 10,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. inquiries
CREATE TABLE IF NOT EXISTS `inquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(140) NOT NULL,
  `email` VARCHAR(160) NULL DEFAULT NULL,
  `phone` VARCHAR(30) NULL DEFAULT NULL,
  `subject` VARCHAR(180) NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('new','replied','closed') NOT NULL DEFAULT 'new',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_inquiries_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. activity_logs
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` INT UNSIGNED NULL DEFAULT NULL,
  `action` VARCHAR(120) NOT NULL,
  `details` VARCHAR(400) NULL DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_logs_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. notices (doc_type as VARCHAR(120) to support custom types)
CREATE TABLE IF NOT EXISTS `notices` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ref_no` VARCHAR(50) NOT NULL,
  `doc_type` VARCHAR(120) NOT NULL DEFAULT 'Official Notice',
  `subject` VARCHAR(255) NOT NULL,
  `recipient_to` VARCHAR(255) NULL DEFAULT NULL,
  `body` LONGTEXT NOT NULL,
  `issue_date` DATE NOT NULL,
  `signatory_name` VARCHAR(140) NOT NULL DEFAULT 'General Secretary',
  `signatory_role` VARCHAR(140) NOT NULL DEFAULT 'Ansari Foundation Assam',
  `status` ENUM('issued','draft') NOT NULL DEFAULT 'issued',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_notices_ref` (`ref_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- SEED DATA — Ansari Foundation Assam (100% Real Organization Data)
-- Default Admin: admin@ansarifoundation.in / Admin@2026 (CHANGE IMMEDIATELY)
-- ============================================================================

INSERT INTO `admins` (`name`, `email`, `password_hash`, `role`, `status`) VALUES
('Super Admin', 'admin@ansarifoundation.in', '$2y$10$dkKMpK9Kj5cG/J89fLExguu20IWSOt1RToin8oKPHhLwTKUQlpVKi', 'super_admin', 'active')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('org_name', 'Ansari Foundation Assam'),
('org_name_as', 'আনছাৰি ফাউণ্ডেচন অসম'),
('org_name_hi', 'अंसारी फाउंडेशन असम'),
('tagline', 'EDUCATION • ENDURANCE • EXPOSURE'),
('tagline_as', 'শিক্ষাই জাতিৰ মেৰুদণ্ড, কলমেই হ''ল তাৰ অস্ত্ৰ।'),
('short_name', 'AFA'),
('reg_number', 'RS/BONG/252/RFS-Regn of soc/202516690'),
('scholarship_form_url', 'https://forms.gle/adcL3yDjePo6jn4c6'),
('reg_authority', 'Societies Registration Act XXI of 1860'),
('darpan_id', ''),
('est_date', '2025'),
('address', 'Village: Kokila Nayapara, PO: Kokila, PS: Abhayapuri, District: Bongaigaon, Assam - 783392, India'),
('working_area', 'Assam & Northeast India'),
('phone', '+91 91811 64864'),
('whatsapp', '919181164864'),
('email', 'Ansarifoundation.assam.india.2025@gmail.com'),
('website_url', 'https://ansarifoundation.in'),
('upi_id', 'MAB.037135005950251@AXISBANK'),
('upi_name', 'ANSARI FOUNDATION'),
('qr_image', 'uploads/branding/axis-qr.jpg'),
('bank_name', 'Axis Bank'),
('bank_branch', 'Abhayapuri AS, Bongaigaon, 783384'),
('bank_account_no', '926010016329058'),
('bank_ifsc', 'UTIB0003763'),
('razorpay_key_id', ''),
('razorpay_key_secret', ''),
('sec_80g_status', 'Registered NGO'),
('sec_80g_number', ''),
('sec_12a_number', ''),
('pan_number', ''),
('social_facebook', '#'),
('social_instagram', '#'),
('social_youtube', '#'),
('social_twitter', '#'),
('meta_description', 'Ansari Foundation Assam is a registered NGO dedicated to empowering communities through education, development, environment, health awareness, and social welfare initiatives in Assam, India.'),
('footer_note', 'All donations are used transparently for our programs and initiatives. Receipts are provided for all contributions.')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

INSERT INTO `team_members` (`name`, `role`, `category`, `district`, `bio`, `photo`, `display_order`, `status`) VALUES
('Hafiz Adv. Elias Hossen Ansari', 'Founder & Chairman', 'Founder & Core', 'Bongaigaon, Assam / London, UK', 'Undergoing Barrister Training at The Honorable Society of Lincoln''s Inn, London. Founded Ansari Foundation Assam to uplift society through education, humanity, awareness, and sustainable development.', 'uploads/team/founder.jpg', 1, 'active');

INSERT INTO `campaigns` (`title`, `slug`, `category`, `location`, `target_amount`, `raised_amount`, `beneficiaries`, `status`, `featured`, `image`, `short_desc`, `description`, `impact_updates`) VALUES
('Medha Surya Britti Scholarship 2026–27', 'medha-surya-britti-scholarship-2026', 'Education', 'All Assam & Barak Valley', 300000.00, 125000.00, 78, 'ongoing', 1, 'uploads/campaigns/education-scholarship.jpg', 'Merit and welfare scholarships supporting students from HSLC, HS, NEET, flood-affected, eviction-affected, orphan, and financially needy families across Assam.', 'Ansari Foundation Assam has published Phase 1 (Upper Assam: Sivasagar, Jorhat, Golaghat, Charaideo), the 2nd Selection List (38 candidates across 16 districts including Barak Valley), and the 3rd Selection List (20 candidates across Goalpara, Dhubri, Jorhat, Kokrajhar, Hailakandi, and Sivasagar).', 'Phase 1 list published for Upper Assam flood-affected districts\n2nd Selection List released on 27 August 2026 for 38 candidates\n3rd Selection List published for 20 candidates across 6 districts\nDistribution & felicitation ceremony executed at Joysagar, Sivasagar on 4 September 2026'),
('Assam Flood Relief & Emergency Food Drive', 'assam-flood-relief-emergency-drive', 'Relief & Welfare', 'Golaghat, Sivasagar & Upper Assam', 200000.00, 12500.00, 350, 'ongoing', 1, 'uploads/campaigns/flood-relief.jpg', 'Emergency food ration packets, drinking water, and direct financial relief for flood-affected families in Kakodonga, Lawgaon, Hatorwal, and Dergaon LAC.', 'Ansari Foundation Assam contributed ₹12,500 (£100 British Pound) for distributing relief food items to flood-affected communities in Golaghat district under Dergaon LAC in partnership with All Tai Ahom Students Union (ATASU) Kakodonga Regional Committee.', '₹12,500 (£100) emergency food relief grant issued to Golaghat district\nPartnered with ATASU Kakodonga Regional Committee for ground verification\nDirect evening distribution of school backpacks to flood-hit rural households'),
('School Bags & Learning Kits Distribution', 'school-bags-learning-kits-drive', 'Education', 'Sivasagar & Flood-Affected Belts', 150000.00, 48000.00, 500, 'ongoing', 1, 'uploads/campaigns/school-kits.jpg', 'Providing durable school backpacks, notebooks, and essential stationery to children from flood-affected rural households so education continues uninterrupted.', 'Floods often wipe out textbooks and school supplies for rural families. This drive equips young learners with sturdy backpacks, books, and learning essentials distributed directly by our volunteers.', 'Backpacks and learning kits distributed across Sivasagar relief camp\n10+ schools supported and 500+ students engaged across rural Assam\n5 community library initiatives active');

INSERT INTO `events` (`title`, `slug`, `category`, `event_date`, `event_time`, `venue`, `district`, `image`, `description`, `status`) VALUES
('Flood Relief & Scholarship Distribution Drive', 'flood-relief-scholarship-drive-sivasagar', 'Education', '2026-09-04', '9:00 AM', 'North-East Foundation, Joysagar Dicial Dhulia Gaon, Near Joysagar Jame Masjid', 'Sivasagar', 'uploads/events/sivasagar-drive.jpg', 'Official scholarship felicitation, Assamese Japi honor, and school backpack kit distribution drive for flood-affected students across Upper Assam.', 'completed'),
('Free Health Camp', 'free-health-camp-kokila', 'Health', '2025-03-15', '10:00 AM', 'Kokila', 'Bongaigaon', NULL, 'A comprehensive health camp providing free medical checkups, blood donation, and sanitation awareness to over 200 community members.', 'completed'),
('Tree Plantation Drive', 'tree-plantation-drive-abhayapuri', 'Environment', '2025-06-05', '8:30 AM', 'Abhayapuri, Assam', 'Bongaigaon', NULL, 'Celebrating World Environment Day with a massive tree plantation drive across 10 villages, planting over 500 saplings for a greener future.', 'completed'),
('Youth Sports Tournament', 'youth-sports-tournament-bongaigaon', 'Sports', '2025-08-12', '9:00 AM', 'Bongaigaon District', 'Bongaigaon', NULL, 'An annual sports tournament engaging youth from 15+ villages, promoting physical fitness, teamwork, and healthy competition among young people.', 'completed'),
('Literacy Awareness Campaign', 'literacy-awareness-campaign-assam', 'Education', '2025-09-08', '10:00 AM', 'Rural Assam', 'Bongaigaon', NULL, 'International Literacy Day campaign reaching 500+ adults with basic literacy training, educational materials, and enrollment support for children.', 'completed');

INSERT INTO `news_posts` (`title`, `slug`, `category`, `excerpt`, `content`, `image`, `author`, `status`, `published_at`) VALUES
('Press Briefing on Flood Relief & Scholarship Drive at Joysagar', 'press-briefing-joysagar-sivasagar-2026', 'Press Release', 'Ansari Foundation Assam leadership addressed DD News, Prag News, ETV Bharat, Time8, Ishan News, and Nation NE regarding statewide flood relief and scholarships.', '<p>Ansari Foundation Assam leadership addressed regional media representatives including DD News, Prag News, ETV Bharat, Time8, Ishan News, and Nation NE at Joysagar, Sivasagar.</p><p>The briefing covered the Foundation''s ongoing Medha Surya Britti 2026 scholarship lists, emergency food relief grant of ₹12,500 (£100) for Golaghat flood-affected families, and school kit distribution drives across rural Assam.</p>', 'uploads/news/press-conference.jpg', 'AFA Editorial Desk', 'published', '2026-09-04'),
('Third Selection List of Medha Surya Britti 2026 Published', 'third-selection-list-medha-surya-britti-2026', 'Announcement', '20 students selected across Goalpara, Dhubri, Jorhat, Kokrajhar, Hailakandi (Barak Valley), and Sivasagar districts.', '<p>Ansari Foundation Assam has officially released the Third Selection List of মেধাসূৰ্য বৃত্তি, 2026 for 20 selected students.</p><p>Selection is based on financial need, academic merit (HSLC, HS, NEET &amp; other competitive exams), and flood-affected status. Distribution date, time, and venue will be announced soon.</p>', 'uploads/documents/scholarship-3rd-list-p1.jpg', 'AFA Editorial Desk', 'published', '2026-09-10'),
('₹12,500 (£100) Emergency Food Relief Grant Issued for Golaghat District', 'golaghat-emergency-food-relief-grant-2026', 'Relief Update', 'Direct grant distributed in collaboration with All Tai Ahom Students Union (ATASU) Kakodonga Regional Committee.', '<p>Ansari Foundation Assam contributed ₹12,500 (£100 British Pound) for distributing essential relief food items to flood-affected families in Kakodonga, Lawgaon, Hatorwal, and Dergaon LAC areas of Golaghat district.</p><p>Ground distribution was coordinated directly with the All Tai Ahom Students Union (ATASU) Kakodonga Regional Committee to ensure full transparency.</p>', 'uploads/documents/flood-relief-grant.jpg', 'AFA Editorial Desk', 'published', '2026-08-01');

INSERT INTO `gallery_items` (`title`, `media_type`, `file_path`, `video_url`, `category`, `district`, `caption`, `featured`) VALUES
('Press Conference with DD News, Prag News & ETV Bharat', 'photo', 'uploads/gallery/press-conference-media.jpg', NULL, 'Community', 'Sivasagar', 'Ansari Foundation Assam leadership addressing journalists and reporters on state-wide flood relief and merit scholarships.', 1),
('Night Relief: School Bags for Flood-Affected Children', 'photo', 'uploads/gallery/village-night-distribution.jpg', NULL, 'Relief & Welfare', 'Upper Assam', 'Personal door-to-door distribution of durable school backpacks and study supplies under the Indian National Flag.', 1),
('Student Felicitation with Traditional Assamese Japi', 'photo', 'uploads/gallery/scholarship-japi-ceremony.jpg', NULL, 'Education', 'Sivasagar', 'Merit candidate receiving official scholarship certificate and traditional Assamese Japi at Joysagar ceremony.', 1),
('Keynote Address on Educational Empowerment', 'photo', 'uploads/gallery/official-dais-speech.jpg', NULL, 'Community', 'Sivasagar', 'Foundation leadership speaking from the dais to students, parents, and community elders.', 1),
('Scholarship & Japi Felicitation Ceremony', 'photo', 'uploads/gallery/scholarship-felicitation.jpg', NULL, 'Education', 'Sivasagar', 'Meritorious female student felicitated with certificate, financial scholarship, and traditional Assamese Japi.', 1),
('School Bags & Learning Kits Distribution', 'photo', 'uploads/gallery/school-bags-distribution.jpg', NULL, 'Education', 'Sivasagar', 'Team and volunteers distributing durable school backpacks and stationery to children from flood-affected households.', 1),
('Relief Committee & Dignitaries Dais', 'photo', 'uploads/gallery/scholarship-event-stage.jpg', NULL, 'Community', 'Sivasagar', 'Community leaders, patrons, and foundation officials gathered on stage at North-East Foundation, Joysagar.', 0),
('Ansari Foundation Assam Youth Team', 'photo', 'uploads/gallery/foundation-team-tshirt.jpg', NULL, 'Community', 'Assam', 'Youth volunteers presenting the official foundation uniform carrying our motto: Education, Endurance, Exposure.', 0),
('Grassroots Village Outreach & Relief', 'photo', 'uploads/gallery/village-outreach-1.jpg', NULL, 'Relief & Welfare', 'Rural Assam', 'Direct on-ground visits to remote villages across Assam to assess flood rehabilitation needs.', 0),
('Youth Mentorship & Career Guidance', 'photo', 'uploads/gallery/youth-mentorship-1.jpg', NULL, 'Education', 'Assam', 'Mentorship sessions helping rural students prepare for HSLC, HS, and NEET examinations.', 0),
('Community Dialogue & Welfare Assembly', 'photo', 'uploads/gallery/community-dialogue-1.jpg', NULL, 'Community', 'Assam', 'Grassroots discussions with local community members to design lasting welfare solutions.', 0);

INSERT INTO `documents` (`title`, `category`, `doc_number`, `issue_date`, `description`, `file_path`, `is_public`) VALUES
('Scholarship 2026–27: 3rd Selection List (Page 1)', 'Other', 'AFA-SCH-2026-3P1', '2026-09-10', 'Official 3rd Selection List of মেধাসূৰ্য বৃত্তি, 2026 — Candidates 1–14.', 'uploads/documents/scholarship-3rd-list-p1.jpg', 1),
('Scholarship 2026–27: 3rd Selection List (Page 2)', 'Other', 'AFA-SCH-2026-3P2', '2026-09-10', 'Official 3rd Selection List of মেধাসূৰ্য বৃত্তি, 2026 — Candidates 15–20.', 'uploads/documents/scholarship-3rd-list-p2.jpg', 1),
('Scholarship 2026–27: 2nd Selection List (Page 1)', 'Other', 'AFA-SCH-2026-2P1', '2026-08-27', 'Official 2nd Selection List of মেধাসূৰ্য বৃত্তি, 2026 — Candidates 1–13.', 'uploads/documents/scholarship-2nd-list-p1.jpg', 1),
('Scholarship 2026–27: 2nd Selection List (Page 2)', 'Other', 'AFA-SCH-2026-2P2', '2026-08-27', 'Official 2nd Selection List of মেধাসূৰ্য বৃত্তি, 2026 — Candidates 14–38.', 'uploads/documents/scholarship-2nd-list-p2.jpg', 1),
('Scholarship 2026–27: Phase 1 Selected Candidates List', 'Other', 'AFA-SCH-2026-P1', '2026-08-15', 'Phase 1 list covering Upper Assam districts (Sivsagar, Jorhat, Golaghat & Charaideo).', 'uploads/documents/scholarship-1st-list.jpg', 1),
('Flood Relief & Scholarship Drive Circular (English)', 'Other', 'AFA-DRV-2026-EN', '2026-08-24', 'Official English circular for 4th September 2026 drive at Joysagar, Sivasagar.', 'uploads/documents/flood-drive-en.jpg', 1),
('বান সাহায্য আৰু বৃত্তি বিতৰণ অভিযান (অসমীয়া)', 'Other', 'AFA-DRV-2026-AS', '2026-08-24', 'Official Assamese circular for 4th September 2026 drive at Joysagar, Sivasagar.', 'uploads/documents/flood-drive-as.jpg', 1),
('Assam Flood Relief Emergency Grant Circular', 'Annual Report', 'AFA-REL-2026-01', '2026-08-01', '₹12,500 (£100) emergency food relief grant notice for Golaghat district.', 'uploads/documents/flood-relief-grant.jpg', 1);

INSERT INTO `notices` (`ref_no`, `doc_type`, `subject`, `recipient_to`, `body`, `issue_date`, `signatory_name`, `signatory_role`, `status`) VALUES
('AFA-LTR-2026-0001', 'Official Notice', 'Release of Third Selection List — Medha Surya Britti 2026', 'All Selected Candidates, Parents & District Coordinators', 'It is hereby notified for the information of all concerned that Ansari Foundation Assam has published the Third Selection List of Medha Surya Britti, 2026 comprising 20 meritorious and flood-affected candidates from Goalpara, Dhubri, Jorhat, Kokrajhar, Hailakandi (Barak Valley), and Sivasagar districts.\n\nThe date, time, and venue for the official scholarship distribution will be communicated shortly through our website and WhatsApp helpline.', '2026-09-10', 'Hafiz Adv. Elias Hossen Ansari', 'Founder & Chairman, Ansari Foundation Assam', 'issued');

INSERT INTO `activity_logs` (`admin_id`, `action`, `details`) VALUES
(1, 'system_init', 'Database initialized with Ansari Foundation Assam seed data.');


-- ============================================================================
-- 16. LIVE ANNOUNCEMENTS (Admin-Controllable Homepage Section)
-- ============================================================================
CREATE TABLE IF NOT EXISTS `announcements` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `priority` ENUM('urgent','important','normal') NOT NULL DEFAULT 'important',
  `action_label` VARCHAR(80) DEFAULT NULL,
  `action_url` VARCHAR(255) DEFAULT NULL,
  `attachment_path` VARCHAR(255) DEFAULT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `is_pinned` TINYINT(1) NOT NULL DEFAULT 0,
  `show_popup` TINYINT(1) NOT NULL DEFAULT 0,
  `publish_date` DATE NOT NULL,
  `expires_at` DATE DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ann_pub` (`is_published`, `is_pinned`, `publish_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `announcements` (`title`, `message`, `priority`, `action_label`, `action_url`, `is_published`, `is_pinned`, `publish_date`, `expires_at`) VALUES
('Medha Surya Britti Scholarship 2026-27 Applications Open', 'Meritorious, flood-affected, and financially needy students across Assam can now submit applications online through the official Google Form.', 'urgent', 'Apply Online', 'https://forms.gle/adcL3yDjePo6jn4c6', 1, 1, CURDATE(), NULL),
('Scholarship Selection Lists & Flood Relief Circulars Published', 'Official 1st, 2nd, and 3rd Scholarship Selection Lists along with Assam Flood Relief Drive circulars are now available on our Transparency Portal.', 'important', 'View Official Lists', 'transparency.php', 1, 0, CURDATE(), NULL);
