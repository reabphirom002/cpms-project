
-- ============================================================
-- CPMS - Pagoda Management System
-- Database: cpms_mvc_db
-- Full SQL Dump - Corrected
-- MariaDB / MySQL
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;

CREATE DATABASE IF NOT EXISTS `cpms_mvc_db`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `cpms_mvc_db`;

-- ============================================================
-- DROP OLD TABLES (FIX: TABLE ALREADY EXISTS)
-- ============================================================

DROP TABLE IF EXISTS `pagodas`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `provinces`;
DROP TABLE IF EXISTS `language_strings`;

-- ============================================================
-- 1. TABLE: language_strings
-- ============================================================

CREATE TABLE `language_strings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `key_name` varchar(255) NOT NULL,
  `text_kh` text NOT NULL,
  `text_en` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key_name` (`key_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `language_strings`
(`id`, `key_name`, `text_kh`, `text_en`) VALUES
(1,'site_title','ប្រព័ន្ធគ្រប់គ្រងវត្តអារាម','Pagoda Management System'),
(2,'home_menu','ទំព័រដើម','Home'),
(3,'view_details','មើលលម្អិត','View Details'),
(4,'back_to_home','ត្រឡប់ទៅទំព័រដើម','Back to Home'),
(5,'location','ទីតាំង','Location'),
(6,'description','ការពិពណ៌នា','Description'),
(7,'copyright','រក្សាសិទ្ធិគ្រប់យ៉ាង','All Rights Reserved'),
(8,'hero_title','ស្វែងយល់ពីបេតិកភណ្ឌវត្តអារាមក្នុងប្រទេសកម្ពុជា','Discover the Sacred Heritage of Pagodas in Cambodia'),
(9,'hero_subtitle','ស្វែងយល់អំពីប្រវត្តិសាស្ត្រ វប្បធម៌ និងស្ថាបត្យកម្មដ៏អស្ចារ្យ','Explore the history, culture, and exquisite architecture'),
(14,'login_button_text','ចូលប្រព័ន្ធ','Login'),
(15,'login_title_admin','ចូលទៅកាន់ប្រព័ន្ធអ្នកគ្រប់គ្រង','Admin Login'),
(16,'login_welcome_message','សូមបញ្ចូលព័ត៌មានសម្គាល់ដើម្បីចូលប្រព័ន្ធ','Please enter your credentials to login'),
(17,'login_label_username','ឈ្មោះអ្នកប្រើប្រាស់','Username'),
(18,'login_label_password','ពាក្យសម្ងាត់','Password'),
(19,'login_error_message','ឈ្មោះអ្នកប្រើប្រាស់ ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវ','Username or Password incorrect'),
(20,'login_error_empty_fields','សូមបំពេញគ្រប់ប្រអប់','Please fill in all fields'),
(21,'dashboard_title','ផ្ទាំងគ្រប់គ្រង','Dashboard'),
(22,'dashboard_overview','ទិដ្ឋភាពទូទៅនៃផ្ទាំងគ្រប់គ្រង','Dashboard Overview'),
(23,'dashboard_welcome_back','សូមស្វាគមន៍ត្រឡប់មកវិញ','Welcome back'),
(24,'dashboard_welcome_message','នេះគឺជាផ្ទាំងសង្ខេបព័ត៌មាននៃប្រព័ន្ធគ្រប់គ្រងវត្តអារាមរបស់អ្នក។ អ្នកអាចគ្រប់គ្រងព័ត៌មានទាំងមូលដោយប្រើម៉ឺនុយរុករកនៅខាងឆ្វេង។','Here\'s a summary of your website\'s data. You can manage all content using the sidebar navigation.'),
(25,'dashboard_total_pagodas','វត្តអារាមសរុប','Total Pagodas'),
(26,'dashboard_total_provinces','ខេត្ត-ក្រុងសរុប','Total Provinces'),
(27,'dashboard_total_users','អ្នកប្រើប្រាស់សរុប','Total Users'),
(28,'dashboard_recent_pagodas','វត្តអារាមដែលបានបន្ថែមថ្មីៗ','Recently Added Pagodas'),
(29,'dashboard_quick_actions','សកម្មភាពរហ័ស','Quick Actions'),
(30,'dashboard_btn_add_pagoda','បន្ថែមវត្តអារាមថ្មី','Add New Pagoda'),
(31,'dashboard_btn_view_pagodas','មើលវត្តអារាមទាំងអស់','View All Pagodas'),
(32,'dashboard_table_name_kh','ឈ្មោះ (ខ្មែរ)','Name (KH)'),
(33,'dashboard_table_name_en','ឈ្មោះ (អង់គ្លេស)','Name (EN)'),
(34,'dashboard_table_province','ខេត្ត-ក្រុង','Province'),
(35,'dashboard_table_action','សកម្មភាព','Action'),
(36,'dashboard_table_edit','កែសម្រួល','Edit'),
(37,'dashboard_no_activity','មិនទាន់មានសកម្មភាពថ្មីៗនៅឡើយទេ។','No recent activity yet.'),
(38,'admin_panel_title','ផ្ទាំងគ្រប់គ្រង CPMS','CPMS Admin Panel'),
(39,'admin_menu_dashboard','ផ្ទាំងគ្រប់គ្រង','Dashboard'),
(40,'admin_menu_manage_pagodas','គ្រប់គ្រងវត្តអារាម','Manage Pagodas'),
(41,'admin_menu_manage_users','គ្រប់គ្រងអ្នកប្រើប្រាស់','Manage Users'),
(42,'admin_menu_view_site','មើលគេហទំព័រសាធារណៈ','View Public Site'),
(43,'admin_menu_logout','ចាកចេញ','Logout'),
(44,'admin_pagodas_title','គ្រប់គ្រងវត្តអារាម','Manage Pagodas'),
(45,'admin_pagodas_btn_add','បន្ថែមវត្តអារាមថ្មី','Add New Pagoda'),
(46,'admin_pagodas_search_placeholder','ស្វែងរកតាមឈ្មោះ (ខ្មែរ ឬ អង់គ្លេស)...','Search by name (KH or EN)...'),
(47,'admin_pagodas_search_btn','ស្វែងរក','Search'),
(48,'admin_table_header_id','លេខរៀង','ID'),
(49,'admin_table_header_name_kh','ឈ្មោះ (ខ្មែរ)','Name (KH)'),
(50,'admin_table_header_name_en','ឈ្មោះ (អង់គ្លេស)','Name (EN)'),
(51,'admin_table_header_province','ខេត្ត-ក្រុង','Province'),
(52,'admin_table_header_actions','សកម្មភាព','Actions'),
(53,'admin_table_action_edit','កែសម្រួល','Edit'),
(54,'admin_table_action_delete','លុប','Delete'),
(55,'admin_table_no_results','រកមិនឃើញទិន្នន័យដែលត្រូវនឹងការស្វែងរករបស់អ្នកទេ។','No pagodas found matching your search criteria.'),
(56,'admin_form_add_title','បន្ថែមវត្តអារាមថ្មី','Add New Pagoda'),
(57,'admin_form_edit_title','កែសម្រួលព័ត៌មានវត្តអារាម','Edit Pagoda Information'),
(58,'admin_form_section_primary','ព័ត៌មានចម្បង','Primary Information'),
(59,'admin_form_section_details','ព័ត៌មានលម្អិត និងទីតាំង','Details & Location'),
(60,'admin_form_label_name_kh','ឈ្មោះ (ខ្មែរ) *','Name (Khmer) *'),
(61,'admin_form_label_name_en','ឈ្មោះ (អង់គ្លេស) *','Name (English) *'),
(62,'admin_form_label_image_url','តំណរូបភាព *','Image URL *'),
(63,'admin_form_label_history_kh','ប្រវត្តិ (ខ្មែរ) *','History (Khmer) *'),
(64,'admin_form_label_history_en','ប្រវត្តិ (អង់គ្លេស)','History (English)'),
(65,'admin_form_label_province','ខេត្ត-ក្រុង *','Province *'),
(66,'admin_form_select_province','-- សូមជ្រើសរើសខេត្ត-ក្រុង --','-- Select Province --'),
(67,'admin_form_label_year','ឆ្នាំកសាង','Established Year'),
(68,'admin_form_label_abbot_kh','ព្រះនាមព្រះចៅអធិការ (ខ្មែរ)','Abbot Name (Khmer)'),
(69,'admin_form_label_abbot_en','ព្រះនាមព្រះចៅអធិការ (អង់គ្លេស)','Abbot Name (English)'),
(70,'admin_form_label_phone','លេខទូរស័ព្ទទំនាក់ទំនង','Contact Phone'),
(71,'admin_form_label_facebook','តំណ Facebook Page','Facebook Page URL'),
(72,'admin_form_label_lat','អ័ក្សរទទឹង (Latitude)','Latitude'),
(73,'admin_form_label_long','អ័ក្សរលំ (Longitude)','Longitude'),
(74,'admin_form_hint_coords','ស្វែងរកសម្រង់ទីតាំងពី Google Maps','Find coordinates from Google Maps.'),
(75,'admin_form_btn_cancel','បោះបង់','Cancel'),
(76,'admin_form_btn_save','រក្សាទុកព័ត៌មានវត្ត','Save Pagoda'),
(77,'admin_form_btn_update','ធ្វើបច្ចុប្បន្នភាព','Update Pagoda'),
(78,'admin_form_placeholder_year','ឧ. ១៤៤២','e.g., 1442'),
(79,'admin_form_placeholder_lat','ឧ. ១១.៥៧៦២២០','e.g., 11.576220'),
(80,'admin_form_placeholder_long','ឧ. ១០៤.៩២៣៤២០','e.g., 104.923420'),
(81,'login_register_prompt','មិនទាន់មានគណនី?','Don\'t have an account?'),
(82,'login_register_link','ចុះឈ្មោះនៅទីនេះ','Register here');

-- ============================================================
-- 2. TABLE: provinces
-- ============================================================

CREATE TABLE `provinces` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name_kh` varchar(255) NOT NULL,
  `name_en` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `provinces` (`id`,`name_kh`,`name_en`) VALUES
(1,'រាជធានីភ្នំពេញ','Phnom Penh'),
(2,'ខេត្តសៀមរាប','Siem Reap'),
(3,'ខេត្តបាត់ដំបង','Battambang'),
(4,'ខេត្តកំពង់ចាម','Kampong Cham'),
(5,'ខេត្តកំពង់ឆ្នាំង','Kampong Chhnang'),
(6,'ខេត្តកំពង់ស្ពឺ','Kampong Speu'),
(7,'ខេត្តកំពង់ធំ','Kampong Thom'),
(8,'ខេត្តកំពត','Kampot'),
(9,'ខេត្តកណ្តាល','Kandal'),
(10,'ខេត្តកោះកុង','Koh Kong'),
(11,'ខេត្តក្រចេះ','Kratie'),
(12,'ខេត្តមណ្ឌលគិរី','Mondulkiri'),
(13,'ខេត្តឧត្តរមានជ័យ','Oddar Meanchey'),
(14,'ខេត្តប៉ៃលិន','Pailin'),
(15,'ខេត្តព្រះសីហនុ','Preah Sihanouk'),
(16,'ខេត្តព្រះវិហារ','Preah Vihear'),
(17,'ខេត្តព្រៃវែង','Prey Veng'),
(18,'ខេត្តពោធិ៍សាត់','Pursat'),
(19,'ខេត្តរតនគិរី','Ratanakiri'),
(20,'ខេត្តសៀមរាប','Siem Reap'),
(21,'ខេត្តស្ទឹងត្រែង','Stung Treng'),
(22,'ខេត្តស្វាយរៀង','Svay Rieng'),
(23,'ខេត្តតាកែវ','Takeo'),
(24,'ខេត្តត្បូងឃ្មុំ','Tboung Khmum'),
(25,'ខេត្តកែប','Kep');

-- ============================================================
-- 3. TABLE: pagodas
-- ============================================================

CREATE TABLE `pagodas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `province_id` int(11) NOT NULL,
  `name_kh` varchar(255) NOT NULL,
  `name_en` varchar(255) NOT NULL,
  `history_kh` text NOT NULL,
  `history_en` text NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `established_year` year(4) DEFAULT NULL COMMENT 'The year the pagoda was founded',
  `abbot_name_kh` varchar(255) DEFAULT NULL,
  `abbot_name_en` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(50) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `province_id` (`province_id`),
  CONSTRAINT `fk_pagoda_province`
    FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pagodas`
(`id`,`province_id`,`name_kh`,`name_en`,`history_kh`,`history_en`,`image_url`,`established_year`,`abbot_name_kh`,`abbot_name_en`,`contact_phone`,`facebook_url`,`latitude`,`longitude`) VALUES

(1,1,'វត្តបទុមវតី','Wat Botum Vatey','វត្តបទុមវតីសួនច្បារ គឺជាអារាមធំដ៏សំខាន់មួយនៅកណ្តាលរាជធានីភ្នំពេញ។ វត្តនេះត្រូវបានកសាងឡើងក្នុងឆ្នាំ ១៤៤២ ដោយព្រះបាទពញាយ៉ាត និងជាកន្លែងដែលព្រះសង្ឃជាច្រើនគង់នៅ។','Wat Botum Vatey Park is a significant royal monastery in the center of Phnom Penh. The pagoda was built in 1442 by King Ponhea Yat and is home to many monks.','https://upload.wikimedia.org/wikipedia/commons/thumb/a/ab/05-Wat_Botum-nX-32.jpg/250px-05-Wat_Botum-nX-32.jpg',NULL,'ព្រះគ្រូ ចៅអធិការ វត្តបទុមវតី',NULL,NULL,NULL,11.55998000,104.92737000),

(2,1,'វត្តឧណ្ណាលោម','Wat Ounalom','វត្តឧណ្ណាលោម គឺជាមជ្ឈមណ្ឌលនៃពុទ្ធសាសនាកម្ពុជា ដែលជាទីអាសនៈរបស់អយ្យកោនៃគណៈមហានិកាយ។ វាជាវត្តដ៏ចំណាស់ជាងគេបំផុតនៅភ្នំពេញ ដែលត្រូវបានបង្កើតឡើងក្នុងឆ្នាំ ១៤៤៣។','Wat Ounalom is the center of Cambodian Buddhism, the seat of the patriarch of the Mahanikay order. It is the oldest pagoda in Phnom Penh, established in 1443.','https://evivatour.com/wp-content/uploads/2021/09/Wat-Ounalom-Monastery.jpg',NULL,'សម្តេចព្រះមហាសុមេធាធិបតី នន្ទ ង៉ែត',NULL,NULL,NULL,11.57211000,104.93049000),

(3,2,'វត្តដំណាក់','Wat Damnak','វត្តដំណាក់ធ្លាប់ជាព្រះរាជវាំងរបស់ព្រះបាទស៊ីសុវត្ថិ។ សព្វថ្ងៃនេះ វាជាមជ្ឈមណ្ឌលសម្រាប់ការសិក្សា និងមានបណ្ណាល័យដ៏ធំមួយ ដែលបម្រើជាមជ្ឈមណ្ឌលវប្បធម៌ដ៏សំខាន់នៅសៀមរាប។','Wat Damnak was once a royal palace for King Sisowath. Today, it is a center for learning and contains a large library, serving as a significant cultural hub in Siem Reap.','https://www.travelbeginsat40.com/wp-content/uploads/2025/03/Wat-Damnak-6.jpg.webp',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(4,3,'វត្តឯកភ្នំ','Wat Ek Phnom','ប្រាសាទវត្តឯកភ្នំ គឺជាប្រាសាទហិណ្ឌូបាក់បែកមួយ ដែលមានទីតាំងនៅខេត្តបាត់ដំបង។ វាត្រូវបានសាងសង់ឡើងក្នុងសតវត្សទី១១ ក្រោមរជ្ជកាលព្រះបាទសូរ្យវរ្ម័នទី១។','Ek Phnom Temple is a partially ruined Hindu temple located in Battambang province. It was built in the 11th century during the reign of King Suryavarman I.','https://www.vivutravel.com/images/des-cambodia1/cambodia-tour-battambang.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(5,1,'វត្តលង្កា','Wat Langka','វត្តលង្កាព្រះកុសុមារាម គឺជាវត្តរាជបូជនីយដ្ឋានមួយ ក្នុងចំណោមវត្តដ៏សំខាន់ និងចាស់បំផុតប្រាំវត្តនៅភ្នំពេញ។','Wat Langka Preah Kosomaram is one of the five most important and oldest pagodas in Phnom Penh.','https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRy6ssGH-jFP1VKUYR0TyD8QRzWX3w_b0DScQ&s',NULL,'ព្រះគ្រូ ចៅអធិការ វត្តលង្កា',NULL,NULL,NULL,11.55623000,104.92025000),

(6,1,'វត្តកោះ','Wat Koh','វត្តកោះមេត្តាការាម គឺជាវត្តមួយដែលមានទីតាំងស្ថិតនៅចំកណ្តាលរាជធានីភ្នំពេញ។','Wat Koh Metakaram is a pagoda located in the center of Phnom Penh.','https://angkorfocus.com/userfiles/Wat-Koh,-Phnom-Penh-3.jpg',NULL,NULL,NULL,'023-XXX-XXX',NULL,11.56447000,104.92873000),

(7,1,'វត្តសារាវ័ន្ត','Wat Saravan','វត្តសារាវន្តតេជោ ត្រូវបានគេស្គាល់ថាជាវត្តមួយដែលមានស្ថាបត្យកម្មដ៏ស្រស់ស្អាត និងជាទីកន្លែងសក្ការៈបូជាដ៏សំខាន់។','Wat Saravan Techo is known for its beautiful architecture and is a major place of worship.','https://upload.wikimedia.org/wikipedia/commons/f/fd/Saravoan_Techo_Pagoda_%28Wat_Saravan%29.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(8,1,'វត្តស្វាយពពែ','Wat Svay Pope','វត្តស្វាយពពែជាទីអារាមមួយដែលមានភាពស្ងប់ស្ងាត់ និងជាទីគោរពរបស់ពុទ្ធសាសនិកជនជាច្រើន។','Wat Svay Pope is a quiet monastery and a respected place for many Buddhists.','https://live.staticflickr.com/1167/5136814728_1516a979ae_b.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(9,1,'វត្តមហាមន្ត្រី','Wat Moha Montrei','វត្តមហាមន្ត្រី ជាមជ្ឈមណ្ឌលព្រះពុទ្ធសាសនាដ៏សំខាន់មួយសម្រាប់ការសិក្សា និងប្រតិបត្តិធម៌។','Wat Moha Montrei is an important Buddhist center for study and practice.','https://www.cambotours.com/userfiles/thumbs/wat-moha-montrey-phnom-penh.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(10,1,'វត្តសន្សំកុសល','Wat Sansam Kosal','វត្តសន្សំកុសលមានភាពល្បីល្បាញដោយសារសកម្មភាពមនុស្សធម៌ និងការអប់រំដល់សហគមន៍។','Wat Sansam Kosal is famous for its humanitarian activities and community education.','https://upload.wikimedia.org/wikipedia/commons/thumb/1/14/Wat_Sansam_Kosal.jpg/1024px-Wat_Sansam_Kosal.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(11,1,'វត្តនាគវ័ន','Wat Neak Voan','វត្តនាគវ័នមានរចនាបថប្លែក ដែលត្រូវបានគេជឿថាមានទំនាក់ទំនងនឹងរឿងព្រេងបុរាណខ្មែរ។','Wat Neak Voan has a unique style, believed to be related to ancient Khmer legends.','https://c8.alamy.com/comp/RMXYBH/cambodia-phnom-penh-city-centre-wat-neakvoan-buddhist-monastery-bridges-to-central-shrine-in-pond-RMXYBH.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(12,2,'វត្តអធ្វារ','Wat Athvear','វត្តអធ្វារជាតឹកតាងប្រវត្តិសាស្ត្រដ៏សំខាន់ ព្រោះធ្លាប់ជាទីតាំងនៃប្រាសាទបុរាណសម័យអង្គរ។ រចនាសម្ព័ន្ធចម្បងគឺប្រាសាទហិណ្ឌូនៅក្នុងសតវត្សទី១២។ ការរួមបញ្ចូលគ្នារវាងប្រាសាទបុរាណ និងសំណង់សម័យថ្មី បានបង្កើតបានជាទស្សនីយភាពស្ថាបត្យកម្មមួយដ៏ល្អវិចិត្រ។','Wat Athvear is a significant historical site as it was once the location of an ancient Angkorian temple. The main structure is a 12th-century Hindu temple. The combination of the ancient temple with modern structures creates a fascinating architectural spectacle.','https://www.angkor-temples-in-cambodia.com/uploads/3/0/0/4/30047791/wat-athvea-01-600_orig.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(13,2,'វត្តព្រះឥន្ទកោសីយ៍','Wat Preah Indakosiy','វត្តព្រះឥន្ទកោសីយ៍ ស្ថិតនៅខាងជើងក្រុងសៀមរាប មានប្រាង្គឥដ្ឋបុរាណចំនួនបី ដែលមានអាយុកាលតាំងពីសតវត្សរ៍ទី១០។ វត្តនេះគឺជាការរួមបញ្ចូលគ្នាដ៏ស្រស់ស្អាតរវាងស្ថាបត្យកម្មបុរាណសម័យព្រះបាទរាជេន្ទ្រវរ្ម័នទី២ និងសម័យទំនើប។','Located north of Siem Reap town, Wat Preah Indakosiy features three ancient brick sanctuaries built in the 10th century during the reign of King Rajendravarman II. The pagoda is a beautiful blend of ancient and modern architecture.','https://image.thmeythmey.com/pictures/2024/07/21/phonto_8.jpg',NULL,NULL,NULL,NULL,NULL,13.37681000,103.85694000),

(14,2,'វត្តព្រះឥន្ទកោសា','Wat Preah Enkorsa','វត្តព្រះឥន្ទកោសា (Wat Preah Enkorsa) គឺជាវត្តបុរាណមួយនៅក្រុងសៀមរាប ប្រទេសកម្ពុជា។ វត្តនេះត្រូវបានសាងសង់ឡើងនៅសម័យអង្គរ និងមានស្ថាបត្យកម្មបែបខ្មែរ បុរាណ។','Wat Preah Enkorsa is an ancient Buddhist temple located in Siem Reap, Cambodia. It was built during the Angkor period and showcases traditional Khmer architecture.','https://sroksrear.wordpress.com/wp-content/uploads/2014/01/dsc00557.jpg?w=848',NULL,NULL,NULL,NULL,NULL,13.37681000,103.85694000),

(15,1,'វត្តទួលទំពូង','Wat Toul Tom Poung','វត្តទួលទំពូងមានទីតាំងនៅជិតផ្សារទួលទំពូង ដែលជាតំបន់ពាណិជ្ជកម្មដ៏មានប្រជាប្រិយភាព។','Wat Toul Tom Poung is located near the Toul Tom Poung Market, a popular commercial area.','https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQxxepnbcST1SGinOXJal1SyrislBvuqe0GlQ&s',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(16,1,'វត្តចម្ប៉ា','Wat Champa','វត្តចម្ប៉ាជាទីអារាមដ៏เก่าแก่មួយ ដែលរក្សានូវទម្រង់ស្ថាបត្យកម្មខ្មែរដើម។','Wat Champa is an old monastery that preserves the original form of Khmer architecture.','https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTk9seo1p6gs5yV6JxmXvKLHF4-9gnATBF5zw&s',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(17,1,'វត្តភ្នំ','Wat Phnom','វត្តភ្នំគឺជាបេះដូងនៃរាជធានីភ្នំពេញ ដែលមានជាប់ទាក់ទងនឹងប្រវត្តិនៃការកកើតទីក្រុងនេះ។','Wat Phnom is the heart of Phnom Penh, associated with the history of the city’s founding.','https://leightontravels.com/wp-content/uploads/2021/05/Wat-Phnom-Buddhist-Temple-Phnom-Penh.jpg',NULL,'ព្រះគ្រូ ចៅអធិការ វត្តភ្នំ',NULL,NULL,NULL,11.57622000,104.92342000),

(18,1,'វត្តចាស់','Wat Chas','វត្តចាស់គឺជាវត្តប្រវត្តិសាស្ត្រមួយដែលមានទីតាំងនៅតាមបណ្តោយច្រាំងទន្លេសាប។','Wat Chas is a historic pagoda located along the banks of the Tonle Sap River.','https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT96D2RyrX2rze0DsHGRRx4DQgadpduBlkgaw&s',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(19,1,'វត្តទឹកថ្លា','Wat Toek Thla','វត្តទឹកថ្លាត្រូវបានគេស្គាល់ថាជាកន្លែងដែលមានទឹកបរិសុទ្ធ និងជាទីសក្ការៈរបស់អ្នកស្រុក។','Wat Toek Thla is known as a place with holy water and is sacred to the locals.','https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRsOaux82dqoMx6wAd9tRfKHfTPTCLHsLQW-g&s',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(20,1,'វត្តជ័យជំនះ','Wat Chey Chumneas','Placeholder description in Khmer for Wat Chey Chumneas.','Placeholder description in English for Wat Chey Chumneas.','https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRf7wLSGSM1K0LcujXM9fIhnpx27SCqWIkwRw&s',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(21,2,'វត្តរាជបូព៌','Wat Bo','វត្តរាជបូព៌មានអាយុកាលតាំងពីសតវត្សរ៍ទី១៨ ឈរជាវត្តចំណាស់ជាងគេមួយក្នុងក្រុងសៀមរាប។ នៅតាមជញ្ជាំងវិហារនេះមានផ្ទាំងគំនូរយ៉ាងច្រើនគួរឲ្យគយគន់ ដែលបង្ហាញយ៉ាងច្បាស់ពីដំណើររឿងទាក់ទងនឹងសាសនា និងទិដ្ឋភាពនៃជីវិតប្រចាំថ្ងៃក្នុងប្រទេសកម្ពុជា។ ក្នុងឆ្នាំ ២០២២ វត្តនេះត្រូវបានទទួលស្គាល់ជាអន្តរជាតិដោយជាប់ចំណាត់ថ្នាក់ទី៣ ជា "សហគមន៍គំរូ" ក្នុងពិភពលោក។','Dating back to the 18th century, Wat Bo stands as one of the oldest pagodas in Siem Reap. Its vihara walls feature numerous beautiful paintings depicting religious stories and scenes from daily Cambodian life. In 2022, it gained international recognition, ranking third as a "model community" in the world.','https://apicms.thestar.com.my/uploads/images/2024/09/22/2924970.webp',NULL,'ព្រះគ្រូ ចៅអធិការ វត្តរាជបូព៌',NULL,'063-XXX-XXX',NULL,13.35789000,103.86173000),

(22,2,'វត្តព្រះព្រហ្មរ័ត្ន','Wat Preah Prom Rath','ស្ថិតនៅចំកណ្តាលមាត់ស្ទឹងខេត្តសៀមរាប, វត្តព្រះព្រហ្មរ័ត្នគឺជាវត្តដ៏ប្រណិតបំផុតមួយក្នុងតំបន់។ វត្តនេះមានរូបចម្លាក់ជាច្រើនដែលបង្ហាញពីជីវិតរបស់ព្រះពុទ្ធ, មានចេតិយបុរាណធំៗ, និងមានព្រះពុទ្ធបដិមាមួយអង្គធំនៅខាងក្នុង។ នៅបរិវេណព្រះវិហារ មានកាំភ្លើងពីរដើមតាំងពីសម័យអាណានិគមបារាំង។','Located in the heart of the Siem Reap riverside, Wat Preah Prom Rath is one of the most exquisite pagodas in the area. It features numerous sculptures depicting the life of the Buddha, large ancient stupas, and a giant reclining Buddha statue inside. Two cannons from the French colonial era are also displayed on the temple grounds.','https://media.istockphoto.com/id/958035130/photo/wat-preah-prom-rath-beautiful-temple-in-siem-reap-cambodia.jpg?s=1024x1024&w=is&k=20&c=xZHqZ0hA1aovMrB6nzXGD1ZnZ4HDHGCCZN3LCWBpprw=',NULL,'ព្រះគ្រូ ចៅអធិការ វត្តព្រះព្រហ្មរ័ត្ន',NULL,NULL,NULL,13.35532000,103.85489000),

(23,2,'វត្តកេសរារាម','Wat Kesararam','វត្តកេសរារាមស្ថិតនៅចំកណ្តាលក្រុងសៀមរាប។ អ្វីដែលធ្វើឲ្យវត្តនេះប្លែកគឺដីក្រាលថ្មដ៏ល្អឥតខ្ចោះ និងផ្ទាំងគំនូរពិដាន និងជញ្ជាំងដែលត្រូវបានរក្សាទុកយ៉ាងល្អ។ ក្នុងសម័យខ្មែរក្រហម វត្តនេះត្រូវបានប្រែក្លាយជាការិយាល័យសន្តិសុខ, ពន្ធនាគារ និងវាលពិឃាត ហើយមានចេតិយរំលឹកវិញ្ញាណក្ខន្ធដល់អ្នកដែលបានបាត់បង់ជីវិត។','Wat Kesararam is located in the center of Siem Reap. What makes it unique is its perfectly paved grounds and the well-preserved, impressive ceiling and wall paintings. During the Khmer Rouge era, it was turned into a security office, prison, and killing field, with a memorial stupa dedicated to the victims.','https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEig5ytKKq1xjvdtzPQwjbGiYSUBOuQI85Bk0_sE2CZQ33Y7XME256h1ZuDmBT6KxbkDheGOYMCdP3Ztd6tJS5-eSj__3GGYBykQXYKWyb6ZEUqBKBvqWMCWqr5ysjY8sdJrPOesFtUUuaw/s1600/130328+(11)small.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL),

(24,2,'វត្តថ្មី','Wat Thmei','វត្តថ្មីត្រូវបានស្គាល់ថាជាវាលពិឃាដខេត្តសៀមរាបក្នុងសម័យ ប៉ុល ពត។ ការទៅទស្សនាវត្តថ្មីគឺជាការរំលឹកដ៏ក្រៀមក្រំពីអតីតកាល។ វត្តនេះបានទុកទូកញ្ចក់មួយដែលផ្ទុកអដ្ឋិធាតុរបស់ប្រជាជនដែលត្រូវបានរកឃើញដោយអ្នកស្រុកក្រោយរបបប្រល័យពូជសាសន៍។','Wat Thmei is known as the killing field of Siem Reap from the Pol Pot era. A visit here is a somber reminder of the past. The pagoda houses a glass stupa containing the remains of victims discovered by locals after the Khmer Rouge regime.','https://dynamic-media-cdn.tripadvisor.com/media/photo-o/0b/f4/6c/22/photo6jpg.jpg?w=1200&h=-1&s=1',NULL,NULL,NULL,NULL,NULL,NULL,NULL);

-- ============================================================
-- 4. TABLE: users
-- ============================================================

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `role` enum('admin','editor') NOT NULL DEFAULT 'editor',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users`
(`id`,`username`,`password`,`email`,`full_name`,`role`,`created_at`) VALUES
(1,'Admin PRMG','$2y$10$LEfdL0iG.Gh1E5KW/ww5OOPwlaRm9wrJ.t.d/XPIjZ8lK8upWg6Gu','adminprmg@gmail.com','Admin PRMG','admin','2025-09-11 06:46:47'),
(2,'User PRMG','$2y$10$Nq5tJSEIbEloBHslIIzOUe4loeMnI5.dzzk0HVMgje4ImaaeEygpW','user.prmg@gmail.com','User PRMG','editor','2025-09-14 21:49:31');

-- ============================================================
-- AUTO_INCREMENT
-- ============================================================

ALTER TABLE `language_strings`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT=87;

ALTER TABLE `provinces`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT=26;

ALTER TABLE `pagodas`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT=25;

ALTER TABLE `users`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT=8;

-- ============================================================
-- COMPLETE
-- ============================================================

COMMIT;
SET FOREIGN_KEY_CHECKS = 1;
