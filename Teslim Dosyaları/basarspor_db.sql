-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 02 Ara 2026, 15:44:25
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `basarspor_db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_bs_bookings`
--

CREATE TABLE `wp_bs_bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_code` varchar(32) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `guest_name` varchar(120) NOT NULL DEFAULT '',
  `guest_email` varchar(150) NOT NULL DEFAULT '',
  `guest_phone` varchar(40) NOT NULL DEFAULT '',
  `booking_type` varchar(40) NOT NULL DEFAULT 'pt_individual',
  `program_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `trainer_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `hall_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `room_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `booking_date` date DEFAULT NULL,
  `booking_time` varchar(20) NOT NULL DEFAULT '',
  `check_in_date` date DEFAULT NULL,
  `check_out_date` date DEFAULT NULL,
  `nights` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `guests_count` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `addons_json` longtext DEFAULT NULL,
  `cafe_order_json` longtext DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(25) NOT NULL DEFAULT 'confirmed',
  `notes` text DEFAULT NULL,
  `reminder_sent` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_bs_bookings`
--

INSERT INTO `wp_bs_bookings` (`id`, `booking_code`, `user_id`, `guest_name`, `guest_email`, `guest_phone`, `booking_type`, `program_id`, `trainer_id`, `hall_id`, `room_id`, `booking_date`, `booking_time`, `check_in_date`, `check_out_date`, `nights`, `guests_count`, `addons_json`, `cafe_order_json`, `total_price`, `status`, `notes`, `reminder_sent`, `created_at`, `updated_at`) VALUES
(1, 'BS-2026-KMB01', 2, 'İbrahim', 'ibrahimuz060@gmail.com', '0532 000 00 00', 'combo_stay_pt', 26, 22, 0, 35, '2026-11-26', '11:00', '2026-11-26', '2026-11-27', 1, 1, '{\"breakfast\":{\"label\":\"Organik Sporcu Kahvalt\\u0131s\\u0131\",\"price\":450},\"recovery_spa\":{\"label\":\"Recovery Sauna & Buz Banyosu\",\"price\":600}}', NULL, 15620.00, 'cancelled', 'Konaklama + Elite PT tek seferde kombine paket.', 1, '2026-11-25 13:02:36', '2026-12-01 19:08:45'),
(2, 'BS-2026-PT002', 2, 'İbrahim', 'ibrahimuz060@gmail.com', '0532 000 00 00', 'pt_individual', 0, 23, 0, 0, '2026-11-29', '17:00', NULL, NULL, 0, 1, NULL, NULL, 1700.00, 'cancelled', 'Reformer & Postür değerlendirme seansı.', 1, '2026-11-25 13:02:36', '2026-12-01 19:08:43'),
(4, 'BS-2026-S9BW1', 1, 'Admin', 'admin@basarspor.local', '', 'pt_individual', 0, 23, 32, 35, '2026-12-02', '11:00', '2026-12-02', '2026-12-03', 1, 1, '[]', '[]', 5600.00, 'cancelled', '', 1, '2026-12-01 19:07:20', '2026-12-01 19:07:57'),
(5, 'BS-2026-CHLLF', 2, 'İbrahim', 'ibrahimuz060@gmail.com', '', 'cafe_table', 0, 0, 0, 0, '2026-12-01', '10:30', NULL, NULL, 0, 1, '[]', '[]', 0.00, 'cancelled', 'Fit Kafe masa ve ön sipariş', 0, '2026-12-01 19:10:14', '2026-12-01 19:13:02');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_bs_events`
--

CREATE TABLE `wp_bs_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_type` varchar(40) NOT NULL DEFAULT 'pulse',
  `message` varchar(255) NOT NULL,
  `meta_json` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_bs_events`
--

INSERT INTO `wp_bs_events` (`id`, `event_type`, `message`, `meta_json`, `created_at`) VALUES
(1, 'seed', 'İbrahim için yaklaşan Konaklama + PT kombine rezervasyonu tanımlandı.', '[]', '2026-11-25 13:02:36'),
(4, 'collab_select', 'Üye / Misafir şu an bir slot inceliyor: 2026-11-26 09:30', '[]', '2026-11-25 13:56:33'),
(5, 'collab_select', 'Admin şu an bir slot inceliyor: 2026-12-02 09:30', '[]', '2026-12-01 19:07:16'),
(6, 'collab_select', 'Admin şu an bir slot inceliyor: 2026-12-02 11:00', '[]', '2026-12-01 19:07:16'),
(7, 'booking', 'Admin için Bireysel PT Randevusu oluşturuldu (BS-2026-S9BW1).', '[]', '2026-12-01 19:07:20'),
(8, 'cancel', 'BS-2026-S9BW1 numaralı rezervasyon iptal edildi; kontenjan yeniden açıldı.', '[]', '2026-12-01 19:07:57'),
(9, 'cancel', 'BS-2026-PT002 numaralı rezervasyon iptal edildi; kontenjan yeniden açıldı.', '[]', '2026-12-01 19:08:43'),
(10, 'cancel', 'BS-2026-KMB01 numaralı rezervasyon iptal edildi; kontenjan yeniden açıldı.', '[]', '2026-12-01 19:08:45'),
(11, 'booking', 'İbrahim için Fit Kafe Masa & Menü oluşturuldu (BS-2026-CHLLF).', '[]', '2026-12-01 19:10:14'),
(12, 'cancel', 'BS-2026-CHLLF numaralı rezervasyon iptal edildi; kontenjan yeniden açıldı.', '[]', '2026-12-01 19:10:27'),
(13, 'admin_status', 'BS-2026-CHLLF durumu \"İptal Edildi\" oldu.', '[]', '2026-12-01 19:12:55'),
(14, 'admin_status', 'BS-2026-CHLLF durumu \"Tamamlandı\" oldu.', '[]', '2026-12-01 19:12:59'),
(15, 'admin_status', 'BS-2026-CHLLF durumu \"İptal Edildi\" oldu.', '[]', '2026-12-01 19:13:00'),
(16, 'admin_status', 'BS-2026-CHLLF durumu \"Tamamlandı\" oldu.', '[]', '2026-12-01 19:13:01'),
(17, 'admin_status', 'BS-2026-CHLLF durumu \"İptal Edildi\" oldu.', '[]', '2026-12-01 19:13:02'),
(18, 'collab_select', 'Üye / Misafir şu an bir slot inceliyor: 2026-12-02 17:00', '[]', '2026-12-01 19:19:15');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_bs_notifications`
--

CREATE TABLE `wp_bs_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `type` varchar(40) NOT NULL DEFAULT 'info',
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_bs_notifications`
--

INSERT INTO `wp_bs_notifications` (`id`, `user_id`, `booking_id`, `type`, `title`, `message`, `is_read`, `created_at`) VALUES
(1, 2, 1, 'booking_created', 'Kombine Rezervasyon Onaylandı (BS-2026-KMB01)', 'Konaklama + Ders kombine paketiniz başarıyla oluşturuldu.', 1, '2026-11-25 13:02:36'),
(2, 2, 1, 'booking_reminder', 'Yaklaşan Randevu Hatırlatması (BS-2026-KMB01)', '24 saatten az kaldı: 26.11.2026 tarih ve 11:00 saatindeki Konaklama + Ders Kombine Paketi rezervasyonunuz sizi bekliyor. Hazırlıklarınızı tamamlayabilirsiniz.', 1, '2026-11-25 13:02:36'),
(5, 2, 2, 'booking_reminder', 'Yaklaşan Randevu Hatırlatması (BS-2026-PT002)', 'Yaklaşan randevunuz: 29.11.2026 tarih ve 17:00 saatindeki Bireysel PT Antrenmanı rezervasyonunuz sizi bekliyor. Hazırlıklarınızı tamamlayabilirsiniz.', 1, '2026-11-28 03:44:16'),
(6, 1, 4, 'booking_created', 'Randevunuz Onaylandı (BS-2026-S9BW1)', 'Bireysel PT Randevusu kaydınız (02.12.2026 11:00) başarıyla oluşturuldu. Toplam tutar: ₺5.600', 1, '2026-12-01 19:07:20'),
(7, 1, 4, 'booking_reminder', 'Yaklaşan Randevu Hatırlatması (BS-2026-S9BW1)', '24 saatten az kaldı: 02.12.2026 tarih ve 11:00 saatindeki Bireysel PT Antrenmanı rezervasyonunuz sizi bekliyor. Hazırlıklarınızı tamamlayabilirsiniz.', 1, '2026-12-01 19:07:20'),
(8, 1, 4, 'booking_cancelled', 'Randevu İptal Bildirimi (BS-2026-S9BW1)', 'BS-2026-S9BW1 numaralı rezervasyonunuz talebiniz üzerine iptal edildi. Dilediğiniz zaman yeni bir tarih seçebilirsiniz.', 1, '2026-12-01 19:07:57'),
(9, 2, 2, 'booking_cancelled', 'Randevu İptal Bildirimi (BS-2026-PT002)', 'BS-2026-PT002 numaralı rezervasyonunuz talebiniz üzerine iptal edildi. Dilediğiniz zaman yeni bir tarih seçebilirsiniz.', 1, '2026-12-01 19:08:43'),
(10, 2, 1, 'booking_cancelled', 'Randevu İptal Bildirimi (BS-2026-KMB01)', 'BS-2026-KMB01 numaralı rezervasyonunuz talebiniz üzerine iptal edildi. Dilediğiniz zaman yeni bir tarih seçebilirsiniz.', 1, '2026-12-01 19:08:45'),
(11, 2, 5, 'booking_created', 'Randevunuz Onaylandı (BS-2026-CHLLF)', 'Fit Kafe Masa & Menü kaydınız (01.12.2026 10:30) başarıyla oluşturuldu. Toplam tutar: ₺0', 1, '2026-12-01 19:10:14'),
(12, 2, 5, 'booking_cancelled', 'Randevu İptal Bildirimi (BS-2026-CHLLF)', 'BS-2026-CHLLF numaralı rezervasyonunuz talebiniz üzerine iptal edildi. Dilediğiniz zaman yeni bir tarih seçebilirsiniz.', 1, '2026-12-01 19:10:27'),
(13, 2, 5, 'booking_cancelled', 'Rezervasyon Durumu Güncellendi (BS-2026-CHLLF)', 'Yönetim tarafından BS-2026-CHLLF numaralı rezervasyonunuzun durumu \"İptal Edildi\" olarak güncellendi.', 1, '2026-12-01 19:12:55'),
(14, 2, 5, 'booking_confirmed', 'Rezervasyon Durumu Güncellendi (BS-2026-CHLLF)', 'Yönetim tarafından BS-2026-CHLLF numaralı rezervasyonunuzun durumu \"Tamamlandı\" olarak güncellendi.', 1, '2026-12-01 19:12:59'),
(15, 2, 5, 'booking_cancelled', 'Rezervasyon Durumu Güncellendi (BS-2026-CHLLF)', 'Yönetim tarafından BS-2026-CHLLF numaralı rezervasyonunuzun durumu \"İptal Edildi\" olarak güncellendi.', 1, '2026-12-01 19:13:00'),
(16, 2, 5, 'booking_confirmed', 'Rezervasyon Durumu Güncellendi (BS-2026-CHLLF)', 'Yönetim tarafından BS-2026-CHLLF numaralı rezervasyonunuzun durumu \"Tamamlandı\" olarak güncellendi.', 1, '2026-12-01 19:13:01'),
(17, 2, 5, 'booking_cancelled', 'Rezervasyon Durumu Güncellendi (BS-2026-CHLLF)', 'Yönetim tarafından BS-2026-CHLLF numaralı rezervasyonunuzun durumu \"İptal Edildi\" olarak güncellendi.', 1, '2026-12-01 19:13:02');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_bs_presence`
--

CREATE TABLE `wp_bs_presence` (
  `session_key` varchar(64) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `user_label` varchar(80) NOT NULL DEFAULT 'Ziyaretçi',
  `current_page` varchar(120) NOT NULL DEFAULT '/',
  `locked_slot` varchar(120) NOT NULL DEFAULT '',
  `heartbeat_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_bs_presence`
--

INSERT INTO `wp_bs_presence` (`session_key`, `user_id`, `user_label`, `current_page`, `locked_slot`, `heartbeat_at`) VALUES
('bs_tb20ksfciq', 2, 'İbrahim', '/BasarSpor/', '', '2026-12-02 17:41:13');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_bs_telemetry`
--

CREATE TABLE `wp_bs_telemetry` (
  `id` int(10) UNSIGNED NOT NULL,
  `gym_occupancy_pct` int(10) UNSIGNED NOT NULL DEFAULT 48,
  `gym_active_members` int(10) UNSIGNED NOT NULL DEFAULT 34,
  `gym_capacity` int(10) UNSIGNED NOT NULL DEFAULT 70,
  `cafe_free_tables` int(10) UNSIGNED NOT NULL DEFAULT 9,
  `cafe_total_tables` int(10) UNSIGNED NOT NULL DEFAULT 14,
  `parking_free_spots` int(10) UNSIGNED NOT NULL DEFAULT 28,
  `parking_total_spots` int(10) UNSIGNED NOT NULL DEFAULT 45,
  `rooms_available` int(10) UNSIGNED NOT NULL DEFAULT 8,
  `rooms_total` int(10) UNSIGNED NOT NULL DEFAULT 12,
  `active_trainers` int(10) UNSIGNED NOT NULL DEFAULT 4,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_bs_telemetry`
--

INSERT INTO `wp_bs_telemetry` (`id`, `gym_occupancy_pct`, `gym_active_members`, `gym_capacity`, `cafe_free_tables`, `cafe_total_tables`, `parking_free_spots`, `parking_total_spots`, `rooms_available`, `rooms_total`, `active_trainers`, `updated_at`) VALUES
(1, 46, 32, 70, 9, 14, 27, 45, 9, 12, 4, '2026-11-25 13:01:42');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_commentmeta`
--

CREATE TABLE `wp_commentmeta` (
  `meta_id` bigint(20) UNSIGNED NOT NULL,
  `comment_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_comments`
--

CREATE TABLE `wp_comments` (
  `comment_ID` bigint(20) UNSIGNED NOT NULL,
  `comment_post_ID` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `comment_author` tinytext NOT NULL,
  `comment_author_email` varchar(100) NOT NULL DEFAULT '',
  `comment_author_url` varchar(200) NOT NULL DEFAULT '',
  `comment_author_IP` varchar(100) NOT NULL DEFAULT '',
  `comment_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `comment_date_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `comment_content` text NOT NULL,
  `comment_karma` int(11) NOT NULL DEFAULT 0,
  `comment_approved` varchar(20) NOT NULL DEFAULT '1',
  `comment_agent` varchar(255) NOT NULL DEFAULT '',
  `comment_type` varchar(20) NOT NULL DEFAULT 'comment',
  `comment_parent` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_comments`
--

INSERT INTO `wp_comments` (`comment_ID`, `comment_post_ID`, `comment_author`, `comment_author_email`, `comment_author_url`, `comment_author_IP`, `comment_date`, `comment_date_gmt`, `comment_content`, `comment_karma`, `comment_approved`, `comment_agent`, `comment_type`, `comment_parent`, `user_id`) VALUES
(1, 1, 'Bir WordPress yorumcusu', 'wapuu@wordpress.example', 'https://tr.wordpress.org/', '', '2026-11-25 13:01:32', '2026-11-25 10:01:32', 'Merhaba, bu bir yorumdur.\nYorum yönetimine başlamak, düzenlemek ve silmek için lütfen Başlangıç ekranındaki yorumlar bölümüne gidin.\nYorumcuların avatarları <a href=\"https://gravatar.com/\">Gravatar</a> üzerinden alınır.', 0, 'post-trashed', '', 'comment', 0, 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_links`
--

CREATE TABLE `wp_links` (
  `link_id` bigint(20) UNSIGNED NOT NULL,
  `link_url` varchar(255) NOT NULL DEFAULT '',
  `link_name` varchar(255) NOT NULL DEFAULT '',
  `link_image` varchar(255) NOT NULL DEFAULT '',
  `link_target` varchar(25) NOT NULL DEFAULT '',
  `link_description` varchar(255) NOT NULL DEFAULT '',
  `link_visible` varchar(20) NOT NULL DEFAULT 'Y',
  `link_owner` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `link_rating` int(11) NOT NULL DEFAULT 0,
  `link_updated` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `link_rel` varchar(255) NOT NULL DEFAULT '',
  `link_notes` mediumtext NOT NULL,
  `link_rss` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_options`
--

CREATE TABLE `wp_options` (
  `option_id` bigint(20) UNSIGNED NOT NULL,
  `option_name` varchar(191) NOT NULL DEFAULT '',
  `option_value` longtext NOT NULL,
  `autoload` varchar(20) NOT NULL DEFAULT 'yes'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_options`
--

INSERT INTO `wp_options` (`option_id`, `option_name`, `option_value`, `autoload`) VALUES
(1, 'cron', 'a:11:{i:1796223129;a:1:{s:24:\"bs_hourly_reminder_check\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1796223697;a:1:{s:34:\"wp_privacy_delete_old_export_files\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1796252491;a:1:{s:16:\"wp_version_check\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1796254291;a:1:{s:17:\"wp_update_plugins\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1796256091;a:1:{s:16:\"wp_update_themes\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1796256558;a:1:{s:21:\"wp_update_user_counts\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1796292097;a:3:{s:30:\"wp_site_health_scheduled_check\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"weekly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:604800;}}s:32:\"recovery_mode_clean_expired_keys\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}s:41:\"wp_privacy_personal_data_cleanup_requests\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1796299622;a:2:{s:19:\"wp_scheduled_delete\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}s:25:\"delete_expired_transients\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1796299895;a:1:{s:30:\"wp_scheduled_auto_draft_delete\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1796814097;a:1:{s:30:\"wp_delete_temp_updater_backups\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"weekly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:604800;}}}s:7:\"version\";i:2;}', 'on'),
(2, 'siteurl', 'http://localhost/BasarSpor', 'on'),
(3, 'home', 'http://localhost/BasarSpor', 'on'),
(4, 'blogname', 'Başar Spor', 'on'),
(5, 'blogdescription', 'Koyu Lüks Fitness, PT Stüdyo, Konaklama Katı ve Fit Kafe', 'on'),
(6, 'users_can_register', '1', 'on'),
(7, 'admin_email', 'admin@basarspor.local', 'on'),
(8, 'start_of_week', '1', 'on'),
(9, 'use_balanceTags', '0', 'on'),
(10, 'use_smilies', '1', 'on'),
(11, 'require_name_email', '1', 'on'),
(12, 'comments_notify', '1', 'on'),
(13, 'posts_per_rss', '10', 'on'),
(14, 'rss_use_excerpt', '0', 'on'),
(15, 'mailserver_url', 'mail.example.com', 'on'),
(16, 'mailserver_login', 'login@example.com', 'on'),
(17, 'mailserver_pass', '', 'on'),
(18, 'mailserver_port', '110', 'on'),
(19, 'default_category', '1', 'on'),
(20, 'default_comment_status', 'open', 'on'),
(21, 'default_ping_status', 'open', 'on'),
(22, 'default_pingback_flag', '1', 'on'),
(23, 'posts_per_page', '10', 'on'),
(24, 'date_format', 'd.m.Y', 'on'),
(25, 'time_format', 'H:i', 'on'),
(26, 'links_updated_date_format', 'j F Y H:i', 'on'),
(27, 'comment_moderation', '0', 'on'),
(28, 'moderation_notify', '1', 'on'),
(29, 'permalink_structure', '/%postname%/', 'on'),
(30, 'rewrite_rules', 'a:206:{s:11:\"antrenor/?$\";s:30:\"index.php?post_type=bs_trainer\";s:41:\"antrenor/feed/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?post_type=bs_trainer&feed=$matches[1]\";s:36:\"antrenor/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?post_type=bs_trainer&feed=$matches[1]\";s:28:\"antrenor/page/([0-9]{1,})/?$\";s:48:\"index.php?post_type=bs_trainer&paged=$matches[1]\";s:10:\"program/?$\";s:30:\"index.php?post_type=bs_program\";s:40:\"program/feed/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?post_type=bs_program&feed=$matches[1]\";s:35:\"program/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?post_type=bs_program&feed=$matches[1]\";s:27:\"program/page/([0-9]{1,})/?$\";s:48:\"index.php?post_type=bs_program&paged=$matches[1]\";s:8:\"salon/?$\";s:27:\"index.php?post_type=bs_hall\";s:38:\"salon/feed/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=bs_hall&feed=$matches[1]\";s:33:\"salon/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=bs_hall&feed=$matches[1]\";s:25:\"salon/page/([0-9]{1,})/?$\";s:45:\"index.php?post_type=bs_hall&paged=$matches[1]\";s:18:\"konaklama-odasi/?$\";s:27:\"index.php?post_type=bs_room\";s:48:\"konaklama-odasi/feed/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=bs_room&feed=$matches[1]\";s:43:\"konaklama-odasi/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=bs_room&feed=$matches[1]\";s:35:\"konaklama-odasi/page/([0-9]{1,})/?$\";s:45:\"index.php?post_type=bs_room&paged=$matches[1]\";s:11:\"^wp-json/?$\";s:22:\"index.php?rest_route=/\";s:14:\"^wp-json/(.*)?\";s:33:\"index.php?rest_route=/$matches[1]\";s:21:\"^index.php/wp-json/?$\";s:22:\"index.php?rest_route=/\";s:24:\"^index.php/wp-json/(.*)?\";s:33:\"index.php?rest_route=/$matches[1]\";s:17:\"^wp-sitemap\\.xml$\";s:23:\"index.php?sitemap=index\";s:17:\"^wp-sitemap\\.xsl$\";s:36:\"index.php?sitemap-stylesheet=sitemap\";s:23:\"^wp-sitemap-index\\.xsl$\";s:34:\"index.php?sitemap-stylesheet=index\";s:48:\"^wp-sitemap-([a-z]+?)-([a-z\\d_-]+?)-(\\d+?)\\.xml$\";s:75:\"index.php?sitemap=$matches[1]&sitemap-subtype=$matches[2]&paged=$matches[3]\";s:34:\"^wp-sitemap-([a-z]+?)-(\\d+?)\\.xml$\";s:47:\"index.php?sitemap=$matches[1]&paged=$matches[2]\";s:47:\"category/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=$matches[1]&feed=$matches[2]\";s:42:\"category/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=$matches[1]&feed=$matches[2]\";s:23:\"category/(.+?)/embed/?$\";s:46:\"index.php?category_name=$matches[1]&embed=true\";s:35:\"category/(.+?)/page/?([0-9]{1,})/?$\";s:53:\"index.php?category_name=$matches[1]&paged=$matches[2]\";s:17:\"category/(.+?)/?$\";s:35:\"index.php?category_name=$matches[1]\";s:44:\"tag/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=$matches[1]&feed=$matches[2]\";s:39:\"tag/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=$matches[1]&feed=$matches[2]\";s:20:\"tag/([^/]+)/embed/?$\";s:36:\"index.php?tag=$matches[1]&embed=true\";s:32:\"tag/([^/]+)/page/?([0-9]{1,})/?$\";s:43:\"index.php?tag=$matches[1]&paged=$matches[2]\";s:14:\"tag/([^/]+)/?$\";s:25:\"index.php?tag=$matches[1]\";s:45:\"type/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=$matches[1]&feed=$matches[2]\";s:40:\"type/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=$matches[1]&feed=$matches[2]\";s:21:\"type/([^/]+)/embed/?$\";s:44:\"index.php?post_format=$matches[1]&embed=true\";s:33:\"type/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?post_format=$matches[1]&paged=$matches[2]\";s:15:\"type/([^/]+)/?$\";s:33:\"index.php?post_format=$matches[1]\";s:36:\"antrenor/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:46:\"antrenor/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:66:\"antrenor/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:61:\"antrenor/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:61:\"antrenor/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:42:\"antrenor/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:25:\"antrenor/([^/]+)/embed/?$\";s:43:\"index.php?bs_trainer=$matches[1]&embed=true\";s:29:\"antrenor/([^/]+)/trackback/?$\";s:37:\"index.php?bs_trainer=$matches[1]&tb=1\";s:49:\"antrenor/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?bs_trainer=$matches[1]&feed=$matches[2]\";s:44:\"antrenor/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?bs_trainer=$matches[1]&feed=$matches[2]\";s:37:\"antrenor/([^/]+)/page/?([0-9]{1,})/?$\";s:50:\"index.php?bs_trainer=$matches[1]&paged=$matches[2]\";s:44:\"antrenor/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?bs_trainer=$matches[1]&cpage=$matches[2]\";s:33:\"antrenor/([^/]+)(?:/([0-9]+))?/?$\";s:49:\"index.php?bs_trainer=$matches[1]&page=$matches[2]\";s:25:\"antrenor/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:35:\"antrenor/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:55:\"antrenor/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:50:\"antrenor/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:50:\"antrenor/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:31:\"antrenor/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:35:\"program/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:45:\"program/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:65:\"program/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:60:\"program/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:60:\"program/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:41:\"program/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:24:\"program/([^/]+)/embed/?$\";s:43:\"index.php?bs_program=$matches[1]&embed=true\";s:28:\"program/([^/]+)/trackback/?$\";s:37:\"index.php?bs_program=$matches[1]&tb=1\";s:48:\"program/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?bs_program=$matches[1]&feed=$matches[2]\";s:43:\"program/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?bs_program=$matches[1]&feed=$matches[2]\";s:36:\"program/([^/]+)/page/?([0-9]{1,})/?$\";s:50:\"index.php?bs_program=$matches[1]&paged=$matches[2]\";s:43:\"program/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?bs_program=$matches[1]&cpage=$matches[2]\";s:32:\"program/([^/]+)(?:/([0-9]+))?/?$\";s:49:\"index.php?bs_program=$matches[1]&page=$matches[2]\";s:24:\"program/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:34:\"program/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:54:\"program/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:49:\"program/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:49:\"program/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:30:\"program/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:55:\"antrenman-turu/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:54:\"index.php?bs_program_type=$matches[1]&feed=$matches[2]\";s:50:\"antrenman-turu/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:54:\"index.php?bs_program_type=$matches[1]&feed=$matches[2]\";s:31:\"antrenman-turu/([^/]+)/embed/?$\";s:48:\"index.php?bs_program_type=$matches[1]&embed=true\";s:43:\"antrenman-turu/([^/]+)/page/?([0-9]{1,})/?$\";s:55:\"index.php?bs_program_type=$matches[1]&paged=$matches[2]\";s:25:\"antrenman-turu/([^/]+)/?$\";s:37:\"index.php?bs_program_type=$matches[1]\";s:33:\"salon/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:43:\"salon/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:63:\"salon/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:58:\"salon/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:58:\"salon/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:39:\"salon/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:22:\"salon/([^/]+)/embed/?$\";s:40:\"index.php?bs_hall=$matches[1]&embed=true\";s:26:\"salon/([^/]+)/trackback/?$\";s:34:\"index.php?bs_hall=$matches[1]&tb=1\";s:46:\"salon/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?bs_hall=$matches[1]&feed=$matches[2]\";s:41:\"salon/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?bs_hall=$matches[1]&feed=$matches[2]\";s:34:\"salon/([^/]+)/page/?([0-9]{1,})/?$\";s:47:\"index.php?bs_hall=$matches[1]&paged=$matches[2]\";s:41:\"salon/([^/]+)/comment-page-([0-9]{1,})/?$\";s:47:\"index.php?bs_hall=$matches[1]&cpage=$matches[2]\";s:30:\"salon/([^/]+)(?:/([0-9]+))?/?$\";s:46:\"index.php?bs_hall=$matches[1]&page=$matches[2]\";s:22:\"salon/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:32:\"salon/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:52:\"salon/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:47:\"salon/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:47:\"salon/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:28:\"salon/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:43:\"konaklama-odasi/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:53:\"konaklama-odasi/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:73:\"konaklama-odasi/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:68:\"konaklama-odasi/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:68:\"konaklama-odasi/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:49:\"konaklama-odasi/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:32:\"konaklama-odasi/([^/]+)/embed/?$\";s:40:\"index.php?bs_room=$matches[1]&embed=true\";s:36:\"konaklama-odasi/([^/]+)/trackback/?$\";s:34:\"index.php?bs_room=$matches[1]&tb=1\";s:56:\"konaklama-odasi/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?bs_room=$matches[1]&feed=$matches[2]\";s:51:\"konaklama-odasi/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?bs_room=$matches[1]&feed=$matches[2]\";s:44:\"konaklama-odasi/([^/]+)/page/?([0-9]{1,})/?$\";s:47:\"index.php?bs_room=$matches[1]&paged=$matches[2]\";s:51:\"konaklama-odasi/([^/]+)/comment-page-([0-9]{1,})/?$\";s:47:\"index.php?bs_room=$matches[1]&cpage=$matches[2]\";s:40:\"konaklama-odasi/([^/]+)(?:/([0-9]+))?/?$\";s:46:\"index.php?bs_room=$matches[1]&page=$matches[2]\";s:32:\"konaklama-odasi/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:42:\"konaklama-odasi/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:62:\"konaklama-odasi/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:57:\"konaklama-odasi/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:57:\"konaklama-odasi/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:38:\"konaklama-odasi/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:39:\"bs_facility/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:49:\"bs_facility/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:69:\"bs_facility/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:64:\"bs_facility/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:64:\"bs_facility/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:45:\"bs_facility/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:28:\"bs_facility/([^/]+)/embed/?$\";s:44:\"index.php?bs_facility=$matches[1]&embed=true\";s:32:\"bs_facility/([^/]+)/trackback/?$\";s:38:\"index.php?bs_facility=$matches[1]&tb=1\";s:40:\"bs_facility/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?bs_facility=$matches[1]&paged=$matches[2]\";s:47:\"bs_facility/([^/]+)/comment-page-([0-9]{1,})/?$\";s:51:\"index.php?bs_facility=$matches[1]&cpage=$matches[2]\";s:36:\"bs_facility/([^/]+)(?:/([0-9]+))?/?$\";s:50:\"index.php?bs_facility=$matches[1]&page=$matches[2]\";s:28:\"bs_facility/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:38:\"bs_facility/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:58:\"bs_facility/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:53:\"bs_facility/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:53:\"bs_facility/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:34:\"bs_facility/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:48:\".*wp-(atom|rdf|rss|rss2|feed|commentsrss2)\\.php$\";s:18:\"index.php?feed=old\";s:20:\".*wp-app\\.php(/.*)?$\";s:19:\"index.php?error=403\";s:18:\".*wp-register.php$\";s:23:\"index.php?register=true\";s:32:\"feed/(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=$matches[1]\";s:27:\"(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=$matches[1]\";s:8:\"embed/?$\";s:21:\"index.php?&embed=true\";s:20:\"page/?([0-9]{1,})/?$\";s:28:\"index.php?&paged=$matches[1]\";s:27:\"comment-page-([0-9]{1,})/?$\";s:39:\"index.php?&page_id=13&cpage=$matches[1]\";s:41:\"comments/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=$matches[1]&withcomments=1\";s:36:\"comments/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=$matches[1]&withcomments=1\";s:17:\"comments/embed/?$\";s:21:\"index.php?&embed=true\";s:44:\"search/(.+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=$matches[1]&feed=$matches[2]\";s:39:\"search/(.+)/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=$matches[1]&feed=$matches[2]\";s:20:\"search/(.+)/embed/?$\";s:34:\"index.php?s=$matches[1]&embed=true\";s:32:\"search/(.+)/page/?([0-9]{1,})/?$\";s:41:\"index.php?s=$matches[1]&paged=$matches[2]\";s:14:\"search/(.+)/?$\";s:23:\"index.php?s=$matches[1]\";s:47:\"author/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=$matches[1]&feed=$matches[2]\";s:42:\"author/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=$matches[1]&feed=$matches[2]\";s:23:\"author/([^/]+)/embed/?$\";s:44:\"index.php?author_name=$matches[1]&embed=true\";s:35:\"author/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?author_name=$matches[1]&paged=$matches[2]\";s:17:\"author/([^/]+)/?$\";s:33:\"index.php?author_name=$matches[1]\";s:69:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&feed=$matches[4]\";s:64:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&feed=$matches[4]\";s:45:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/embed/?$\";s:74:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&embed=true\";s:57:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:81:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&paged=$matches[4]\";s:39:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/?$\";s:63:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]\";s:56:\"([0-9]{4})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=$matches[1]&monthnum=$matches[2]&feed=$matches[3]\";s:51:\"([0-9]{4})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=$matches[1]&monthnum=$matches[2]&feed=$matches[3]\";s:32:\"([0-9]{4})/([0-9]{1,2})/embed/?$\";s:58:\"index.php?year=$matches[1]&monthnum=$matches[2]&embed=true\";s:44:\"([0-9]{4})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:65:\"index.php?year=$matches[1]&monthnum=$matches[2]&paged=$matches[3]\";s:26:\"([0-9]{4})/([0-9]{1,2})/?$\";s:47:\"index.php?year=$matches[1]&monthnum=$matches[2]\";s:43:\"([0-9]{4})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=$matches[1]&feed=$matches[2]\";s:38:\"([0-9]{4})/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=$matches[1]&feed=$matches[2]\";s:19:\"([0-9]{4})/embed/?$\";s:37:\"index.php?year=$matches[1]&embed=true\";s:31:\"([0-9]{4})/page/?([0-9]{1,})/?$\";s:44:\"index.php?year=$matches[1]&paged=$matches[2]\";s:13:\"([0-9]{4})/?$\";s:26:\"index.php?year=$matches[1]\";s:27:\".?.+?/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\".?.+?/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\".?.+?/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\".?.+?/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:16:\"(.?.+?)/embed/?$\";s:41:\"index.php?pagename=$matches[1]&embed=true\";s:20:\"(.?.+?)/trackback/?$\";s:35:\"index.php?pagename=$matches[1]&tb=1\";s:40:\"(.?.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=$matches[1]&feed=$matches[2]\";s:35:\"(.?.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=$matches[1]&feed=$matches[2]\";s:28:\"(.?.+?)/page/?([0-9]{1,})/?$\";s:48:\"index.php?pagename=$matches[1]&paged=$matches[2]\";s:35:\"(.?.+?)/comment-page-([0-9]{1,})/?$\";s:48:\"index.php?pagename=$matches[1]&cpage=$matches[2]\";s:24:\"(.?.+?)(?:/([0-9]+))?/?$\";s:47:\"index.php?pagename=$matches[1]&page=$matches[2]\";s:27:\"[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\"[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\"[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\"[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:16:\"([^/]+)/embed/?$\";s:37:\"index.php?name=$matches[1]&embed=true\";s:20:\"([^/]+)/trackback/?$\";s:31:\"index.php?name=$matches[1]&tb=1\";s:40:\"([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?name=$matches[1]&feed=$matches[2]\";s:35:\"([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?name=$matches[1]&feed=$matches[2]\";s:28:\"([^/]+)/page/?([0-9]{1,})/?$\";s:44:\"index.php?name=$matches[1]&paged=$matches[2]\";s:35:\"([^/]+)/comment-page-([0-9]{1,})/?$\";s:44:\"index.php?name=$matches[1]&cpage=$matches[2]\";s:24:\"([^/]+)(?:/([0-9]+))?/?$\";s:43:\"index.php?name=$matches[1]&page=$matches[2]\";s:16:\"[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:26:\"[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:46:\"[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:41:\"[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:41:\"[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:22:\"[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";}', 'on'),
(31, 'hack_file', '0', 'on'),
(32, 'blog_charset', 'UTF-8', 'on'),
(33, 'moderation_keys', '', 'off'),
(34, 'active_plugins', 'a:1:{i:0;s:35:\"basar-spor-core/basar-spor-core.php\";}', 'on'),
(35, 'category_base', '', 'on'),
(36, 'ping_sites', 'https://rpc.pingomatic.com/', 'on'),
(37, 'comment_max_links', '2', 'on'),
(38, 'gmt_offset', '3', 'on'),
(39, 'default_email_category', '1', 'on'),
(40, 'recently_edited', '', 'off'),
(41, 'template', 'basar-spor', 'on'),
(42, 'stylesheet', 'basar-spor', 'on'),
(43, 'comment_registration', '0', 'on'),
(44, 'html_type', 'text/html', 'on'),
(45, 'use_trackback', '0', 'on'),
(46, 'default_role', 'subscriber', 'on'),
(47, 'db_version', '61833', 'on'),
(48, 'uploads_use_yearmonth_folders', '1', 'on'),
(49, 'upload_path', '', 'on'),
(50, 'blog_public', '1', 'on'),
(51, 'default_link_category', '2', 'on'),
(52, 'show_on_front', 'page', 'on'),
(53, 'tag_base', '', 'on'),
(54, 'show_avatars', '1', 'on'),
(55, 'avatar_rating', 'G', 'on'),
(56, 'upload_url_path', '', 'on'),
(57, 'thumbnail_size_w', '150', 'on'),
(58, 'thumbnail_size_h', '150', 'on'),
(59, 'thumbnail_crop', '1', 'on'),
(60, 'medium_size_w', '300', 'on'),
(61, 'medium_size_h', '300', 'on'),
(62, 'avatar_default', 'mystery', 'on'),
(63, 'large_size_w', '1024', 'on'),
(64, 'large_size_h', '1024', 'on'),
(65, 'image_default_link_type', 'none', 'on'),
(66, 'image_default_size', '', 'on'),
(67, 'image_default_align', '', 'on'),
(68, 'close_comments_for_old_posts', '0', 'on'),
(69, 'close_comments_days_old', '14', 'on'),
(70, 'thread_comments', '1', 'on'),
(71, 'thread_comments_depth', '5', 'on'),
(72, 'page_comments', '0', 'on'),
(73, 'comments_per_page', '50', 'on'),
(74, 'default_comments_page', 'newest', 'on'),
(75, 'comment_order', 'asc', 'on'),
(76, 'sticky_posts', 'a:0:{}', 'on'),
(77, 'widget_categories', 'a:2:{i:1;a:0:{}s:12:\"_multiwidget\";i:1;}', 'auto'),
(78, 'widget_text', 'a:2:{i:1;a:0:{}s:12:\"_multiwidget\";i:1;}', 'auto'),
(79, 'widget_rss', 'a:2:{i:1;a:0:{}s:12:\"_multiwidget\";i:1;}', 'auto'),
(80, 'uninstall_plugins', 'a:0:{}', 'off'),
(81, 'timezone_string', 'Europe/Istanbul', 'on'),
(82, 'page_for_posts', '0', 'on'),
(83, 'page_on_front', '13', 'on'),
(84, 'default_post_format', '0', 'on'),
(85, 'link_manager_enabled', '0', 'on'),
(86, 'finished_splitting_shared_terms', '1', 'on'),
(87, 'site_icon', '0', 'on'),
(88, 'medium_large_size_w', '768', 'on'),
(89, 'medium_large_size_h', '0', 'on'),
(90, 'wp_page_for_privacy_policy', '3', 'on'),
(91, 'show_comments_cookies_opt_in', '1', 'on'),
(92, 'admin_email_lifespan', '1811152891', 'on'),
(93, 'disallowed_keys', '', 'off'),
(94, 'comment_previously_approved', '1', 'on'),
(95, 'auto_plugin_theme_update_emails', 'a:0:{}', 'off'),
(96, 'auto_update_core_dev', 'enabled', 'on'),
(97, 'auto_update_core_minor', 'enabled', 'on'),
(98, 'auto_update_core_major', 'enabled', 'on'),
(99, 'wp_force_deactivated_plugins', 'a:0:{}', 'on'),
(100, 'wp_attachment_pages_enabled', '0', 'on'),
(101, 'wp_notes_notify', '1', 'on'),
(102, 'initial_db_version', '61833', 'on'),
(103, 'wp_user_roles', 'a:5:{s:13:\"administrator\";a:2:{s:4:\"name\";s:13:\"Administrator\";s:12:\"capabilities\";a:61:{s:13:\"switch_themes\";b:1;s:11:\"edit_themes\";b:1;s:16:\"activate_plugins\";b:1;s:12:\"edit_plugins\";b:1;s:10:\"edit_users\";b:1;s:10:\"edit_files\";b:1;s:14:\"manage_options\";b:1;s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:6:\"import\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:8:\"level_10\";b:1;s:7:\"level_9\";b:1;s:7:\"level_8\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;s:12:\"delete_users\";b:1;s:12:\"create_users\";b:1;s:17:\"unfiltered_upload\";b:1;s:14:\"edit_dashboard\";b:1;s:14:\"update_plugins\";b:1;s:14:\"delete_plugins\";b:1;s:15:\"install_plugins\";b:1;s:13:\"update_themes\";b:1;s:14:\"install_themes\";b:1;s:11:\"update_core\";b:1;s:10:\"list_users\";b:1;s:12:\"remove_users\";b:1;s:13:\"promote_users\";b:1;s:18:\"edit_theme_options\";b:1;s:13:\"delete_themes\";b:1;s:6:\"export\";b:1;}}s:6:\"editor\";a:2:{s:4:\"name\";s:6:\"Editor\";s:12:\"capabilities\";a:34:{s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;}}s:6:\"author\";a:2:{s:4:\"name\";s:6:\"Author\";s:12:\"capabilities\";a:10:{s:12:\"upload_files\";b:1;s:10:\"edit_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;s:22:\"delete_published_posts\";b:1;}}s:11:\"contributor\";a:2:{s:4:\"name\";s:11:\"Contributor\";s:12:\"capabilities\";a:5:{s:10:\"edit_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;}}s:10:\"subscriber\";a:2:{s:4:\"name\";s:10:\"Subscriber\";s:12:\"capabilities\";a:2:{s:4:\"read\";b:1;s:7:\"level_0\";b:1;}}}', 'on'),
(104, 'fresh_site', '0', 'off'),
(105, 'WPLANG', 'tr_TR', 'auto'),
(106, 'user_count', '2', 'off'),
(107, 'widget_block', 'a:6:{i:2;a:1:{s:7:\"content\";s:19:\"<!-- wp:search /-->\";}i:3;a:1:{s:7:\"content\";s:154:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Son Yazılar</h2><!-- /wp:heading --><!-- wp:latest-posts /--></div><!-- /wp:group -->\";}i:4;a:1:{s:7:\"content\";s:224:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Son yorumlar</h2><!-- /wp:heading --><!-- wp:latest-comments {\"displayAvatar\":false,\"displayDate\":false,\"displayExcerpt\":false} /--></div><!-- /wp:group -->\";}i:5;a:1:{s:7:\"content\";s:147:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Arşivler</h2><!-- /wp:heading --><!-- wp:archives /--></div><!-- /wp:group -->\";}i:6;a:1:{s:7:\"content\";s:151:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Kategoriler</h2><!-- /wp:heading --><!-- wp:categories /--></div><!-- /wp:group -->\";}s:12:\"_multiwidget\";i:1;}', 'auto'),
(108, 'sidebars_widgets', 'a:2:{s:19:\"wp_inactive_widgets\";a:5:{i:0;s:7:\"block-2\";i:1;s:7:\"block-3\";i:2;s:7:\"block-4\";i:3;s:7:\"block-5\";i:4;s:7:\"block-6\";}s:13:\"array_version\";i:3;}', 'auto'),
(109, 'widget_pages', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto'),
(110, 'widget_calendar', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto'),
(111, 'widget_archives', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto'),
(112, 'widget_media_audio', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto'),
(113, 'widget_media_image', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto'),
(114, 'widget_media_gallery', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto'),
(115, 'widget_media_video', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto'),
(116, 'widget_meta', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto'),
(117, 'widget_search', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto'),
(118, 'widget_recent-posts', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto'),
(119, 'widget_recent-comments', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto'),
(120, 'widget_tag_cloud', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto'),
(121, 'widget_nav_menu', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto'),
(122, 'widget_custom_html', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'auto');
INSERT INTO `wp_options` (`option_id`, `option_name`, `option_value`, `autoload`) VALUES
(123, '_transient_wp_core_block_css_files', 'a:2:{s:7:\"version\";s:5:\"7.1.3\";s:5:\"files\";a:624:{i:0;s:31:\"accordion-heading/style-rtl.css\";i:1;s:35:\"accordion-heading/style-rtl.min.css\";i:2;s:27:\"accordion-heading/style.css\";i:3;s:31:\"accordion-heading/style.min.css\";i:4;s:28:\"accordion-item/style-rtl.css\";i:5;s:32:\"accordion-item/style-rtl.min.css\";i:6;s:24:\"accordion-item/style.css\";i:7;s:28:\"accordion-item/style.min.css\";i:8;s:29:\"accordion-panel/style-rtl.css\";i:9;s:33:\"accordion-panel/style-rtl.min.css\";i:10;s:25:\"accordion-panel/style.css\";i:11;s:29:\"accordion-panel/style.min.css\";i:12;s:23:\"accordion/style-rtl.css\";i:13;s:27:\"accordion/style-rtl.min.css\";i:14;s:19:\"accordion/style.css\";i:15;s:23:\"accordion/style.min.css\";i:16;s:22:\"archives/style-rtl.css\";i:17;s:26:\"archives/style-rtl.min.css\";i:18;s:18:\"archives/style.css\";i:19;s:22:\"archives/style.min.css\";i:20;s:20:\"audio/editor-rtl.css\";i:21;s:24:\"audio/editor-rtl.min.css\";i:22;s:16:\"audio/editor.css\";i:23;s:20:\"audio/editor.min.css\";i:24;s:19:\"audio/style-rtl.css\";i:25;s:23:\"audio/style-rtl.min.css\";i:26;s:15:\"audio/style.css\";i:27;s:19:\"audio/style.min.css\";i:28;s:19:\"audio/theme-rtl.css\";i:29;s:23:\"audio/theme-rtl.min.css\";i:30;s:15:\"audio/theme.css\";i:31;s:19:\"audio/theme.min.css\";i:32;s:21:\"avatar/editor-rtl.css\";i:33;s:25:\"avatar/editor-rtl.min.css\";i:34;s:17:\"avatar/editor.css\";i:35;s:21:\"avatar/editor.min.css\";i:36;s:20:\"avatar/style-rtl.css\";i:37;s:24:\"avatar/style-rtl.min.css\";i:38;s:16:\"avatar/style.css\";i:39;s:20:\"avatar/style.min.css\";i:40;s:25:\"breadcrumbs/style-rtl.css\";i:41;s:29:\"breadcrumbs/style-rtl.min.css\";i:42;s:21:\"breadcrumbs/style.css\";i:43;s:25:\"breadcrumbs/style.min.css\";i:44;s:21:\"button/editor-rtl.css\";i:45;s:25:\"button/editor-rtl.min.css\";i:46;s:17:\"button/editor.css\";i:47;s:21:\"button/editor.min.css\";i:48;s:20:\"button/style-rtl.css\";i:49;s:24:\"button/style-rtl.min.css\";i:50;s:16:\"button/style.css\";i:51;s:20:\"button/style.min.css\";i:52;s:22:\"buttons/editor-rtl.css\";i:53;s:26:\"buttons/editor-rtl.min.css\";i:54;s:18:\"buttons/editor.css\";i:55;s:22:\"buttons/editor.min.css\";i:56;s:21:\"buttons/style-rtl.css\";i:57;s:25:\"buttons/style-rtl.min.css\";i:58;s:17:\"buttons/style.css\";i:59;s:21:\"buttons/style.min.css\";i:60;s:22:\"calendar/style-rtl.css\";i:61;s:26:\"calendar/style-rtl.min.css\";i:62;s:18:\"calendar/style.css\";i:63;s:22:\"calendar/style.min.css\";i:64;s:25:\"categories/editor-rtl.css\";i:65;s:29:\"categories/editor-rtl.min.css\";i:66;s:21:\"categories/editor.css\";i:67;s:25:\"categories/editor.min.css\";i:68;s:24:\"categories/style-rtl.css\";i:69;s:28:\"categories/style-rtl.min.css\";i:70;s:20:\"categories/style.css\";i:71;s:24:\"categories/style.min.css\";i:72;s:19:\"code/editor-rtl.css\";i:73;s:23:\"code/editor-rtl.min.css\";i:74;s:15:\"code/editor.css\";i:75;s:19:\"code/editor.min.css\";i:76;s:18:\"code/style-rtl.css\";i:77;s:22:\"code/style-rtl.min.css\";i:78;s:14:\"code/style.css\";i:79;s:18:\"code/style.min.css\";i:80;s:18:\"code/theme-rtl.css\";i:81;s:22:\"code/theme-rtl.min.css\";i:82;s:14:\"code/theme.css\";i:83;s:18:\"code/theme.min.css\";i:84;s:22:\"columns/editor-rtl.css\";i:85;s:26:\"columns/editor-rtl.min.css\";i:86;s:18:\"columns/editor.css\";i:87;s:22:\"columns/editor.min.css\";i:88;s:21:\"columns/style-rtl.css\";i:89;s:25:\"columns/style-rtl.min.css\";i:90;s:17:\"columns/style.css\";i:91;s:21:\"columns/style.min.css\";i:92;s:33:\"comment-author-name/style-rtl.css\";i:93;s:37:\"comment-author-name/style-rtl.min.css\";i:94;s:29:\"comment-author-name/style.css\";i:95;s:33:\"comment-author-name/style.min.css\";i:96;s:29:\"comment-content/style-rtl.css\";i:97;s:33:\"comment-content/style-rtl.min.css\";i:98;s:25:\"comment-content/style.css\";i:99;s:29:\"comment-content/style.min.css\";i:100;s:26:\"comment-date/style-rtl.css\";i:101;s:30:\"comment-date/style-rtl.min.css\";i:102;s:22:\"comment-date/style.css\";i:103;s:26:\"comment-date/style.min.css\";i:104;s:31:\"comment-edit-link/style-rtl.css\";i:105;s:35:\"comment-edit-link/style-rtl.min.css\";i:106;s:27:\"comment-edit-link/style.css\";i:107;s:31:\"comment-edit-link/style.min.css\";i:108;s:32:\"comment-reply-link/style-rtl.css\";i:109;s:36:\"comment-reply-link/style-rtl.min.css\";i:110;s:28:\"comment-reply-link/style.css\";i:111;s:32:\"comment-reply-link/style.min.css\";i:112;s:30:\"comment-template/style-rtl.css\";i:113;s:34:\"comment-template/style-rtl.min.css\";i:114;s:26:\"comment-template/style.css\";i:115;s:30:\"comment-template/style.min.css\";i:116;s:42:\"comments-pagination-numbers/editor-rtl.css\";i:117;s:46:\"comments-pagination-numbers/editor-rtl.min.css\";i:118;s:38:\"comments-pagination-numbers/editor.css\";i:119;s:42:\"comments-pagination-numbers/editor.min.css\";i:120;s:34:\"comments-pagination/editor-rtl.css\";i:121;s:38:\"comments-pagination/editor-rtl.min.css\";i:122;s:30:\"comments-pagination/editor.css\";i:123;s:34:\"comments-pagination/editor.min.css\";i:124;s:33:\"comments-pagination/style-rtl.css\";i:125;s:37:\"comments-pagination/style-rtl.min.css\";i:126;s:29:\"comments-pagination/style.css\";i:127;s:33:\"comments-pagination/style.min.css\";i:128;s:29:\"comments-title/editor-rtl.css\";i:129;s:33:\"comments-title/editor-rtl.min.css\";i:130;s:25:\"comments-title/editor.css\";i:131;s:29:\"comments-title/editor.min.css\";i:132;s:23:\"comments/editor-rtl.css\";i:133;s:27:\"comments/editor-rtl.min.css\";i:134;s:19:\"comments/editor.css\";i:135;s:23:\"comments/editor.min.css\";i:136;s:22:\"comments/style-rtl.css\";i:137;s:26:\"comments/style-rtl.min.css\";i:138;s:18:\"comments/style.css\";i:139;s:22:\"comments/style.min.css\";i:140;s:20:\"cover/editor-rtl.css\";i:141;s:24:\"cover/editor-rtl.min.css\";i:142;s:16:\"cover/editor.css\";i:143;s:20:\"cover/editor.min.css\";i:144;s:19:\"cover/style-rtl.css\";i:145;s:23:\"cover/style-rtl.min.css\";i:146;s:15:\"cover/style.css\";i:147;s:19:\"cover/style.min.css\";i:148;s:22:\"details/editor-rtl.css\";i:149;s:26:\"details/editor-rtl.min.css\";i:150;s:18:\"details/editor.css\";i:151;s:22:\"details/editor.min.css\";i:152;s:21:\"details/style-rtl.css\";i:153;s:25:\"details/style-rtl.min.css\";i:154;s:17:\"details/style.css\";i:155;s:21:\"details/style.min.css\";i:156;s:20:\"embed/editor-rtl.css\";i:157;s:24:\"embed/editor-rtl.min.css\";i:158;s:16:\"embed/editor.css\";i:159;s:20:\"embed/editor.min.css\";i:160;s:19:\"embed/style-rtl.css\";i:161;s:23:\"embed/style-rtl.min.css\";i:162;s:15:\"embed/style.css\";i:163;s:19:\"embed/style.min.css\";i:164;s:19:\"embed/theme-rtl.css\";i:165;s:23:\"embed/theme-rtl.min.css\";i:166;s:15:\"embed/theme.css\";i:167;s:19:\"embed/theme.min.css\";i:168;s:19:\"file/editor-rtl.css\";i:169;s:23:\"file/editor-rtl.min.css\";i:170;s:15:\"file/editor.css\";i:171;s:19:\"file/editor.min.css\";i:172;s:18:\"file/style-rtl.css\";i:173;s:22:\"file/style-rtl.min.css\";i:174;s:14:\"file/style.css\";i:175;s:18:\"file/style.min.css\";i:176;s:23:\"footnotes/style-rtl.css\";i:177;s:27:\"footnotes/style-rtl.min.css\";i:178;s:19:\"footnotes/style.css\";i:179;s:23:\"footnotes/style.min.css\";i:180;s:23:\"freeform/editor-rtl.css\";i:181;s:27:\"freeform/editor-rtl.min.css\";i:182;s:19:\"freeform/editor.css\";i:183;s:23:\"freeform/editor.min.css\";i:184;s:22:\"gallery/editor-rtl.css\";i:185;s:26:\"gallery/editor-rtl.min.css\";i:186;s:18:\"gallery/editor.css\";i:187;s:22:\"gallery/editor.min.css\";i:188;s:21:\"gallery/style-rtl.css\";i:189;s:25:\"gallery/style-rtl.min.css\";i:190;s:17:\"gallery/style.css\";i:191;s:21:\"gallery/style.min.css\";i:192;s:21:\"gallery/theme-rtl.css\";i:193;s:25:\"gallery/theme-rtl.min.css\";i:194;s:17:\"gallery/theme.css\";i:195;s:21:\"gallery/theme.min.css\";i:196;s:20:\"group/editor-rtl.css\";i:197;s:24:\"group/editor-rtl.min.css\";i:198;s:16:\"group/editor.css\";i:199;s:20:\"group/editor.min.css\";i:200;s:19:\"group/style-rtl.css\";i:201;s:23:\"group/style-rtl.min.css\";i:202;s:15:\"group/style.css\";i:203;s:19:\"group/style.min.css\";i:204;s:19:\"group/theme-rtl.css\";i:205;s:23:\"group/theme-rtl.min.css\";i:206;s:15:\"group/theme.css\";i:207;s:19:\"group/theme.min.css\";i:208;s:21:\"heading/style-rtl.css\";i:209;s:25:\"heading/style-rtl.min.css\";i:210;s:17:\"heading/style.css\";i:211;s:21:\"heading/style.min.css\";i:212;s:19:\"html/editor-rtl.css\";i:213;s:23:\"html/editor-rtl.min.css\";i:214;s:15:\"html/editor.css\";i:215;s:19:\"html/editor.min.css\";i:216;s:19:\"icon/editor-rtl.css\";i:217;s:23:\"icon/editor-rtl.min.css\";i:218;s:15:\"icon/editor.css\";i:219;s:19:\"icon/editor.min.css\";i:220;s:18:\"icon/style-rtl.css\";i:221;s:22:\"icon/style-rtl.min.css\";i:222;s:14:\"icon/style.css\";i:223;s:18:\"icon/style.min.css\";i:224;s:20:\"image/editor-rtl.css\";i:225;s:24:\"image/editor-rtl.min.css\";i:226;s:16:\"image/editor.css\";i:227;s:20:\"image/editor.min.css\";i:228;s:19:\"image/style-rtl.css\";i:229;s:23:\"image/style-rtl.min.css\";i:230;s:15:\"image/style.css\";i:231;s:19:\"image/style.min.css\";i:232;s:19:\"image/theme-rtl.css\";i:233;s:23:\"image/theme-rtl.min.css\";i:234;s:15:\"image/theme.css\";i:235;s:19:\"image/theme.min.css\";i:236;s:29:\"latest-comments/style-rtl.css\";i:237;s:33:\"latest-comments/style-rtl.min.css\";i:238;s:25:\"latest-comments/style.css\";i:239;s:29:\"latest-comments/style.min.css\";i:240;s:27:\"latest-posts/editor-rtl.css\";i:241;s:31:\"latest-posts/editor-rtl.min.css\";i:242;s:23:\"latest-posts/editor.css\";i:243;s:27:\"latest-posts/editor.min.css\";i:244;s:26:\"latest-posts/style-rtl.css\";i:245;s:30:\"latest-posts/style-rtl.min.css\";i:246;s:22:\"latest-posts/style.css\";i:247;s:26:\"latest-posts/style.min.css\";i:248;s:18:\"list/style-rtl.css\";i:249;s:22:\"list/style-rtl.min.css\";i:250;s:14:\"list/style.css\";i:251;s:18:\"list/style.min.css\";i:252;s:22:\"loginout/style-rtl.css\";i:253;s:26:\"loginout/style-rtl.min.css\";i:254;s:18:\"loginout/style.css\";i:255;s:22:\"loginout/style.min.css\";i:256;s:19:\"math/editor-rtl.css\";i:257;s:23:\"math/editor-rtl.min.css\";i:258;s:15:\"math/editor.css\";i:259;s:19:\"math/editor.min.css\";i:260;s:18:\"math/style-rtl.css\";i:261;s:22:\"math/style-rtl.min.css\";i:262;s:14:\"math/style.css\";i:263;s:18:\"math/style.min.css\";i:264;s:25:\"media-text/editor-rtl.css\";i:265;s:29:\"media-text/editor-rtl.min.css\";i:266;s:21:\"media-text/editor.css\";i:267;s:25:\"media-text/editor.min.css\";i:268;s:24:\"media-text/style-rtl.css\";i:269;s:28:\"media-text/style-rtl.min.css\";i:270;s:20:\"media-text/style.css\";i:271;s:24:\"media-text/style.min.css\";i:272;s:19:\"more/editor-rtl.css\";i:273;s:23:\"more/editor-rtl.min.css\";i:274;s:15:\"more/editor.css\";i:275;s:19:\"more/editor.min.css\";i:276;s:30:\"navigation-link/editor-rtl.css\";i:277;s:34:\"navigation-link/editor-rtl.min.css\";i:278;s:26:\"navigation-link/editor.css\";i:279;s:30:\"navigation-link/editor.min.css\";i:280;s:29:\"navigation-link/style-rtl.css\";i:281;s:33:\"navigation-link/style-rtl.min.css\";i:282;s:25:\"navigation-link/style.css\";i:283;s:29:\"navigation-link/style.min.css\";i:284;s:38:\"navigation-overlay-close/style-rtl.css\";i:285;s:42:\"navigation-overlay-close/style-rtl.min.css\";i:286;s:34:\"navigation-overlay-close/style.css\";i:287;s:38:\"navigation-overlay-close/style.min.css\";i:288;s:33:\"navigation-submenu/editor-rtl.css\";i:289;s:37:\"navigation-submenu/editor-rtl.min.css\";i:290;s:29:\"navigation-submenu/editor.css\";i:291;s:33:\"navigation-submenu/editor.min.css\";i:292;s:25:\"navigation/editor-rtl.css\";i:293;s:29:\"navigation/editor-rtl.min.css\";i:294;s:21:\"navigation/editor.css\";i:295;s:25:\"navigation/editor.min.css\";i:296;s:24:\"navigation/style-rtl.css\";i:297;s:28:\"navigation/style-rtl.min.css\";i:298;s:20:\"navigation/style.css\";i:299;s:24:\"navigation/style.min.css\";i:300;s:23:\"nextpage/editor-rtl.css\";i:301;s:27:\"nextpage/editor-rtl.min.css\";i:302;s:19:\"nextpage/editor.css\";i:303;s:23:\"nextpage/editor.min.css\";i:304;s:24:\"page-list/editor-rtl.css\";i:305;s:28:\"page-list/editor-rtl.min.css\";i:306;s:20:\"page-list/editor.css\";i:307;s:24:\"page-list/editor.min.css\";i:308;s:23:\"page-list/style-rtl.css\";i:309;s:27:\"page-list/style-rtl.min.css\";i:310;s:19:\"page-list/style.css\";i:311;s:23:\"page-list/style.min.css\";i:312;s:24:\"paragraph/editor-rtl.css\";i:313;s:28:\"paragraph/editor-rtl.min.css\";i:314;s:20:\"paragraph/editor.css\";i:315;s:24:\"paragraph/editor.min.css\";i:316;s:23:\"paragraph/style-rtl.css\";i:317;s:27:\"paragraph/style-rtl.min.css\";i:318;s:19:\"paragraph/style.css\";i:319;s:23:\"paragraph/style.min.css\";i:320;s:28:\"playlist-track/style-rtl.css\";i:321;s:32:\"playlist-track/style-rtl.min.css\";i:322;s:24:\"playlist-track/style.css\";i:323;s:28:\"playlist-track/style.min.css\";i:324;s:23:\"playlist/editor-rtl.css\";i:325;s:27:\"playlist/editor-rtl.min.css\";i:326;s:19:\"playlist/editor.css\";i:327;s:23:\"playlist/editor.min.css\";i:328;s:22:\"playlist/style-rtl.css\";i:329;s:26:\"playlist/style-rtl.min.css\";i:330;s:18:\"playlist/style.css\";i:331;s:22:\"playlist/style.min.css\";i:332;s:35:\"post-author-biography/style-rtl.css\";i:333;s:39:\"post-author-biography/style-rtl.min.css\";i:334;s:31:\"post-author-biography/style.css\";i:335;s:35:\"post-author-biography/style.min.css\";i:336;s:30:\"post-author-name/style-rtl.css\";i:337;s:34:\"post-author-name/style-rtl.min.css\";i:338;s:26:\"post-author-name/style.css\";i:339;s:30:\"post-author-name/style.min.css\";i:340;s:26:\"post-author/editor-rtl.css\";i:341;s:30:\"post-author/editor-rtl.min.css\";i:342;s:22:\"post-author/editor.css\";i:343;s:26:\"post-author/editor.min.css\";i:344;s:25:\"post-author/style-rtl.css\";i:345;s:29:\"post-author/style-rtl.min.css\";i:346;s:21:\"post-author/style.css\";i:347;s:25:\"post-author/style.min.css\";i:348;s:33:\"post-comments-count/style-rtl.css\";i:349;s:37:\"post-comments-count/style-rtl.min.css\";i:350;s:29:\"post-comments-count/style.css\";i:351;s:33:\"post-comments-count/style.min.css\";i:352;s:33:\"post-comments-form/editor-rtl.css\";i:353;s:37:\"post-comments-form/editor-rtl.min.css\";i:354;s:29:\"post-comments-form/editor.css\";i:355;s:33:\"post-comments-form/editor.min.css\";i:356;s:32:\"post-comments-form/style-rtl.css\";i:357;s:36:\"post-comments-form/style-rtl.min.css\";i:358;s:28:\"post-comments-form/style.css\";i:359;s:32:\"post-comments-form/style.min.css\";i:360;s:32:\"post-comments-link/style-rtl.css\";i:361;s:36:\"post-comments-link/style-rtl.min.css\";i:362;s:28:\"post-comments-link/style.css\";i:363;s:32:\"post-comments-link/style.min.css\";i:364;s:26:\"post-content/style-rtl.css\";i:365;s:30:\"post-content/style-rtl.min.css\";i:366;s:22:\"post-content/style.css\";i:367;s:26:\"post-content/style.min.css\";i:368;s:23:\"post-date/style-rtl.css\";i:369;s:27:\"post-date/style-rtl.min.css\";i:370;s:19:\"post-date/style.css\";i:371;s:23:\"post-date/style.min.css\";i:372;s:27:\"post-excerpt/editor-rtl.css\";i:373;s:31:\"post-excerpt/editor-rtl.min.css\";i:374;s:23:\"post-excerpt/editor.css\";i:375;s:27:\"post-excerpt/editor.min.css\";i:376;s:26:\"post-excerpt/style-rtl.css\";i:377;s:30:\"post-excerpt/style-rtl.min.css\";i:378;s:22:\"post-excerpt/style.css\";i:379;s:26:\"post-excerpt/style.min.css\";i:380;s:34:\"post-featured-image/editor-rtl.css\";i:381;s:38:\"post-featured-image/editor-rtl.min.css\";i:382;s:30:\"post-featured-image/editor.css\";i:383;s:34:\"post-featured-image/editor.min.css\";i:384;s:33:\"post-featured-image/style-rtl.css\";i:385;s:37:\"post-featured-image/style-rtl.min.css\";i:386;s:29:\"post-featured-image/style.css\";i:387;s:33:\"post-featured-image/style.min.css\";i:388;s:34:\"post-navigation-link/style-rtl.css\";i:389;s:38:\"post-navigation-link/style-rtl.min.css\";i:390;s:30:\"post-navigation-link/style.css\";i:391;s:34:\"post-navigation-link/style.min.css\";i:392;s:27:\"post-template/style-rtl.css\";i:393;s:31:\"post-template/style-rtl.min.css\";i:394;s:23:\"post-template/style.css\";i:395;s:27:\"post-template/style.min.css\";i:396;s:24:\"post-terms/style-rtl.css\";i:397;s:28:\"post-terms/style-rtl.min.css\";i:398;s:20:\"post-terms/style.css\";i:399;s:24:\"post-terms/style.min.css\";i:400;s:31:\"post-time-to-read/style-rtl.css\";i:401;s:35:\"post-time-to-read/style-rtl.min.css\";i:402;s:27:\"post-time-to-read/style.css\";i:403;s:31:\"post-time-to-read/style.min.css\";i:404;s:24:\"post-title/style-rtl.css\";i:405;s:28:\"post-title/style-rtl.min.css\";i:406;s:20:\"post-title/style.css\";i:407;s:24:\"post-title/style.min.css\";i:408;s:26:\"preformatted/style-rtl.css\";i:409;s:30:\"preformatted/style-rtl.min.css\";i:410;s:22:\"preformatted/style.css\";i:411;s:26:\"preformatted/style.min.css\";i:412;s:24:\"pullquote/editor-rtl.css\";i:413;s:28:\"pullquote/editor-rtl.min.css\";i:414;s:20:\"pullquote/editor.css\";i:415;s:24:\"pullquote/editor.min.css\";i:416;s:23:\"pullquote/style-rtl.css\";i:417;s:27:\"pullquote/style-rtl.min.css\";i:418;s:19:\"pullquote/style.css\";i:419;s:23:\"pullquote/style.min.css\";i:420;s:23:\"pullquote/theme-rtl.css\";i:421;s:27:\"pullquote/theme-rtl.min.css\";i:422;s:19:\"pullquote/theme.css\";i:423;s:23:\"pullquote/theme.min.css\";i:424;s:39:\"query-pagination-numbers/editor-rtl.css\";i:425;s:43:\"query-pagination-numbers/editor-rtl.min.css\";i:426;s:35:\"query-pagination-numbers/editor.css\";i:427;s:39:\"query-pagination-numbers/editor.min.css\";i:428;s:31:\"query-pagination/editor-rtl.css\";i:429;s:35:\"query-pagination/editor-rtl.min.css\";i:430;s:27:\"query-pagination/editor.css\";i:431;s:31:\"query-pagination/editor.min.css\";i:432;s:30:\"query-pagination/style-rtl.css\";i:433;s:34:\"query-pagination/style-rtl.min.css\";i:434;s:26:\"query-pagination/style.css\";i:435;s:30:\"query-pagination/style.min.css\";i:436;s:25:\"query-title/style-rtl.css\";i:437;s:29:\"query-title/style-rtl.min.css\";i:438;s:21:\"query-title/style.css\";i:439;s:25:\"query-title/style.min.css\";i:440;s:25:\"query-total/style-rtl.css\";i:441;s:29:\"query-total/style-rtl.min.css\";i:442;s:21:\"query-total/style.css\";i:443;s:25:\"query-total/style.min.css\";i:444;s:20:\"query/editor-rtl.css\";i:445;s:24:\"query/editor-rtl.min.css\";i:446;s:16:\"query/editor.css\";i:447;s:20:\"query/editor.min.css\";i:448;s:19:\"quote/style-rtl.css\";i:449;s:23:\"quote/style-rtl.min.css\";i:450;s:15:\"quote/style.css\";i:451;s:19:\"quote/style.min.css\";i:452;s:19:\"quote/theme-rtl.css\";i:453;s:23:\"quote/theme-rtl.min.css\";i:454;s:15:\"quote/theme.css\";i:455;s:19:\"quote/theme.min.css\";i:456;s:23:\"read-more/style-rtl.css\";i:457;s:27:\"read-more/style-rtl.min.css\";i:458;s:19:\"read-more/style.css\";i:459;s:23:\"read-more/style.min.css\";i:460;s:18:\"rss/editor-rtl.css\";i:461;s:22:\"rss/editor-rtl.min.css\";i:462;s:14:\"rss/editor.css\";i:463;s:18:\"rss/editor.min.css\";i:464;s:17:\"rss/style-rtl.css\";i:465;s:21:\"rss/style-rtl.min.css\";i:466;s:13:\"rss/style.css\";i:467;s:17:\"rss/style.min.css\";i:468;s:21:\"search/editor-rtl.css\";i:469;s:25:\"search/editor-rtl.min.css\";i:470;s:17:\"search/editor.css\";i:471;s:21:\"search/editor.min.css\";i:472;s:20:\"search/style-rtl.css\";i:473;s:24:\"search/style-rtl.min.css\";i:474;s:16:\"search/style.css\";i:475;s:20:\"search/style.min.css\";i:476;s:20:\"search/theme-rtl.css\";i:477;s:24:\"search/theme-rtl.min.css\";i:478;s:16:\"search/theme.css\";i:479;s:20:\"search/theme.min.css\";i:480;s:24:\"separator/editor-rtl.css\";i:481;s:28:\"separator/editor-rtl.min.css\";i:482;s:20:\"separator/editor.css\";i:483;s:24:\"separator/editor.min.css\";i:484;s:23:\"separator/style-rtl.css\";i:485;s:27:\"separator/style-rtl.min.css\";i:486;s:19:\"separator/style.css\";i:487;s:23:\"separator/style.min.css\";i:488;s:23:\"separator/theme-rtl.css\";i:489;s:27:\"separator/theme-rtl.min.css\";i:490;s:19:\"separator/theme.css\";i:491;s:23:\"separator/theme.min.css\";i:492;s:24:\"shortcode/editor-rtl.css\";i:493;s:28:\"shortcode/editor-rtl.min.css\";i:494;s:20:\"shortcode/editor.css\";i:495;s:24:\"shortcode/editor.min.css\";i:496;s:24:\"site-logo/editor-rtl.css\";i:497;s:28:\"site-logo/editor-rtl.min.css\";i:498;s:20:\"site-logo/editor.css\";i:499;s:24:\"site-logo/editor.min.css\";i:500;s:23:\"site-logo/style-rtl.css\";i:501;s:27:\"site-logo/style-rtl.min.css\";i:502;s:19:\"site-logo/style.css\";i:503;s:23:\"site-logo/style.min.css\";i:504;s:27:\"site-tagline/editor-rtl.css\";i:505;s:31:\"site-tagline/editor-rtl.min.css\";i:506;s:23:\"site-tagline/editor.css\";i:507;s:27:\"site-tagline/editor.min.css\";i:508;s:26:\"site-tagline/style-rtl.css\";i:509;s:30:\"site-tagline/style-rtl.min.css\";i:510;s:22:\"site-tagline/style.css\";i:511;s:26:\"site-tagline/style.min.css\";i:512;s:25:\"site-title/editor-rtl.css\";i:513;s:29:\"site-title/editor-rtl.min.css\";i:514;s:21:\"site-title/editor.css\";i:515;s:25:\"site-title/editor.min.css\";i:516;s:24:\"site-title/style-rtl.css\";i:517;s:28:\"site-title/style-rtl.min.css\";i:518;s:20:\"site-title/style.css\";i:519;s:24:\"site-title/style.min.css\";i:520;s:26:\"social-link/editor-rtl.css\";i:521;s:30:\"social-link/editor-rtl.min.css\";i:522;s:22:\"social-link/editor.css\";i:523;s:26:\"social-link/editor.min.css\";i:524;s:27:\"social-links/editor-rtl.css\";i:525;s:31:\"social-links/editor-rtl.min.css\";i:526;s:23:\"social-links/editor.css\";i:527;s:27:\"social-links/editor.min.css\";i:528;s:26:\"social-links/style-rtl.css\";i:529;s:30:\"social-links/style-rtl.min.css\";i:530;s:22:\"social-links/style.css\";i:531;s:26:\"social-links/style.min.css\";i:532;s:21:\"spacer/editor-rtl.css\";i:533;s:25:\"spacer/editor-rtl.min.css\";i:534;s:17:\"spacer/editor.css\";i:535;s:21:\"spacer/editor.min.css\";i:536;s:20:\"spacer/style-rtl.css\";i:537;s:24:\"spacer/style-rtl.min.css\";i:538;s:16:\"spacer/style.css\";i:539;s:20:\"spacer/style.min.css\";i:540;s:23:\"tab-list/editor-rtl.css\";i:541;s:27:\"tab-list/editor-rtl.min.css\";i:542;s:19:\"tab-list/editor.css\";i:543;s:23:\"tab-list/editor.min.css\";i:544;s:22:\"tab-list/style-rtl.css\";i:545;s:26:\"tab-list/style-rtl.min.css\";i:546;s:18:\"tab-list/style.css\";i:547;s:22:\"tab-list/style.min.css\";i:548;s:23:\"tab-panel/style-rtl.css\";i:549;s:27:\"tab-panel/style-rtl.min.css\";i:550;s:19:\"tab-panel/style.css\";i:551;s:23:\"tab-panel/style.min.css\";i:552;s:20:\"table/editor-rtl.css\";i:553;s:24:\"table/editor-rtl.min.css\";i:554;s:16:\"table/editor.css\";i:555;s:20:\"table/editor.min.css\";i:556;s:19:\"table/style-rtl.css\";i:557;s:23:\"table/style-rtl.min.css\";i:558;s:15:\"table/style.css\";i:559;s:19:\"table/style.min.css\";i:560;s:19:\"table/theme-rtl.css\";i:561;s:23:\"table/theme-rtl.min.css\";i:562;s:15:\"table/theme.css\";i:563;s:19:\"table/theme.min.css\";i:564;s:18:\"tabs/style-rtl.css\";i:565;s:22:\"tabs/style-rtl.min.css\";i:566;s:14:\"tabs/style.css\";i:567;s:18:\"tabs/style.min.css\";i:568;s:23:\"tag-cloud/style-rtl.css\";i:569;s:27:\"tag-cloud/style-rtl.min.css\";i:570;s:19:\"tag-cloud/style.css\";i:571;s:23:\"tag-cloud/style.min.css\";i:572;s:28:\"template-part/editor-rtl.css\";i:573;s:32:\"template-part/editor-rtl.min.css\";i:574;s:24:\"template-part/editor.css\";i:575;s:28:\"template-part/editor.min.css\";i:576;s:27:\"template-part/theme-rtl.css\";i:577;s:31:\"template-part/theme-rtl.min.css\";i:578;s:23:\"template-part/theme.css\";i:579;s:27:\"template-part/theme.min.css\";i:580;s:24:\"term-count/style-rtl.css\";i:581;s:28:\"term-count/style-rtl.min.css\";i:582;s:20:\"term-count/style.css\";i:583;s:24:\"term-count/style.min.css\";i:584;s:30:\"term-description/style-rtl.css\";i:585;s:34:\"term-description/style-rtl.min.css\";i:586;s:26:\"term-description/style.css\";i:587;s:30:\"term-description/style.min.css\";i:588;s:23:\"term-name/style-rtl.css\";i:589;s:27:\"term-name/style-rtl.min.css\";i:590;s:19:\"term-name/style.css\";i:591;s:23:\"term-name/style.min.css\";i:592;s:28:\"term-template/editor-rtl.css\";i:593;s:32:\"term-template/editor-rtl.min.css\";i:594;s:24:\"term-template/editor.css\";i:595;s:28:\"term-template/editor.min.css\";i:596;s:27:\"term-template/style-rtl.css\";i:597;s:31:\"term-template/style-rtl.min.css\";i:598;s:23:\"term-template/style.css\";i:599;s:27:\"term-template/style.min.css\";i:600;s:27:\"text-columns/editor-rtl.css\";i:601;s:31:\"text-columns/editor-rtl.min.css\";i:602;s:23:\"text-columns/editor.css\";i:603;s:27:\"text-columns/editor.min.css\";i:604;s:26:\"text-columns/style-rtl.css\";i:605;s:30:\"text-columns/style-rtl.min.css\";i:606;s:22:\"text-columns/style.css\";i:607;s:26:\"text-columns/style.min.css\";i:608;s:19:\"verse/style-rtl.css\";i:609;s:23:\"verse/style-rtl.min.css\";i:610;s:15:\"verse/style.css\";i:611;s:19:\"verse/style.min.css\";i:612;s:20:\"video/editor-rtl.css\";i:613;s:24:\"video/editor-rtl.min.css\";i:614;s:16:\"video/editor.css\";i:615;s:20:\"video/editor.min.css\";i:616;s:19:\"video/style-rtl.css\";i:617;s:23:\"video/style-rtl.min.css\";i:618;s:15:\"video/style.css\";i:619;s:19:\"video/style.min.css\";i:620;s:19:\"video/theme-rtl.css\";i:621;s:23:\"video/theme-rtl.min.css\";i:622;s:15:\"video/theme.css\";i:623;s:19:\"video/theme.min.css\";}}', 'on'),
(126, 'theme_mods_twentytwentyfive', 'a:1:{s:18:\"custom_css_post_id\";i:-1;}', 'off'),
(127, '_transient_wp_styles_for_blocks', 'a:2:{s:4:\"hash\";s:32:\"076709f7aa2c0571784ce2e7925b7d92\";s:6:\"blocks\";a:9:{s:32:\"832dc2d864d79097d8b8b493ad93453b\";s:0:\"\";s:32:\"45d3e0c4afcbd8cf25cb1ba51abfb3d7\";s:46:\":root :where(.wp-block-icon svg){width: 24px;}\";s:32:\"feca6e996f694be2d29599793228e0d7\";s:0:\"\";s:32:\"5eef131663eddaf830554df656fc2968\";s:324:\":where(.wp-block-gallery.is-layout-flex){gap: var( --wp--style--gallery-gap-default, var( --gallery-block--gutter-size, var( --wp--style--block-gap, 0.5em ) ) );}:where(.wp-block-gallery.is-layout-grid){gap: var( --wp--style--gallery-gap-default, var( --gallery-block--gutter-size, var( --wp--style--block-gap, 0.5em ) ) );}\";s:32:\"c99c05932c6685777ec5b856698fcc7d\";s:118:\":where(.wp-block-latest-posts.is-layout-flex){gap: 1.25em;}:where(.wp-block-latest-posts.is-layout-grid){gap: 1.25em;}\";s:32:\"dec8d648f30b13caec8e61374591787d\";s:120:\":where(.wp-block-post-template.is-layout-flex){gap: 1.25em;}:where(.wp-block-post-template.is-layout-grid){gap: 1.25em;}\";s:32:\"6c35533f7a92cce94808323603db9fc8\";s:120:\":where(.wp-block-term-template.is-layout-flex){gap: 1.25em;}:where(.wp-block-term-template.is-layout-grid){gap: 1.25em;}\";s:32:\"6a0505cd5c78a87ed77570cda43c1132\";s:102:\":where(.wp-block-columns.is-layout-flex){gap: 2em;}:where(.wp-block-columns.is-layout-grid){gap: 2em;}\";s:32:\"25a66f156386551185570f72a9f7d44e\";s:69:\":root :where(.wp-block-pullquote){font-size: 1.5em;line-height: 1.6;}\";}}', 'on'),
(129, 'recovery_keys', 'a:0:{}', 'off'),
(130, 'current_theme', 'Başar Spor', 'auto'),
(131, 'theme_switched', '', 'auto'),
(132, 'theme_mods_basar-spor', 'a:3:{s:18:\"nav_menu_locations\";a:0:{}s:16:\"sidebars_widgets\";a:2:{s:4:\"time\";i:1795604308;s:4:\"data\";a:1:{s:19:\"wp_inactive_widgets\";a:5:{i:0;s:7:\"block-2\";i:1;s:7:\"block-3\";i:2;s:7:\"block-4\";i:3;s:7:\"block-5\";i:4;s:7:\"block-6\";}}}s:18:\"custom_css_post_id\";i:-1;}', 'off'),
(143, '_site_transient_update_plugins', 'O:8:\"stdClass\":5:{s:12:\"last_checked\";i:1796212322;s:8:\"response\";a:0:{}s:12:\"translations\";a:0:{}s:9:\"no_update\";a:0:{}s:7:\"checked\";a:1:{s:35:\"basar-spor-core/basar-spor-core.php\";s:5:\"1.0.0\";}}', 'off'),
(146, '_site_transient_update_themes', 'O:8:\"stdClass\":5:{s:12:\"last_checked\";i:1796212322;s:7:\"checked\";a:2:{s:10:\"basar-spor\";s:5:\"1.0.0\";s:16:\"twentytwentyfive\";s:3:\"1.5\";}s:8:\"response\";a:0:{}s:9:\"no_update\";a:1:{s:16:\"twentytwentyfive\";a:6:{s:5:\"theme\";s:16:\"twentytwentyfive\";s:11:\"new_version\";s:3:\"1.5\";s:3:\"url\";s:46:\"https://wordpress.org/themes/twentytwentyfive/\";s:7:\"package\";s:62:\"https://downloads.wordpress.org/theme/twentytwentyfive.1.5.zip\";s:8:\"requires\";s:3:\"6.7\";s:12:\"requires_php\";s:3:\"7.2\";}}s:12:\"translations\";a:0:{}}', 'off'),
(148, '_site_transient_update_core', 'O:8:\"stdClass\":4:{s:7:\"updates\";a:1:{i:0;O:8:\"stdClass\":10:{s:8:\"response\";s:6:\"latest\";s:8:\"download\";s:65:\"https://downloads.wordpress.org/release/tr_TR/wordpress-7.1.5.zip\";s:6:\"locale\";s:5:\"tr_TR\";s:8:\"packages\";O:8:\"stdClass\":5:{s:4:\"full\";s:65:\"https://downloads.wordpress.org/release/tr_TR/wordpress-7.1.5.zip\";s:10:\"no_content\";s:0:\"\";s:11:\"new_bundled\";s:0:\"\";s:7:\"partial\";s:0:\"\";s:8:\"rollback\";s:0:\"\";}s:7:\"current\";s:5:\"7.1.5\";s:7:\"version\";s:5:\"7.1.5\";s:11:\"php_version\";s:3:\"7.4\";s:13:\"mysql_version\";s:5:\"5.5.5\";s:11:\"new_bundled\";s:3:\"6.7\";s:15:\"partial_version\";s:0:\"\";}}s:12:\"last_checked\";i:1796212321;s:15:\"version_checked\";s:5:\"7.1.5\";s:12:\"translations\";a:0:{}}', 'off'),
(149, 'auto_core_update_notified', 'a:4:{s:4:\"type\";s:7:\"success\";s:5:\"email\";s:21:\"admin@basarspor.local\";s:7:\"version\";s:5:\"7.1.5\";s:9:\"timestamp\";i:1795604591;}', 'off'),
(165, 'finished_updating_comment_type', '1', 'auto'),
(173, 'can_compress_scripts', '1', 'on'),
(174, '_site_transient_timeout_browser_735b24958f362fb300f95426389c3276', '1796215618', 'off'),
(175, '_site_transient_browser_735b24958f362fb300f95426389c3276', 'a:10:{s:4:\"name\";s:6:\"Chrome\";s:7:\"version\";s:9:\"158.0.0.0\";s:8:\"platform\";s:7:\"Windows\";s:10:\"update_url\";s:29:\"https://www.google.com/chrome\";s:7:\"img_src\";s:43:\"http://s.w.org/images/browsers/chrome.png?1\";s:11:\"img_src_ssl\";s:44:\"https://s.w.org/images/browsers/chrome.png?1\";s:15:\"current_version\";s:2:\"18\";s:7:\"upgrade\";b:0;s:8:\"insecure\";b:0;s:6:\"mobile\";b:0;}', 'off'),
(208, 'wp_calendar_block_has_published_posts', '', 'auto'),
(226, '_transient_health-check-site-status-result', '{\"good\":19,\"recommended\":7,\"critical\":0}', 'on'),
(269, '_site_transient_timeout_theme_roots', '1796214122', 'off'),
(270, '_site_transient_theme_roots', 'a:2:{s:10:\"basar-spor\";s:7:\"/themes\";s:16:\"twentytwentyfive\";s:7:\"/themes\";}', 'off'),
(284, '_site_transient_timeout_wp_theme_files_patterns-25341089f6545f1a21fb1e3a2b225116', '1796224238', 'off'),
(285, '_site_transient_wp_theme_files_patterns-25341089f6545f1a21fb1e3a2b225116', 'a:2:{s:7:\"version\";s:5:\"1.0.0\";s:8:\"patterns\";a:0:{}}', 'off');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_postmeta`
--

CREATE TABLE `wp_postmeta` (
  `meta_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_postmeta`
--

INSERT INTO `wp_postmeta` (`meta_id`, `post_id`, `meta_key`, `meta_value`) VALUES
(1, 2, '_wp_page_template', 'default'),
(2, 3, '_wp_page_template', 'default'),
(3, 5, '_wp_attached_file', '2026/11/hero-salon.jpg'),
(4, 5, '_wp_attachment_metadata', 'a:6:{s:5:\"width\";i:1376;s:6:\"height\";i:768;s:4:\"file\";s:22:\"2026/11/hero-salon.jpg\";s:8:\"filesize\";i:719544;s:5:\"sizes\";a:0:{}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),
(5, 5, '_bs_seed_file', 'hero-salon.jpg'),
(6, 6, '_wp_attached_file', '2026/11/salon-studyo.jpg'),
(7, 6, '_wp_attachment_metadata', 'a:6:{s:5:\"width\";i:1376;s:6:\"height\";i:768;s:4:\"file\";s:24:\"2026/11/salon-studyo.jpg\";s:8:\"filesize\";i:763475;s:5:\"sizes\";a:0:{}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),
(8, 6, '_bs_seed_file', 'salon-studyo.jpg'),
(9, 7, '_wp_attached_file', '2026/11/konaklama-suite.jpg'),
(10, 7, '_wp_attachment_metadata', 'a:6:{s:5:\"width\";i:1376;s:6:\"height\";i:768;s:4:\"file\";s:27:\"2026/11/konaklama-suite.jpg\";s:8:\"filesize\";i:682792;s:5:\"sizes\";a:0:{}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),
(11, 7, '_bs_seed_file', 'konaklama-suite.jpg'),
(12, 8, '_wp_attached_file', '2026/11/kafe-lounge.jpg'),
(13, 8, '_wp_attachment_metadata', 'a:6:{s:5:\"width\";i:1376;s:6:\"height\";i:768;s:4:\"file\";s:23:\"2026/11/kafe-lounge.jpg\";s:8:\"filesize\";i:756228;s:5:\"sizes\";a:0:{}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),
(14, 8, '_bs_seed_file', 'kafe-lounge.jpg'),
(15, 9, '_wp_attached_file', '2026/11/trainer-1.jpg'),
(16, 9, '_wp_attachment_metadata', 'a:6:{s:5:\"width\";i:896;s:6:\"height\";i:1200;s:4:\"file\";s:21:\"2026/11/trainer-1.jpg\";s:8:\"filesize\";i:663803;s:5:\"sizes\";a:4:{s:6:\"medium\";a:5:{s:4:\"file\";s:21:\"trainer-1-224x300.jpg\";s:5:\"width\";i:224;s:6:\"height\";i:300;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:10675;}s:5:\"large\";a:5:{s:4:\"file\";s:22:\"trainer-1-765x1024.jpg\";s:5:\"width\";i:765;s:6:\"height\";i:1024;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:70559;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:21:\"trainer-1-150x150.jpg\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:5479;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:22:\"trainer-1-768x1029.jpg\";s:5:\"width\";i:768;s:6:\"height\";i:1029;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:71351;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),
(17, 9, '_bs_seed_file', 'trainer-1.jpg'),
(18, 10, '_wp_attached_file', '2026/11/trainer-2.jpg'),
(19, 10, '_wp_attachment_metadata', 'a:6:{s:5:\"width\";i:896;s:6:\"height\";i:1200;s:4:\"file\";s:21:\"2026/11/trainer-2.jpg\";s:8:\"filesize\";i:683205;s:5:\"sizes\";a:4:{s:6:\"medium\";a:5:{s:4:\"file\";s:21:\"trainer-2-224x300.jpg\";s:5:\"width\";i:224;s:6:\"height\";i:300;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:12537;}s:5:\"large\";a:5:{s:4:\"file\";s:22:\"trainer-2-765x1024.jpg\";s:5:\"width\";i:765;s:6:\"height\";i:1024;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:78613;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:21:\"trainer-2-150x150.jpg\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:6224;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:22:\"trainer-2-768x1029.jpg\";s:5:\"width\";i:768;s:6:\"height\";i:1029;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:79416;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),
(20, 10, '_bs_seed_file', 'trainer-2.jpg'),
(21, 11, '_wp_attached_file', '2026/11/trainer-3.jpg'),
(22, 11, '_wp_attachment_metadata', 'a:6:{s:5:\"width\";i:896;s:6:\"height\";i:1200;s:4:\"file\";s:21:\"2026/11/trainer-3.jpg\";s:8:\"filesize\";i:672324;s:5:\"sizes\";a:4:{s:6:\"medium\";a:5:{s:4:\"file\";s:21:\"trainer-3-224x300.jpg\";s:5:\"width\";i:224;s:6:\"height\";i:300;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:12435;}s:5:\"large\";a:5:{s:4:\"file\";s:22:\"trainer-3-765x1024.jpg\";s:5:\"width\";i:765;s:6:\"height\";i:1024;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:84640;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:21:\"trainer-3-150x150.jpg\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:6086;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:22:\"trainer-3-768x1029.jpg\";s:5:\"width\";i:768;s:6:\"height\";i:1029;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:85666;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),
(23, 11, '_bs_seed_file', 'trainer-3.jpg'),
(24, 12, '_wp_attached_file', '2026/11/trainer-4.jpg'),
(25, 12, '_wp_attachment_metadata', 'a:6:{s:5:\"width\";i:896;s:6:\"height\";i:1200;s:4:\"file\";s:21:\"2026/11/trainer-4.jpg\";s:8:\"filesize\";i:704136;s:5:\"sizes\";a:4:{s:6:\"medium\";a:5:{s:4:\"file\";s:21:\"trainer-4-224x300.jpg\";s:5:\"width\";i:224;s:6:\"height\";i:300;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:12463;}s:5:\"large\";a:5:{s:4:\"file\";s:22:\"trainer-4-765x1024.jpg\";s:5:\"width\";i:765;s:6:\"height\";i:1024;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:83535;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:21:\"trainer-4-150x150.jpg\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:5854;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:22:\"trainer-4-768x1029.jpg\";s:5:\"width\";i:768;s:6:\"height\";i:1029;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:84298;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),
(26, 12, '_bs_seed_file', 'trainer-4.jpg'),
(27, 14, '_wp_page_template', 'templates/page-pt-dersler.php'),
(28, 15, '_wp_page_template', 'templates/page-antrenorler.php'),
(29, 16, '_wp_page_template', 'templates/page-salon-konaklama.php'),
(30, 17, '_wp_page_template', 'templates/page-tesis-olanaklari.php'),
(31, 18, '_wp_page_template', 'templates/page-rezervasyon.php'),
(32, 19, '_wp_page_template', 'templates/page-uyelik-giris.php'),
(33, 20, '_wp_page_template', 'templates/page-hesabim.php'),
(34, 21, '_wp_page_template', 'templates/page-erisebilirlik.php'),
(35, 22, '_thumbnail_id', '9'),
(36, 22, '_bs_specialty', 'Atletik Performans & Hipertrofi'),
(37, 22, '_bs_experience_years', '11'),
(38, 22, '_bs_education', 'Gazi Ünv. Antrenörlük Eğitimi + NSCA CSCS'),
(39, 22, '_bs_session_rate', '1850'),
(40, 22, '_bs_certifications', '[{\"title\":\"NSCA CSCS Güç & Kondisyon\",\"issuer\":\"National Strength & Conditioning Assoc.\",\"code\":\"NSCA-88421\",\"year\":\"2021\",\"desc\":\"Uluslararası geçerliliğe sahip ileri düzey güç ve atletik performans uzmanlık belgesi.\"},{\"title\":\"TVGFBF 3. Kademe Kıdemli Antrenör\",\"issuer\":\"Türkiye Vücut Geliştirme Federasyonu\",\"code\":\"TR-3K-419\",\"year\":\"2019\",\"desc\":\"Resmi federasyon onaylı kıdemli fitness ve vücut geliştirme antrenörlük lisansı.\"}]'),
(41, 22, '_bs_weekly_schedule', '{\"Pzt\":[\"08:00\",\"11:00\",\"17:00\"],\"Sal\":[\"09:30\",\"15:00\",\"18:30\"],\"Çar\":[\"08:00\",\"13:30\",\"17:00\"],\"Per\":[\"09:30\",\"15:00\",\"20:00\"],\"Cum\":[\"08:00\",\"11:00\",\"16:00\"],\"Cmt\":[\"10:00\",\"13:30\"]}'),
(42, 23, '_thumbnail_id', '10'),
(43, 23, '_bs_specialty', 'Klinik Reformer Pilates & Postür'),
(44, 23, '_bs_experience_years', '9'),
(45, 23, '_bs_education', 'Hacettepe Fizyoterapi + Polestar Pilates'),
(46, 23, '_bs_session_rate', '1700'),
(47, 23, '_bs_certifications', '[{\"title\":\"Polestar Comprehensive Pilates\",\"issuer\":\"Polestar International\",\"code\":\"PLS-55210\",\"year\":\"2020\",\"desc\":\"Reformer, Cadillac ve omurga stabilizasyonu kapsamlı uluslararası sertifikası.\"},{\"title\":\"FMS Seviye 2 Hareket Analizi\",\"issuer\":\"Functional Movement Systems\",\"code\":\"FMS2-9031\",\"year\":\"2022\",\"desc\":\"Biyomekanik hareket taraması ve asimetri düzeltme belgesi.\"}]'),
(48, 23, '_bs_weekly_schedule', '{\"Pzt\":[\"09:30\",\"11:00\",\"18:30\"],\"Sal\":[\"08:00\",\"13:30\",\"17:00\"],\"Çar\":[\"09:30\",\"15:00\",\"18:30\"],\"Per\":[\"08:00\",\"11:00\",\"17:00\"],\"Cum\":[\"09:30\",\"13:30\"],\"Cmt\":[\"11:00\",\"15:00\"]}'),
(49, 24, '_thumbnail_id', '11'),
(50, 24, '_bs_specialty', 'Fonksiyonel Güç & Metabolik HIIT'),
(51, 24, '_bs_experience_years', '8'),
(52, 24, '_bs_education', 'Marmara BESYO + CrossFit Level 2'),
(53, 24, '_bs_session_rate', '1600'),
(54, 24, '_bs_certifications', '[{\"title\":\"CrossFit Level 2 Trainer\",\"issuer\":\"CrossFit Inc.\",\"code\":\"CF-L2-7741\",\"year\":\"2022\",\"desc\":\"Fonksiyonel hareket teknikleri ve yüksek tempolu grup koçluğu belgesi.\"},{\"title\":\"EXOS Performance Specialist\",\"issuer\":\"EXOS Sports\",\"code\":\"EXOS-3109\",\"year\":\"2023\",\"desc\":\"Hız, çeviklik ve enerji sistemleri optimizasyon sertifikası.\"}]'),
(55, 24, '_bs_weekly_schedule', '{\"Pzt\":[\"13:30\",\"17:00\",\"20:00\"],\"Sal\":[\"11:00\",\"18:30\",\"20:00\"],\"Çar\":[\"13:30\",\"17:00\",\"20:00\"],\"Per\":[\"11:00\",\"18:30\",\"20:00\"],\"Cum\":[\"15:00\",\"18:30\"],\"Cmt\":[\"09:30\",\"13:30\"]}'),
(56, 25, '_thumbnail_id', '12'),
(57, 25, '_bs_specialty', 'Recovery, Mobilite & Spor Beslenmesi'),
(58, 25, '_bs_experience_years', '7'),
(59, 25, '_bs_education', 'İstanbul Ünv. Beslenme + Precision Nutrition L2'),
(60, 25, '_bs_session_rate', '1650'),
(61, 25, '_bs_certifications', '[{\"title\":\"Precision Nutrition Master Coach\",\"issuer\":\"Precision Nutrition\",\"code\":\"PN-L2-6620\",\"year\":\"2023\",\"desc\":\"Sporcu performans beslenmesi ve sürdürülebilir makro koçluğu sertifikası.\"},{\"title\":\"FRC Mobility Specialist\",\"issuer\":\"Functional Range Conditioning\",\"code\":\"FRC-1928\",\"year\":\"2022\",\"desc\":\"Eklem mobilitesi, doku dayanıklılığı ve aktif toparlanma uzmanlık belgesi.\"}]'),
(62, 25, '_bs_weekly_schedule', '{\"Pzt\":[\"08:00\",\"15:00\",\"18:30\"],\"Sal\":[\"09:30\",\"13:30\",\"17:00\"],\"Çar\":[\"08:00\",\"15:00\",\"18:30\"],\"Per\":[\"09:30\",\"13:30\",\"17:00\"],\"Cum\":[\"11:00\",\"15:00\"],\"Cmt\":[\"10:00\",\"15:00\"]}'),
(63, 26, '_thumbnail_id', '5'),
(64, 26, '_bs_mode', 'bireysel'),
(65, 26, '_bs_price', '12800'),
(66, 26, '_bs_sessions', '8'),
(67, 26, '_bs_duration', '60 Dakika / Seans'),
(68, 26, '_bs_days', 'Pazartesi – Pazar (Esnek Randevu)'),
(69, 26, '_bs_time_slots', '08:00, 09:30, 11:00, 13:30, 15:00, 17:00, 18:30, 20:00'),
(70, 26, '_bs_level', 'Tüm Seviyeler • Kişiye Özel'),
(71, 26, '_bs_capacity', '1'),
(72, 26, '_bs_scope_items', 'InBody 3D vücut kompozisyon analizi ve postür taraması\nHaftalık kişiselleştirilmiş kuvvet ve hipertrofi reçetesi\nMakro beslenme rehberi ve antrenman sonrası Fit Kafe shake indirimi\nÜcretsiz kapalı vale otopark ve VIP soyunma dolabı'),
(73, 27, '_thumbnail_id', '5'),
(74, 27, '_bs_mode', 'bireysel'),
(75, 27, '_bs_price', '23600'),
(76, 27, '_bs_sessions', '16'),
(77, 27, '_bs_duration', '65 Dakika / Seans'),
(78, 27, '_bs_days', 'Haftanın 7 Günü Esnek Planlama'),
(79, 27, '_bs_time_slots', '08:00, 09:30, 11:00, 15:00, 17:00, 18:30'),
(80, 27, '_bs_level', 'Orta – İleri Seviye'),
(81, 27, '_bs_capacity', '1'),
(82, 27, '_bs_scope_items', '16 birebir kişisel antrenman seansı\n2 haftada bir biyometrik ilerleme raporu\nKişiye özel makro & suplement planlaması\n4 adet ücretsiz Recovery Sauna & Buz Banyosu hakkı'),
(83, 28, '_thumbnail_id', '5'),
(84, 28, '_bs_mode', 'bireysel'),
(85, 28, '_bs_price', '1850'),
(86, 28, '_bs_sessions', '1'),
(87, 28, '_bs_duration', '60 Dakika'),
(88, 28, '_bs_days', 'Her Gün'),
(89, 28, '_bs_time_slots', '08:00, 11:00, 15:00, 18:30'),
(90, 28, '_bs_level', 'Başlangıç – İleri'),
(91, 28, '_bs_capacity', '1'),
(92, 28, '_bs_scope_items', 'Birebir teknik form ve kuvvet ölçümü\nHedefe özel 60 dakikalık tam antrenman\nDuş, havlu ve soyunma odası kullanımı dahil'),
(93, 29, '_thumbnail_id', '6'),
(94, 29, '_bs_mode', 'grupsal'),
(95, 29, '_bs_price', '6400'),
(96, 29, '_bs_sessions', '8'),
(97, 29, '_bs_duration', '50 Dakika'),
(98, 29, '_bs_days', 'Pazartesi, Çarşamba, Cuma, Cumartesi'),
(99, 29, '_bs_time_slots', '09:30, 11:00, 18:30'),
(100, 29, '_bs_level', 'Her Seviyeye Uygun'),
(101, 29, '_bs_capacity', '6'),
(102, 29, '_bs_scope_items', 'Matte siyah profesyonel reformer ekipmanlarıyla çalışma\nOmurga hizalama ve nefes tekniği koçluğu\nMaksimum 6 katılımcı ile birebir eğitmen gözlemi'),
(103, 30, '_thumbnail_id', '6'),
(104, 30, '_bs_mode', 'grupsal'),
(105, 30, '_bs_price', '5900'),
(106, 30, '_bs_sessions', '12'),
(107, 30, '_bs_duration', '55 Dakika'),
(108, 30, '_bs_days', 'Salı, Perşembe, Cumartesi'),
(109, 30, '_bs_time_slots', '17:00, 18:30, 20:00'),
(110, 30, '_bs_level', 'Dinamik / Yüksek Tempo'),
(111, 30, '_bs_capacity', '10'),
(112, 30, '_bs_scope_items', 'Yüksek kalori yakımı ve VO2Max gelişimi\nTakım enerjisiyle fonksiyonel istasyon antrenmanları\nAntrenman sonrası elektrolit ikramı'),
(113, 31, '_thumbnail_id', '6'),
(114, 31, '_bs_mode', 'grupsal'),
(115, 31, '_bs_price', '3200'),
(116, 31, '_bs_sessions', '4'),
(117, 31, '_bs_duration', '50 Dakika'),
(118, 31, '_bs_days', 'Cuma, Pazar'),
(119, 31, '_bs_time_slots', '11:00, 15:00'),
(120, 31, '_bs_level', 'Düşük Etki / Recovery'),
(121, 31, '_bs_capacity', '8'),
(122, 31, '_bs_scope_items', 'Aktif eklem mobilitesi ve esneme protokolleri\nDiyafram nefesi ve sinir sistemi regülasyonu\nKonaklama katı misafirleri için ideal akşam/sabah rutini'),
(123, 32, '_thumbnail_id', '5'),
(124, 32, '_bs_area', '480'),
(125, 32, '_bs_capacity', '35'),
(126, 32, '_bs_hourly_rate', '4500'),
(127, 32, '_bs_equipment', '6x Eleiko Squat Rack, 50 kg’a kadar kalibreli dambıl seti, SkiErg, Assault Bike, 25m sprint kızak pisti.'),
(128, 33, '_thumbnail_id', '6'),
(129, 33, '_bs_area', '180'),
(130, 33, '_bs_capacity', '10'),
(131, 33, '_bs_hourly_rate', '3200'),
(132, 33, '_bs_equipment', '6x Matte Black Reformer, İsveç duvar barları, kettlebell seti, profesyonel ses sistemi.'),
(133, 34, '_thumbnail_id', '5'),
(134, 34, '_bs_area', '95'),
(135, 34, '_bs_capacity', '4'),
(136, 34, '_bs_hourly_rate', '2600'),
(137, 34, '_bs_equipment', 'Dual Cable Tower, Power Rack, ayna duvarı, akıllı LED sahne aydınlatması ve özel duş erişimi.'),
(138, 35, '_thumbnail_id', '7'),
(139, 35, '_bs_floor', '3. Kat (Konaklama Katı)'),
(140, 35, '_bs_capacity', '2'),
(141, 35, '_bs_nightly_rate', '3900'),
(142, 35, '_bs_recovery_features', 'Ortopedik sporcu yatağı ve uyku sıcaklığı kontrolü\nOda içi esneme matı ve masaj tabancası\nDoğrudan asansörle 1. kat PT stüdyosuna geçiş\nOpsiyonel organik kahvaltı ve Fit Kafe oda servisi'),
(143, 36, '_thumbnail_id', '7'),
(144, 36, '_bs_floor', '3. Kat (Konaklama Katı)'),
(145, 36, '_bs_capacity', '2'),
(146, 36, '_bs_nightly_rate', '5600'),
(147, 36, '_bs_recovery_features', 'Özel spa banyosu ve aromaterapi buhar duşu\nGünlük 1 adet recovery sauna geçiş önceliği\nKişiye özel uyku ve sirkadiyen aydınlatma modu\nKompresyon bacak botu (Normatec) oda içi kullanım'),
(148, 37, '_thumbnail_id', '7'),
(149, 37, '_bs_floor', '4. Kat (VIP Teras Katı)'),
(150, 37, '_bs_capacity', '4'),
(151, 37, '_bs_nightly_rate', '8400'),
(152, 37, '_bs_recovery_features', 'Panoramik şehir terası ve özel dinlenme salonu\nSüit içi özel stretching & kardiyo köşesi\nVIP Vale Otopark ve öncelikli antrenör takvimi\nFit Kafe’den günlük makro menü danışmanlığı'),
(153, 38, '_thumbnail_id', '5'),
(154, 39, '_thumbnail_id', '5'),
(155, 40, '_thumbnail_id', '8'),
(162, 1, '_wp_old_slug', 'merhaba-dunya__trashed'),
(163, 1, '_edit_lock', '1795628970:1'),
(164, 1, '_wp_trash_meta_status', 'publish'),
(165, 1, '_wp_trash_meta_time', '1795628977'),
(166, 1, '_wp_desired_post_slug', 'merhaba-dunya'),
(167, 1, '_wp_trash_meta_comments_status', 'a:1:{i:1;s:1:\"1\";}'),
(168, 13, '_edit_lock', '1795629041:1');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_posts`
--

CREATE TABLE `wp_posts` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `post_author` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `post_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_date_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_content` longtext NOT NULL,
  `post_title` text NOT NULL,
  `post_excerpt` text NOT NULL,
  `post_status` varchar(20) NOT NULL DEFAULT 'publish',
  `comment_status` varchar(20) NOT NULL DEFAULT 'open',
  `ping_status` varchar(20) NOT NULL DEFAULT 'open',
  `post_password` varchar(255) NOT NULL DEFAULT '',
  `post_name` varchar(200) NOT NULL DEFAULT '',
  `to_ping` text NOT NULL,
  `pinged` text NOT NULL,
  `post_modified` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_modified_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_content_filtered` longtext NOT NULL,
  `post_parent` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `guid` varchar(255) NOT NULL DEFAULT '',
  `menu_order` int(11) NOT NULL DEFAULT 0,
  `post_type` varchar(20) NOT NULL DEFAULT 'post',
  `post_mime_type` varchar(100) NOT NULL DEFAULT '',
  `comment_count` bigint(20) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_posts`
--

INSERT INTO `wp_posts` (`ID`, `post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `guid`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`) VALUES
(1, 1, '2026-11-25 13:01:32', '2026-11-25 10:01:32', '<!-- wp:paragraph -->\n<p>WordPress&#8217;e hoş geldiniz. Bu sizin ilk yazınız. Bu yazıyı düzenleyin ya da silin. Sonra yazmaya başlayın!</p>\n<!-- /wp:paragraph -->', 'Merhaba dünya!', '', 'trash', 'open', 'open', '', 'merhaba-dunya__trashed', '', '', '2026-11-25 20:49:37', '2026-11-25 17:49:37', '', 0, 'http://localhost/BasarSpor/?p=1', 0, 'post', '', 1),
(2, 1, '2026-11-25 13:01:32', '2026-11-25 10:01:32', '<!-- wp:paragraph -->\n<p>Bu bir örnek sayfadır. Bir blog yazısından farklıdır çünkü belirli bir yerde sabit olarak kalır ve temanızın gezinme menüsünde görüntülenir (çoğu tema destekler). Bir çok insan potansiyel ziyaretçilerini karşılamak için bir Hakkında sayfası kullanır. Şuna benzeyen bir şey olabilir:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">\n<!-- wp:paragraph -->\n<p>Merhaba! Gündüzleri bisikletli kurye, geceleri ise hevesli bir aktörüm, burası da benim sitem. İstanbul&#8217;da yaşıyorum, Bıdık isminde harika bir köpeğim var ve pi&#241;a colada içmeyi seviyorum. (Ve yağmura yakalanmayı.)</p>\n<!-- /wp:paragraph -->\n</blockquote>\n<!-- /wp:quote -->\n\n<!-- wp:paragraph -->\n<p>…ya da bunun gibi bir şeyler:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">\n<!-- wp:paragraph -->\n<p>XYZ firması 1971 yılında kurulmuştur ve kurulduğundan bu yana kaliteli şeyler üretmektedir. Gotham şehrinde konuşlanmış olan XYZ firması 2.000 üzerinde çalışanı ile Gotham şehri için her şeyin en iyisini yapmaya çalışmaktadır.</p>\n<!-- /wp:paragraph -->\n</blockquote>\n<!-- /wp:quote -->\n\n<!-- wp:paragraph -->\n<p>Yeni bir WordPress kullanıcısı olarak öncelikle <a href=\"http://localhost/BasarSpor/wp-admin/\">Başlangıç ekranına</a> gidip bu sayfayı silerek kendi sayfalarınızı oluşturmalısınız. İyi eğlenceler!</p>\n<!-- /wp:paragraph -->', 'Örnek sayfa', '', 'publish', 'closed', 'open', '', 'ornek-sayfa', '', '', '2026-11-25 13:01:32', '2026-11-25 10:01:32', '', 0, 'http://localhost/BasarSpor/?page_id=2', 0, 'page', '', 0),
(3, 1, '2026-11-25 13:01:32', '2026-11-25 10:01:32', '<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Biz kimiz</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Önerilen metin: </strong>Sitemizin adresi: http://localhost/BasarSpor.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Yorumlar</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Önerilen metin: </strong>Ziyaretçiler sitede yorum yaptığında, yorum formunda görüntülenen verilerin yanında istenmeyen yorumların algılanmasına yardımcı olacak ziyaretçi IP adresi ve tarayıcı bilgilerini de toplarız.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>Gravatar hizmetine, kullanıp kullanmadığınızı görmek için e-posta adresinizden oluşturulmuş anonimleştirilmiş bir metin (karma olarak da adlandırılır) gönderilebilir. Gravatar hizmetinin gizlilik ilkesi şu adreste bulunabilir: https://automattic.com/privacy/. Yorumunuzun onaylanmasından sonra profil görseliniz yorumunuzla birlikte herkese görüntülenir.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Ortamlar</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Önerilen metin: </strong>Sitenize görselleri yüklüyorsanız, gömülmüş konum verileri (EXIF GPS) bulunan görseller yüklemekten kaçınmalısınız. Site ziyaretçileri, sitedeki görselleri indirip içindeki konum bilgilerini öğrenebilir.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Çerezler</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Önerilen metin: </strong>Sitemizde bir yorum yaparsanız, adınızın, e-posta adresinizin ve site adresinizin çerezlere kaydedilmesini seçebilirsiniz. Bunlar size kolaylık sağlamak içindir. Böylece başka bir yorum yaptığınızda bilgilerinizi yeniden yazmanız gerekmez. Bu çerezler bir yıl saklanır.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>Oturum açma sayfamızı ziyaret ederseniz, tarayıcınızın çerezleri kabul edip etmediğini belirlemek için geçici bir çerez ayarlayacağız. Bu çerezde herhangi bir kişisel veri bulunmaz ve tarayıcınızı kapattığınızda yok edilir.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>Oturum açtığınızda, oturum açma bilgilerinizi ve ekran görüntüleme seçiminizi kaydetmek için birkaç çerez kaydedeceğiz. Oturum açma çerezleri iki gün ve ekran seçenekleri çerezleri bir yıl boyunca tutulur. &quot;Beni hatırla&quot; seçeneğini seçerseniz, oturumunuz iki hafta boyunca etkin kalır. Hesabınızın oturumunu kapatırsanz, oturum açma çerezleri kaldırılır.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>Bir yazıyı düzenler ya da yayınlarsanız tarayıcınıza ek bir çerez kaydedilir. Bu çerezde herhangi bir kişisel veri bulunmaz ve yalnızca düzenlediğiniz yazının kimliği bulunur. 1 gün sonra zaman aşımına uğrar.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Diğer sitelerden gömülen içerik</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Önerilen metin: </strong>Bu sitedeki yazılarda gömülü içerik (videolar, görseller, yazılar gibi) bulunabilir. Diğer sitelerden gömülen içerikler, ziyaretçi diğer siteyi ziyaret ettiğindeki ile aynı şekilde davranır.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>Bu siteler sizin hakkınızda veriler toplayabilir, çerezler kullanabilir, üçüncü taraflarca gömülmüş izlemeler yapabilir ve gömülü içeriklerle etkileşiminizi izleyebilir. Bir hesabınız varsa ve bu sitede oturum açtıysanız, gömülen içerikle etkleşiminiz izlenebilir.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Verinizi kimlerle paylaşıyoruz</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Önerilen metin: </strong>Parola sıfırlama isteğinde bulunduğunuzda, IP adresiniz sıfırlama e-postasına eklenir.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Verilerinizi ne süreyle tutuyoruz</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Önerilen metin: </strong>Bir yorum yaparsanız, yorum ve üst verileri süresiz olarak saklanır. Böylece, sonraki yorumlarınızı onay sırasına almak yerine otomatik olarak tanıyabilir ve onaylayabiliriz.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>Sitemizde hesap açan kullanıcılar için (varsa) kullanıcı profilinde verdikleri kişisel bilgileri de saklarız. Tüm kullanıcılar kişisel bilgilerini istedikleri zaman görebilir, düzenleyebilir ya da silebilir (kullanıcı adını değiştirmek dışında). Site yöneticileri de bu bilgileri görebilir ve düzenleyebilir.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Verileriniz üzerindeki haklarınız neler</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Önerilen metin: </strong>Bu sitede bir hesabınız veya yorumlarınız varsa, bize verdiğiniz veriler ile birlikte, hakkınızda tuttuğumuz kişisel verileri dosya olarak dışa aktarmak isteyebilirsiniz. Ayrıca, sizinle ilgili tuttuğumuz tüm kişisel verilerin silinmesini de isteyebilirsiniz. Silinecek veriler, idari, yasal veya güvenlik amaçlarıyla tutmak zorunda olduğumuz verileri kapsamaz.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Verilerinizin gönderildiği yer</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Önerilen metin: </strong>Ziyaretçi yorumları otomatik istenmeyen yorum algılama hizmeti ile kontrol edilebilir.</p>\n<!-- /wp:paragraph -->\n', 'Gizlilik Politikası', '', 'draft', 'closed', 'open', '', 'gizlilik-ilkesi', '', '', '2026-11-25 13:01:32', '2026-11-25 10:01:32', '', 0, 'http://localhost/BasarSpor/?page_id=3', 0, 'page', '', 0),
(4, 0, '2026-11-25 13:01:40', '2026-11-25 10:01:40', '<!-- wp:page-list /-->', 'Gezinme', '', 'publish', 'closed', 'closed', '', 'navigation', '', '', '2026-11-25 13:01:40', '2026-11-25 10:01:40', '', 0, 'http://localhost/BasarSpor/index.php/2026/11/25/navigation/', 0, 'wp_navigation', '', 0),
(5, 0, '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 'hero-salon', '', 'inherit', 'open', 'closed', '', 'hero-salon', '', '', '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 0, '/wp-content/uploads/2026/11/hero-salon.jpg', 0, 'attachment', 'image/jpeg', 0),
(6, 0, '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 'salon-studyo', '', 'inherit', 'open', 'closed', '', 'salon-studyo', '', '', '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 0, '/wp-content/uploads/2026/11/salon-studyo.jpg', 0, 'attachment', 'image/jpeg', 0),
(7, 0, '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 'konaklama-suite', '', 'inherit', 'open', 'closed', '', 'konaklama-suite', '', '', '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 0, '/wp-content/uploads/2026/11/konaklama-suite.jpg', 0, 'attachment', 'image/jpeg', 0),
(8, 0, '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 'kafe-lounge', '', 'inherit', 'open', 'closed', '', 'kafe-lounge', '', '', '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 0, '/wp-content/uploads/2026/11/kafe-lounge.jpg', 0, 'attachment', 'image/jpeg', 0),
(9, 0, '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 'trainer-1', '', 'inherit', 'open', 'closed', '', 'trainer-1', '', '', '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 0, '/wp-content/uploads/2026/11/trainer-1.jpg', 0, 'attachment', 'image/jpeg', 0),
(10, 0, '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 'trainer-2', '', 'inherit', 'open', 'closed', '', 'trainer-2', '', '', '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 0, '/wp-content/uploads/2026/11/trainer-2.jpg', 0, 'attachment', 'image/jpeg', 0),
(11, 0, '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 'trainer-3', '', 'inherit', 'open', 'closed', '', 'trainer-3', '', '', '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 0, '/wp-content/uploads/2026/11/trainer-3.jpg', 0, 'attachment', 'image/jpeg', 0),
(12, 0, '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 'trainer-4', '', 'inherit', 'open', 'closed', '', 'trainer-4', '', '', '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 0, '/wp-content/uploads/2026/11/trainer-4.jpg', 0, 'attachment', 'image/jpeg', 0),
(13, 1, '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 'Ana Sayfa', '', 'publish', 'closed', 'closed', '', 'ana-sayfa', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/ana-sayfa/', 0, 'page', '', 0),
(14, 1, '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 'PT Eğitmenler &amp; Dersler', '', 'publish', 'closed', 'closed', '', 'pt-ve-dersler', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/pt-ve-dersler/', 0, 'page', '', 0),
(15, 1, '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 'Antrenörler', '', 'publish', 'closed', 'closed', '', 'antrenorler', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/antrenorler/', 0, 'page', '', 0),
(16, 1, '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 'Salonlar &amp; Konaklama Katı', '', 'publish', 'closed', 'closed', '', 'salon-ve-konaklama', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/salon-ve-konaklama/', 0, 'page', '', 0),
(17, 1, '2026-11-25 13:01:42', '2026-11-25 10:01:42', '', 'Tesis Olanakları &amp; Fit Kafe', '', 'publish', 'closed', 'closed', '', 'tesis-olanaklari', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/tesis-olanaklari/', 0, 'page', '', 0),
(18, 1, '2026-11-25 13:01:43', '2026-11-25 10:01:43', '', 'Online Rezervasyon', '', 'publish', 'closed', 'closed', '', 'rezervasyon', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/rezervasyon/', 0, 'page', '', 0),
(19, 1, '2026-11-25 13:01:43', '2026-11-25 10:01:43', '', 'Üyelik Giriş &amp; Kayıt', '', 'publish', 'closed', 'closed', '', 'uyelik-giris', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/uyelik-giris/', 0, 'page', '', 0),
(20, 1, '2026-11-25 13:01:43', '2026-11-25 10:01:43', '', 'Hesabım &amp; Bildirimler', '', 'publish', 'closed', 'closed', '', 'hesabim', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/hesabim/', 0, 'page', '', 0),
(21, 1, '2026-11-25 13:01:43', '2026-11-25 10:01:43', '', 'Erişilebilirlik İşlemleri', '', 'publish', 'closed', 'closed', '', 'erisebilirlik', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/erisebilirlik/', 0, 'page', '', 0),
(22, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Gazi Üniversitesi Spor Bilimleri Fakültesi mezunu. 11 yıldır profesyonel atletik performans, kuvvet gelişimi ve vücut kompozisyonu koçluğu yapmaktadır. Milli takım altyapı sporcuları ve yöneticiler için yüksek verimli antrenman protokolleri tasarlar.', 'Kerem Başar', '', 'publish', 'closed', 'closed', '', 'kerem-basar', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/antrenor/kerem-basar/', 0, 'bs_trainer', '', 0),
(23, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Hacettepe Üniversitesi Fizyoterapi ve Rehabilitasyon kökenli klinik reformer pilates ve omurga sağlığı uzmanı. Postür bozuklukları, sakatlık sonrası güçlenme ve nefes koordinasyonu üzerine 9 yıllık stüdyo tecrübesine sahiptir.', 'Elif Aksoy', '', 'publish', 'closed', 'closed', '', 'elif-aksoy', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/antrenor/elif-aksoy/', 0, 'bs_trainer', '', 0),
(24, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Yüksek yoğunluklu metabolik kondisyon (HIIT), ketlebells, fonksiyonel arena ve yağ yakım programları direktörü. Grup derslerinde yüksek motivasyon ve kalp ritmi bölgesi (Zone 2-5) takibiyle maksimum verim sağlar.', 'Mert Demirtaş', '', 'publish', 'closed', 'closed', '', 'mert-demirtas', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/antrenor/mert-demirtas/', 0, 'bs_trainer', '', 0),
(25, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Spor beslenmesi, makro planlama, konaklamalı recovery kampları ve mobilite uzmanı. Başar Fit Kafe menüsünün besin değerlerini denetler; konaklama misafirlerinin uyku-beslenme-antrenman üçgenini yönetir.', 'Zeynep Yılmaz', '', 'publish', 'closed', 'closed', '', 'zeynep-yilmaz', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/antrenor/zeynep-yilmaz/', 0, 'bs_trainer', '', 0),
(26, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Tamamen size özel antrenman programı, vücut analizi ve birebir antrenör eşliğinde kuvvet/hipertrofi gelişimi.', 'Elite Bireysel PT (8 Seans Paketi)', '', 'publish', 'closed', 'closed', '', 'birebir-elite-pt-8', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/program/birebir-elite-pt-8/', 0, 'bs_program', '', 0),
(27, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', '8 haftalık kapsamlı fiziksel dönüşüm, kuvvet artışı, mobilite ve her 4 seansta bir recovery sauna seansı.', 'Pro Dönüşüm PT (16 Seans + Recovery)', '', 'publish', 'closed', 'closed', '', 'birebir-donusum-16', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/program/birebir-donusum-16/', 0, 'bs_program', '', 0),
(28, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Tanışma veya konaklama süresince tek günlük yüksek odaklı kişisel antrenman deneyimi.', 'Tek Seans Bireysel PT &amp; Değerlendirme', '', 'publish', 'closed', 'closed', '', 'bireysel-tek-seans', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/program/bireysel-tek-seans/', 0, 'bs_program', '', 0),
(29, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Maksimum 6 kişilik reformer stüdyosunda core stabilizasyonu, esneklik ve duruş düzeltme odaklı grup seansları.', 'Butik Reformer Pilates (8 Grup Dersi)', '', 'publish', 'closed', 'closed', '', 'grupsal-reformer-pilates', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/program/grupsal-reformer-pilates/', 0, 'bs_program', '', 0),
(30, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Nabız monitörlü metabolik kondisyon, kızak itme, kettlebell ve dayanıklılık devresi.', 'Athletic HIIT &amp; Kondisyon Kulübü (12 Ders)', '', 'publish', 'closed', 'closed', '', 'grupsal-athletic-hiit', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/program/grupsal-athletic-hiit/', 0, 'bs_program', '', 0),
(31, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Yoğun hafta sonrası eklem açıklığı, fasya gevşetme ve derin nefes odaklı toparlanma dersleri.', 'Recovery Mobility &amp; Breathwork (4 Seans)', '', 'publish', 'closed', 'closed', '', 'grupsal-recovery-mobility', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/program/grupsal-recovery-mobility/', 0, 'bs_program', '', 0),
(32, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Olimpik serbest ağırlıklar, özel üretim squat rack istasyonları ve şampanya altın aydınlatmalı prestijli ana antrenman alanı.', 'Ana Güç &amp; Performans Salonu', '', 'publish', 'closed', 'closed', '', 'ana-performans-salonu', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/salon/ana-performans-salonu/', 0, 'bs_hall', '', 0),
(33, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Akustik ahşap panelli, gün ışığı alan ve özel çekim veya butik grup seansları için saatlik kiralanabilen sakin stüdyo.', 'Reformer &amp; Mobilite Stüdyosu', '', 'publish', 'closed', 'closed', '', 'reformer-mobilite-studyosu', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/salon/reformer-mobilite-studyosu/', 0, 'bs_hall', '', 0),
(34, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Tamamen dış dünyadan izole, kişisel antrenman, içerik çekimi veya özel sporcu kampı için tek grupluk lüks salon.', 'VIP İzole PT &amp; Çekim Salonu', '', 'publish', 'closed', 'closed', '', 'vip-izole-pt-box', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/salon/vip-izole-pt-box/', 0, 'bs_hall', '', 0),
(35, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Antrenman sonrası hızlı toparlanma için ergonomik ortopedik yatak, karartma perdeleri ve ses yalıtımıyla tasarlanmış konaklama odası.', 'Performans Deluxe Sporcu Odası', '', 'publish', 'closed', 'closed', '', 'performans-deluxe-oda', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/konaklama-odasi/performans-deluxe-oda/', 0, 'bs_room', '', 0),
(36, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Geniş dinlenme lounge alanı, özel yağmur duşu, buz terapi küveti erişimi ve yüksek proteinli ikram barı içeren süit.', 'Recovery Spa Süit', '', 'publish', 'closed', 'closed', '', 'recovery-spa-suit', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/konaklama-odasi/recovery-spa-suit/', 0, 'bs_room', '', 0),
(37, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Özel teras, ayrı dinlenme odası, VIP vale otopark önceliği ve kamp dönemleri için tam donanımlı en üst kat süiti.', 'Başar VIP Atletik Penthouse', '', 'publish', 'closed', 'closed', '', 'basar-vip-penthouse', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/konaklama-odasi/basar-vip-penthouse/', 0, 'bs_room', '', 0),
(38, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Akıllı NFC dolaplar, ozon hijyeni, yağmur duşları ve organik bakım ürünleri.', 'VIP Soyunma Odaları &amp; Spa Duşları', '', 'publish', 'closed', 'closed', '', 'soyunma-odasi-dus', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/bs_facility/soyunma-odasi-dus/', 0, 'bs_facility', '', 0),
(39, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', '45 araçlık plaka tanımalı güvenli garaj ve elektrikli araç şarj ünitesi.', 'Kapalı Otopark &amp; Vale Hizmeti', '', 'publish', 'closed', 'closed', '', 'kapali-vale-otopark', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/bs_facility/kapali-vale-otopark/', 0, 'bs_facility', '', 0),
(40, 0, '2026-11-25 13:01:43', '2026-11-25 10:01:43', 'Makro hesaplı gurme kaseler, protein shake barı ve canlı masa doluluk takibi.', 'Başar Fit Kafe &amp; Protein Lounge', '', 'publish', 'closed', 'closed', '', 'basar-fit-kafe', '', '', '2026-11-25 13:58:28', '2026-11-25 10:58:28', '', 0, 'http://localhost/BasarSpor/index.php/bs_facility/basar-fit-kafe/', 0, 'bs_facility', '', 0),
(41, 0, '2026-11-25 13:02:35', '2026-11-25 10:02:35', '', 'Ana Sayfa', '', 'inherit', 'closed', 'closed', '', '13-revision-v1', '', '', '2026-11-25 13:02:35', '2026-11-25 10:02:35', '', 13, 'http://localhost/BasarSpor/?p=41', 0, 'revision', '', 0),
(42, 0, '2026-11-25 13:02:35', '2026-11-25 10:02:35', '', 'PT Eğitmenler &amp; Dersler', '', 'inherit', 'closed', 'closed', '', '14-revision-v1', '', '', '2026-11-25 13:02:35', '2026-11-25 10:02:35', '', 14, 'http://localhost/BasarSpor/?p=42', 0, 'revision', '', 0),
(43, 0, '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 'Antrenörler', '', 'inherit', 'closed', 'closed', '', '15-revision-v1', '', '', '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 15, 'http://localhost/BasarSpor/?p=43', 0, 'revision', '', 0),
(44, 0, '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 'Salonlar &amp; Konaklama Katı', '', 'inherit', 'closed', 'closed', '', '16-revision-v1', '', '', '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 16, 'http://localhost/BasarSpor/?p=44', 0, 'revision', '', 0),
(45, 0, '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 'Tesis Olanakları &amp; Fit Kafe', '', 'inherit', 'closed', 'closed', '', '17-revision-v1', '', '', '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 17, 'http://localhost/BasarSpor/?p=45', 0, 'revision', '', 0),
(46, 0, '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 'Online Rezervasyon', '', 'inherit', 'closed', 'closed', '', '18-revision-v1', '', '', '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 18, 'http://localhost/BasarSpor/?p=46', 0, 'revision', '', 0),
(47, 0, '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 'Üyelik Giriş &amp; Kayıt', '', 'inherit', 'closed', 'closed', '', '19-revision-v1', '', '', '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 19, 'http://localhost/BasarSpor/?p=47', 0, 'revision', '', 0),
(48, 0, '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 'Hesabım &amp; Bildirimler', '', 'inherit', 'closed', 'closed', '', '20-revision-v1', '', '', '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 20, 'http://localhost/BasarSpor/?p=48', 0, 'revision', '', 0),
(49, 0, '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 'Erişilebilirlik İşlemleri', '', 'inherit', 'closed', 'closed', '', '21-revision-v1', '', '', '2026-11-25 13:02:36', '2026-11-25 10:02:36', '', 21, 'http://localhost/BasarSpor/?p=49', 0, 'revision', '', 0),
(51, 1, '2026-11-25 20:49:13', '2026-11-25 17:49:13', '<!-- wp:paragraph -->\n<p>WordPress&#8217;e hoş geldiniz. Bu sizin ilk yazınız. Bu yazıyı düzenleyin ya da silin. Sonra yazmaya başlayın!</p>\n<!-- /wp:paragraph -->', 'Merhaba dünya!', '', 'inherit', 'closed', 'closed', '', '1-revision-v1', '', '', '2026-11-25 20:49:13', '2026-11-25 17:49:13', '', 1, 'http://localhost/BasarSpor/?p=51', 0, 'revision', '', 0),
(52, 1, '2026-11-25 20:49:29', '2026-11-25 17:49:29', '{\"version\": 3, \"isGlobalStylesUserThemeJSON\": true }', 'Custom Styles', '', 'publish', 'closed', 'closed', '', 'wp-global-styles-basar-spor', '', '', '2026-11-25 20:49:29', '2026-11-25 17:49:29', '', 0, 'http://localhost/BasarSpor/wp-global-styles-basar-spor/', 0, 'wp_global_styles', '', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_termmeta`
--

CREATE TABLE `wp_termmeta` (
  `meta_id` bigint(20) UNSIGNED NOT NULL,
  `term_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_terms`
--

CREATE TABLE `wp_terms` (
  `term_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL DEFAULT '',
  `slug` varchar(200) NOT NULL DEFAULT '',
  `term_group` bigint(10) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_terms`
--

INSERT INTO `wp_terms` (`term_id`, `name`, `slug`, `term_group`) VALUES
(1, 'Genel', 'genel', 0),
(2, 'basar-spor', 'basar-spor', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_term_relationships`
--

CREATE TABLE `wp_term_relationships` (
  `object_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `term_taxonomy_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `term_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_term_relationships`
--

INSERT INTO `wp_term_relationships` (`object_id`, `term_taxonomy_id`, `term_order`) VALUES
(1, 1, 0),
(52, 2, 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_term_taxonomy`
--

CREATE TABLE `wp_term_taxonomy` (
  `term_taxonomy_id` bigint(20) UNSIGNED NOT NULL,
  `term_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `taxonomy` varchar(32) NOT NULL DEFAULT '',
  `description` longtext NOT NULL,
  `parent` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `count` bigint(20) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_term_taxonomy`
--

INSERT INTO `wp_term_taxonomy` (`term_taxonomy_id`, `term_id`, `taxonomy`, `description`, `parent`, `count`) VALUES
(1, 1, 'category', '', 0, 0),
(2, 2, 'wp_theme', '', 0, 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_usermeta`
--

CREATE TABLE `wp_usermeta` (
  `umeta_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_usermeta`
--

INSERT INTO `wp_usermeta` (`umeta_id`, `user_id`, `meta_key`, `meta_value`) VALUES
(1, 1, 'nickname', 'basar_admin'),
(2, 1, 'first_name', ''),
(3, 1, 'last_name', ''),
(4, 1, 'description', ''),
(5, 1, 'rich_editing', 'true'),
(6, 1, 'syntax_highlighting', 'true'),
(7, 1, 'infinite_scrolling', 'true'),
(8, 1, 'comment_shortcuts', 'false'),
(9, 1, 'admin_color', 'modern'),
(10, 1, 'use_ssl', '0'),
(11, 1, 'show_admin_bar_front', 'true'),
(12, 1, 'locale', ''),
(13, 1, 'wp_capabilities', 'a:1:{s:13:\"administrator\";b:1;}'),
(14, 1, 'wp_user_level', '10'),
(15, 1, 'dismissed_wp_pointers', ''),
(16, 1, 'show_welcome_panel', '0'),
(17, 2, 'nickname', 'ibrahim'),
(18, 2, 'first_name', 'İbrahim'),
(19, 2, 'last_name', ''),
(20, 2, 'description', ''),
(21, 2, 'rich_editing', 'true'),
(22, 2, 'syntax_highlighting', 'true'),
(23, 2, 'infinite_scrolling', 'true'),
(24, 2, 'comment_shortcuts', 'false'),
(25, 2, 'admin_color', 'modern'),
(26, 2, 'use_ssl', '0'),
(27, 2, 'show_admin_bar_front', 'true'),
(28, 2, 'locale', ''),
(29, 2, 'wp_capabilities', 'a:1:{s:10:\"subscriber\";b:1;}'),
(30, 2, 'wp_user_level', '0'),
(31, 2, 'dismissed_wp_pointers', ''),
(32, 2, 'bs_phone', '0532 000 00 00'),
(33, 2, 'session_tokens', 'a:11:{s:64:\"e0423393c5dc059b48e088fa9db143a7acca2cd4fccafd96a8cfff266253cb72\";a:4:{s:10:\"expiration\";i:1796813551;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:81:\"Mozilla/5.0 (Windows NT; Windows NT 10.0; tr-TR) WindowsPowerShell/5.1.26100.9818\";s:5:\"login\";i:1795603951;}s:64:\"f5e190fa07f098f59925843c84e2062a04a691737be22a392220c7e0d894c1fd\";a:4:{s:10:\"expiration\";i:1796813569;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:81:\"Mozilla/5.0 (Windows NT; Windows NT 10.0; tr-TR) WindowsPowerShell/5.1.26100.9818\";s:5:\"login\";i:1795603969;}s:64:\"7b145a190047d642533dcddd8bcf4374c3fb1bf85cfc6d4ba5f871838f75498c\";a:4:{s:10:\"expiration\";i:1796813825;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:135:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.35.1\";s:5:\"login\";i:1795604225;}s:64:\"761f8ff27ac35480b96ec331cab7c7f55a2ff527d66bf635119f8ed756447823\";a:4:{s:10:\"expiration\";i:1796817988;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:111:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36\";s:5:\"login\";i:1795608388;}s:64:\"d8bb5b5f95c7ec5a5020c4c9d5364acb3c63a0d47f80e2f85d73a4777693937c\";a:4:{s:10:\"expiration\";i:1796818291;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:11:\"curl/8.22.0\";s:5:\"login\";i:1795608691;}s:64:\"134865d95e6ebdebc0991e616da16ad3730bf7d3367769a32d835edd5e96b7c5\";a:4:{s:10:\"expiration\";i:1796825302;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:111:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36\";s:5:\"login\";i:1795615702;}s:64:\"3b25d11f9e3acc7fa5616afb63e35a974ee2f70b0844ad03442afb9ebc50a30f\";a:4:{s:10:\"expiration\";i:1796825716;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:135:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.35.1\";s:5:\"login\";i:1795616116;}s:64:\"477d3455dffa7e539e15e5abac3370a2426f0f76b23d43dddb89928159f79e3f\";a:4:{s:10:\"expiration\";i:1796825716;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:135:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.35.1\";s:5:\"login\";i:1795616116;}s:64:\"39f5291da6409ea7b5ba510117d1ac4d98ea1b3babd440c5ae4c6eb07c70bf6d\";a:4:{s:10:\"expiration\";i:1797351054;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:111:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36\";s:5:\"login\";i:1796141454;}s:64:\"b82da52c13d65d8119a332828adb072c03b9da64c84a5df1e0e9bbbf8f11b1c1\";a:4:{s:10:\"expiration\";i:1797351127;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:111:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36\";s:5:\"login\";i:1796141527;}s:64:\"195f9e73f56e87d6c420ff49c97d9f388d302ee3c3de2103ada2e9fa185f6d93\";a:4:{s:10:\"expiration\";i:1797431307;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:125:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0\";s:5:\"login\";i:1796221707;}}'),
(34, 1, 'session_tokens', 'a:12:{s:64:\"f4440ade50b5fd733c6f71f2d6b032547ca9138d69c21ee477e2e5b91da834a8\";a:4:{s:10:\"expiration\";i:1796813552;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:81:\"Mozilla/5.0 (Windows NT; Windows NT 10.0; tr-TR) WindowsPowerShell/5.1.26100.9818\";s:5:\"login\";i:1795603952;}s:64:\"fceb9b1a8e399a009b3ed05e0aac6a74072674affbb857eeb1ac322273784440\";a:4:{s:10:\"expiration\";i:1796818100;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:81:\"Mozilla/5.0 (Windows NT; Windows NT 10.0; tr-TR) WindowsPowerShell/5.1.26100.9818\";s:5:\"login\";i:1795608500;}s:64:\"d96e8df54d9460f8449b9d818aae62acb7b15022fa2998bcd43f233c160ac7ce\";a:4:{s:10:\"expiration\";i:1796818119;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:81:\"Mozilla/5.0 (Windows NT; Windows NT 10.0; tr-TR) WindowsPowerShell/5.1.26100.9818\";s:5:\"login\";i:1795608519;}s:64:\"914931b4c1e06cd52dbbe80bf557842cfb838a7089cfac57031fa178736305e8\";a:4:{s:10:\"expiration\";i:1796818213;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:11:\"curl/8.22.0\";s:5:\"login\";i:1795608613;}s:64:\"e727bbe1e3fb9c53a2441308dcb8fc9e6b97ad73865ef4ea2d3d1c13c5b997a1\";a:4:{s:10:\"expiration\";i:1796818293;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:11:\"curl/8.22.0\";s:5:\"login\";i:1795608693;}s:64:\"6c70fdaa54fe39b1a7d77dbe07755c10cc4b6e95cfbac43c3229a0733da0fbbc\";a:4:{s:10:\"expiration\";i:1796823539;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:111:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36\";s:5:\"login\";i:1795613939;}s:64:\"ee7f631836c0dd3330eb7d9f9b9f09e371646e6e2d8f59ac70e6c314a3f5a4d4\";a:4:{s:10:\"expiration\";i:1796825315;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:111:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36\";s:5:\"login\";i:1795615715;}s:64:\"02d16193814f71184764e7c5663d7c933c4be9fae35f256a71ce8b2bcf5e7f56\";a:4:{s:10:\"expiration\";i:1796825560;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:135:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.35.1\";s:5:\"login\";i:1795615960;}s:64:\"2d8beb5340644c3a61ceb7e02d58a1aa14299320335a3e8d3466003b082a9854\";a:4:{s:10:\"expiration\";i:1796825560;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:135:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.35.1\";s:5:\"login\";i:1795615960;}s:64:\"5b4978e05998b796b3d18b9d837fb8074ca9f7a4c6d3d8e3457c7e1846986d19\";a:4:{s:10:\"expiration\";i:1796825980;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:111:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36\";s:5:\"login\";i:1795616380;}s:64:\"aa780f5780486625901bb05f9ed9734245f0e91b016969c1e45c7926e236141b\";a:4:{s:10:\"expiration\";i:1796826164;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:111:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36\";s:5:\"login\";i:1795616564;}s:64:\"167ea98adc0f263351d5c19697405a267d91610b943512dc8b9b9df8c3e1a121\";a:4:{s:10:\"expiration\";i:1797351146;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:111:\"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36\";s:5:\"login\";i:1796141546;}}'),
(35, 1, 'wp_dashboard_quick_press_last_post_id', '50'),
(36, 1, 'managenav-menuscolumnshidden', 'a:5:{i:0;s:11:\"link-target\";i:1;s:11:\"css-classes\";i:2;s:3:\"xfn\";i:3;s:11:\"description\";i:4;s:15:\"title-attribute\";}'),
(37, 1, 'metaboxhidden_nav-menus', 'a:7:{i:0;s:24:\"add-post-type-bs_trainer\";i:1;s:24:\"add-post-type-bs_program\";i:2;s:21:\"add-post-type-bs_hall\";i:3;s:21:\"add-post-type-bs_room\";i:4;s:25:\"add-post-type-bs_facility\";i:5;s:12:\"add-post_tag\";i:6;s:19:\"add-bs_program_type\";}');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wp_users`
--

CREATE TABLE `wp_users` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `user_login` varchar(60) NOT NULL DEFAULT '',
  `user_pass` varchar(255) NOT NULL DEFAULT '',
  `user_nicename` varchar(50) NOT NULL DEFAULT '',
  `user_email` varchar(100) NOT NULL DEFAULT '',
  `user_url` varchar(100) NOT NULL DEFAULT '',
  `user_registered` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `user_activation_key` varchar(255) NOT NULL DEFAULT '',
  `user_status` int(11) NOT NULL DEFAULT 0,
  `display_name` varchar(250) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Tablo döküm verisi `wp_users`
--

INSERT INTO `wp_users` (`ID`, `user_login`, `user_pass`, `user_nicename`, `user_email`, `user_url`, `user_registered`, `user_activation_key`, `user_status`, `display_name`) VALUES
(1, 'admin', '$wp$2y$10$0Uyykn4dQEL4F/j54MdS9u4.NAQrDiXWMC8OqCCFi53/UA/bzrxd6', 'admin', 'admin@basarspor.local', 'http://localhost/BasarSpor', '2026-11-25 10:01:32', '', 0, 'Admin'),
(2, 'ibrahim', '$wp$2y$10$F/jbo/De1hzcC21h2snerejlmUtP99.dSWi97psjcGcyR1BoDFQFq', 'ibrahim', 'ibrahimuz060@gmail.com', '', '2026-11-25 10:01:42', '', 0, 'İbrahim');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `wp_bs_bookings`
--
ALTER TABLE `wp_bs_bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_code` (`booking_code`),
  ADD KEY `idx_user_status` (`user_id`,`status`),
  ADD KEY `idx_dates` (`booking_date`,`check_in_date`);

--
-- Tablo için indeksler `wp_bs_events`
--
ALTER TABLE `wp_bs_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Tablo için indeksler `wp_bs_notifications`
--
ALTER TABLE `wp_bs_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_read` (`user_id`,`is_read`);

--
-- Tablo için indeksler `wp_bs_presence`
--
ALTER TABLE `wp_bs_presence`
  ADD PRIMARY KEY (`session_key`),
  ADD KEY `idx_heartbeat` (`heartbeat_at`);

--
-- Tablo için indeksler `wp_bs_telemetry`
--
ALTER TABLE `wp_bs_telemetry`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `wp_commentmeta`
--
ALTER TABLE `wp_commentmeta`
  ADD PRIMARY KEY (`meta_id`),
  ADD KEY `comment_id` (`comment_id`),
  ADD KEY `meta_key` (`meta_key`(191));

--
-- Tablo için indeksler `wp_comments`
--
ALTER TABLE `wp_comments`
  ADD PRIMARY KEY (`comment_ID`),
  ADD KEY `comment_post_ID` (`comment_post_ID`),
  ADD KEY `comment_approved_date_gmt` (`comment_approved`,`comment_date_gmt`),
  ADD KEY `comment_date_gmt` (`comment_date_gmt`),
  ADD KEY `comment_parent` (`comment_parent`),
  ADD KEY `comment_author_email` (`comment_author_email`(10));

--
-- Tablo için indeksler `wp_links`
--
ALTER TABLE `wp_links`
  ADD PRIMARY KEY (`link_id`),
  ADD KEY `link_visible` (`link_visible`);

--
-- Tablo için indeksler `wp_options`
--
ALTER TABLE `wp_options`
  ADD PRIMARY KEY (`option_id`),
  ADD UNIQUE KEY `option_name` (`option_name`),
  ADD KEY `autoload` (`autoload`);

--
-- Tablo için indeksler `wp_postmeta`
--
ALTER TABLE `wp_postmeta`
  ADD PRIMARY KEY (`meta_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `meta_key` (`meta_key`(191));

--
-- Tablo için indeksler `wp_posts`
--
ALTER TABLE `wp_posts`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `post_name` (`post_name`(191)),
  ADD KEY `type_status_date` (`post_type`,`post_status`,`post_date`,`ID`),
  ADD KEY `post_parent` (`post_parent`),
  ADD KEY `post_author` (`post_author`),
  ADD KEY `type_status_author` (`post_type`,`post_status`,`post_author`);

--
-- Tablo için indeksler `wp_termmeta`
--
ALTER TABLE `wp_termmeta`
  ADD PRIMARY KEY (`meta_id`),
  ADD KEY `term_id` (`term_id`),
  ADD KEY `meta_key` (`meta_key`(191));

--
-- Tablo için indeksler `wp_terms`
--
ALTER TABLE `wp_terms`
  ADD PRIMARY KEY (`term_id`),
  ADD KEY `slug` (`slug`(191)),
  ADD KEY `name` (`name`(191));

--
-- Tablo için indeksler `wp_term_relationships`
--
ALTER TABLE `wp_term_relationships`
  ADD PRIMARY KEY (`object_id`,`term_taxonomy_id`),
  ADD KEY `term_taxonomy_id` (`term_taxonomy_id`);

--
-- Tablo için indeksler `wp_term_taxonomy`
--
ALTER TABLE `wp_term_taxonomy`
  ADD PRIMARY KEY (`term_taxonomy_id`),
  ADD UNIQUE KEY `term_id_taxonomy` (`term_id`,`taxonomy`),
  ADD KEY `taxonomy` (`taxonomy`);

--
-- Tablo için indeksler `wp_usermeta`
--
ALTER TABLE `wp_usermeta`
  ADD PRIMARY KEY (`umeta_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `meta_key` (`meta_key`(191));

--
-- Tablo için indeksler `wp_users`
--
ALTER TABLE `wp_users`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `user_login_key` (`user_login`),
  ADD KEY `user_nicename` (`user_nicename`),
  ADD KEY `user_email` (`user_email`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `wp_bs_bookings`
--
ALTER TABLE `wp_bs_bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `wp_bs_events`
--
ALTER TABLE `wp_bs_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Tablo için AUTO_INCREMENT değeri `wp_bs_notifications`
--
ALTER TABLE `wp_bs_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Tablo için AUTO_INCREMENT değeri `wp_bs_telemetry`
--
ALTER TABLE `wp_bs_telemetry`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `wp_commentmeta`
--
ALTER TABLE `wp_commentmeta`
  MODIFY `meta_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `wp_comments`
--
ALTER TABLE `wp_comments`
  MODIFY `comment_ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `wp_links`
--
ALTER TABLE `wp_links`
  MODIFY `link_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `wp_options`
--
ALTER TABLE `wp_options`
  MODIFY `option_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=286;

--
-- Tablo için AUTO_INCREMENT değeri `wp_postmeta`
--
ALTER TABLE `wp_postmeta`
  MODIFY `meta_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=169;

--
-- Tablo için AUTO_INCREMENT değeri `wp_posts`
--
ALTER TABLE `wp_posts`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- Tablo için AUTO_INCREMENT değeri `wp_termmeta`
--
ALTER TABLE `wp_termmeta`
  MODIFY `meta_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `wp_terms`
--
ALTER TABLE `wp_terms`
  MODIFY `term_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `wp_term_taxonomy`
--
ALTER TABLE `wp_term_taxonomy`
  MODIFY `term_taxonomy_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `wp_usermeta`
--
ALTER TABLE `wp_usermeta`
  MODIFY `umeta_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Tablo için AUTO_INCREMENT değeri `wp_users`
--
ALTER TABLE `wp_users`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
