-- ============================================================
-- WEB PROFILE CMS
-- Database : db_webprofile
-- Stack    : PHP Native + PDO + MySQL 8.0+
-- Charset  : utf8mb4
-- Catatan  : Ganti password seed administrator setelah login.
--            Password awal: ChangeMe123!
--            Hash di bawah adalah bcrypt untuk password tersebut.
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_webprofile
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_webprofile;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
-- 1. IDENTITAS WEBSITE
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wp_media (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  file_name VARCHAR(255) NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  file_path VARCHAR(500) NOT NULL,
  file_type VARCHAR(100) NOT NULL,
  file_extension VARCHAR(20) NOT NULL,
  file_size BIGINT UNSIGNED NOT NULL DEFAULT 0,
  alt_text VARCHAR(255) NULL,
  caption TEXT NULL,
  uploaded_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_media_file_path (file_path(191)),
  KEY idx_wp_media_type (file_type),
  KEY idx_wp_media_uploaded_by (uploaded_by),
  KEY idx_wp_media_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_site_settings (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  site_name VARCHAR(150) NOT NULL,
  site_tagline VARCHAR(255) NULL,
  site_description TEXT NULL,
  site_url VARCHAR(255) NULL,
  logo_id BIGINT UNSIGNED NULL,
  favicon_id BIGINT UNSIGNED NULL,
  email VARCHAR(150) NULL,
  phone VARCHAR(30) NULL,
  address TEXT NULL,
  copyright_text VARCHAR(255) NULL,
  timezone VARCHAR(64) NOT NULL DEFAULT 'Asia/Jakarta',
  maintenance_mode TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_wp_site_logo (logo_id),
  KEY idx_wp_site_favicon (favicon_id),
  CONSTRAINT fk_wp_site_logo FOREIGN KEY (logo_id) REFERENCES wp_media(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_wp_site_favicon FOREIGN KEY (favicon_id) REFERENCES wp_media(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. PENGGUNA, ROLE, PERMISSION
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wp_users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL,
  photo_id BIGINT UNSIGNED NULL,
  status TINYINT(1) NOT NULL DEFAULT 1,
  last_login DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_users_username (username),
  UNIQUE KEY uq_wp_users_email (email),
  KEY idx_wp_users_status (status),
  KEY idx_wp_users_photo (photo_id),
  CONSTRAINT fk_wp_users_photo FOREIGN KEY (photo_id) REFERENCES wp_media(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE wp_media
  ADD CONSTRAINT fk_wp_media_uploaded_by
  FOREIGN KEY (uploaded_by) REFERENCES wp_users(id)
  ON DELETE SET NULL ON UPDATE CASCADE;

CREATE TABLE IF NOT EXISTS wp_roles (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  role_name VARCHAR(100) NOT NULL,
  role_key VARCHAR(100) NOT NULL,
  description TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_roles_key (role_key),
  UNIQUE KEY uq_wp_roles_name (role_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_user_roles (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  role_id BIGINT UNSIGNED NOT NULL,
  assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_user_role (user_id, role_id),
  KEY idx_wp_user_roles_role (role_id),
  CONSTRAINT fk_wp_user_roles_user FOREIGN KEY (user_id) REFERENCES wp_users(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_wp_user_roles_role FOREIGN KEY (role_id) REFERENCES wp_roles(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_permissions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  permission_name VARCHAR(100) NOT NULL,
  permission_key VARCHAR(100) NOT NULL,
  description TEXT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_permissions_key (permission_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_role_permissions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  role_id BIGINT UNSIGNED NOT NULL,
  permission_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_role_permission (role_id, permission_id),
  KEY idx_wp_role_permissions_permission (permission_id),
  CONSTRAINT fk_wp_role_permissions_role FOREIGN KEY (role_id) REFERENCES wp_roles(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_wp_role_permissions_permission FOREIGN KEY (permission_id) REFERENCES wp_permissions(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. TEMA DAN KONFIGURASI TAMPILAN
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wp_theme_settings (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  theme_name VARCHAR(100) NOT NULL,
  primary_color VARCHAR(20) NOT NULL DEFAULT '#1E3A8A',
  secondary_color VARCHAR(20) NOT NULL DEFAULT '#0F766E',
  accent_color VARCHAR(20) NOT NULL DEFAULT '#F59E0B',
  background_color VARCHAR(20) NOT NULL DEFAULT '#FFFFFF',
  text_color VARCHAR(20) NOT NULL DEFAULT '#1F2937',
  font_family VARCHAR(100) NOT NULL DEFAULT 'Inter',
  heading_font VARCHAR(100) NULL,
  body_font_size VARCHAR(20) NOT NULL DEFAULT '16px',
  container_width VARCHAR(20) NOT NULL DEFAULT '1200px',
  border_radius VARCHAR(20) NOT NULL DEFAULT '8px',
  custom_css LONGTEXT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 0,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_wp_theme_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_theme_configs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  config_key VARCHAR(100) NOT NULL,
  config_value JSON NOT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_theme_config_key (config_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. HALAMAN DAN PAGE BUILDER
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wp_pages (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL,
  page_type VARCHAR(50) NOT NULL DEFAULT 'standard',
  template VARCHAR(100) NOT NULL DEFAULT 'default',
  excerpt TEXT NULL,
  meta_title VARCHAR(255) NULL,
  meta_description VARCHAR(320) NULL,
  meta_keywords VARCHAR(500) NULL,
  status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
  is_homepage TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  published_at DATETIME NULL,
  created_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_pages_slug (slug),
  KEY idx_wp_pages_status (status),
  KEY idx_wp_pages_homepage (is_homepage),
  KEY idx_wp_pages_sort (sort_order),
  KEY idx_wp_pages_created_by (created_by),
  CONSTRAINT fk_wp_pages_created_by FOREIGN KEY (created_by) REFERENCES wp_users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_page_sections (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  page_id BIGINT UNSIGNED NOT NULL,
  section_name VARCHAR(150) NOT NULL,
  section_type VARCHAR(50) NOT NULL,
  content JSON NULL,
  layout_config JSON NULL,
  background_type VARCHAR(30) NOT NULL DEFAULT 'none',
  background_value VARCHAR(255) NULL,
  custom_class VARCHAR(150) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_wp_sections_page_sort (page_id, sort_order),
  KEY idx_wp_sections_type (section_type),
  KEY idx_wp_sections_active (is_active),
  CONSTRAINT fk_wp_sections_page FOREIGN KEY (page_id) REFERENCES wp_pages(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_page_revisions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  page_id BIGINT UNSIGNED NOT NULL,
  revision_data JSON NOT NULL,
  user_id BIGINT UNSIGNED NULL,
  revision_note VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_wp_revisions_page_date (page_id, created_at),
  KEY idx_wp_revisions_user (user_id),
  CONSTRAINT fk_wp_revisions_page FOREIGN KEY (page_id) REFERENCES wp_pages(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_wp_revisions_user FOREIGN KEY (user_id) REFERENCES wp_users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. NAVIGASI
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wp_menus (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  menu_name VARCHAR(100) NOT NULL,
  menu_location VARCHAR(50) NOT NULL DEFAULT 'header',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_wp_menus_location_active (menu_location, is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_menu_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  menu_id BIGINT UNSIGNED NOT NULL,
  parent_id BIGINT UNSIGNED NULL,
  page_id BIGINT UNSIGNED NULL,
  label VARCHAR(100) NOT NULL,
  url VARCHAR(255) NULL,
  target ENUM('_self','_blank') NOT NULL DEFAULT '_self',
  icon VARCHAR(100) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY idx_wp_menu_items_menu_sort (menu_id, sort_order),
  KEY idx_wp_menu_items_parent (parent_id),
  KEY idx_wp_menu_items_page (page_id),
  CONSTRAINT fk_wp_menu_items_menu FOREIGN KEY (menu_id) REFERENCES wp_menus(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_wp_menu_items_parent FOREIGN KEY (parent_id) REFERENCES wp_menu_items(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_wp_menu_items_page FOREIGN KEY (page_id) REFERENCES wp_pages(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. KONTEN PROFIL, LAYANAN, TIM, TESTIMONI, STATISTIK
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wp_services (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL,
  icon VARCHAR(100) NULL,
  image_id BIGINT UNSIGNED NULL,
  description TEXT NULL,
  content LONGTEXT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_services_slug (slug),
  KEY idx_wp_services_status_sort (status, sort_order),
  KEY idx_wp_services_image (image_id),
  CONSTRAINT fk_wp_services_image FOREIGN KEY (image_id) REFERENCES wp_media(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_team (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  position VARCHAR(150) NULL,
  photo_id BIGINT UNSIGNED NULL,
  biography TEXT NULL,
  email VARCHAR(150) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  status TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_wp_team_status_sort (status, sort_order),
  KEY idx_wp_team_photo (photo_id),
  CONSTRAINT fk_wp_team_photo FOREIGN KEY (photo_id) REFERENCES wp_media(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_testimonials (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  person_name VARCHAR(150) NOT NULL,
  position VARCHAR(150) NULL,
  company VARCHAR(150) NULL,
  photo_id BIGINT UNSIGNED NULL,
  testimonial TEXT NOT NULL,
  rating TINYINT UNSIGNED NULL,
  sort_order INT NOT NULL DEFAULT 0,
  status TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_wp_testimonials_status_sort (status, sort_order),
  KEY idx_wp_testimonials_photo (photo_id),
  CONSTRAINT chk_wp_testimonials_rating CHECK (rating IS NULL OR rating BETWEEN 1 AND 5),
  CONSTRAINT fk_wp_testimonials_photo FOREIGN KEY (photo_id) REFERENCES wp_media(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_statistics (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(150) NOT NULL,
  value VARCHAR(50) NOT NULL,
  suffix VARCHAR(30) NULL,
  icon VARCHAR(100) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY idx_wp_statistics_active_sort (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 7. BERITA / ARTIKEL DAN KATEGORI
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wp_categories (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(150) NOT NULL,
  description TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_categories_slug (slug),
  KEY idx_wp_categories_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_posts (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL,
  excerpt TEXT NULL,
  content LONGTEXT NOT NULL,
  featured_image_id BIGINT UNSIGNED NULL,
  author_id BIGINT UNSIGNED NULL,
  meta_title VARCHAR(255) NULL,
  meta_description VARCHAR(320) NULL,
  status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
  published_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_posts_slug (slug),
  KEY idx_wp_posts_status_published (status, published_at),
  KEY idx_wp_posts_author (author_id),
  KEY idx_wp_posts_featured_image (featured_image_id),
  FULLTEXT KEY ft_wp_posts_content (title, excerpt, content),
  CONSTRAINT fk_wp_posts_image FOREIGN KEY (featured_image_id) REFERENCES wp_media(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_wp_posts_author FOREIGN KEY (author_id) REFERENCES wp_users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_post_categories (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  post_id BIGINT UNSIGNED NOT NULL,
  category_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_post_category (post_id, category_id),
  KEY idx_wp_post_categories_category (category_id),
  CONSTRAINT fk_wp_post_categories_post FOREIGN KEY (post_id) REFERENCES wp_posts(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_wp_post_categories_category FOREIGN KEY (category_id) REFERENCES wp_categories(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 8. GALERI
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wp_galleries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL,
  description TEXT NULL,
  cover_id BIGINT UNSIGNED NULL,
  status TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_galleries_slug (slug),
  KEY idx_wp_galleries_status (status),
  KEY idx_wp_galleries_cover (cover_id),
  CONSTRAINT fk_wp_galleries_cover FOREIGN KEY (cover_id) REFERENCES wp_media(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_gallery_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  gallery_id BIGINT UNSIGNED NOT NULL,
  media_id BIGINT UNSIGNED NOT NULL,
  caption VARCHAR(255) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wp_gallery_media (gallery_id, media_id),
  KEY idx_wp_gallery_items_media (media_id),
  KEY idx_wp_gallery_items_sort (gallery_id, sort_order),
  CONSTRAINT fk_wp_gallery_items_gallery FOREIGN KEY (gallery_id) REFERENCES wp_galleries(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_wp_gallery_items_media FOREIGN KEY (media_id) REFERENCES wp_media(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 9. KONTAK DAN SOSIAL MEDIA
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wp_social_media (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  platform VARCHAR(50) NOT NULL,
  url VARCHAR(255) NOT NULL,
  icon VARCHAR(100) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY idx_wp_social_active_sort (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_contact_messages (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30) NULL,
  subject VARCHAR(200) NULL,
  message TEXT NOT NULL,
  status ENUM('unread','read','replied','spam') NOT NULL DEFAULT 'unread',
  ip_address VARCHAR(45) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_wp_contact_status_date (status, created_at),
  KEY idx_wp_contact_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 10. LOG AKTIVITAS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wp_activity_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NULL,
  activity VARCHAR(150) NOT NULL,
  module VARCHAR(100) NOT NULL,
  description TEXT NULL,
  ip_address VARCHAR(45) NULL,
  user_agent VARCHAR(500) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_wp_activity_user_date (user_id, created_at),
  KEY idx_wp_activity_module_date (module, created_at),
  CONSTRAINT fk_wp_activity_user FOREIGN KEY (user_id) REFERENCES wp_users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Administrator awal.
-- Username: admin
-- Password awal: ChangeMe123!
-- Segera ganti password setelah login pertama.
INSERT INTO wp_users (id, name, username, email, password, status)
VALUES
(1, 'Administrator', 'admin', 'admin@example.com',
 '$2y$12$lOaFk83Sqwd6SGW3zF5GR.4Gh909bVyzhQPoFc0pOMC/HAl4Cx0wS',
 1)
ON DUPLICATE KEY UPDATE username = VALUES(username);

INSERT INTO wp_roles (id, role_name, role_key, description) VALUES
(1, 'Super Administrator', 'super_admin', 'Akses penuh ke seluruh modul'),
(2, 'Administrator', 'administrator', 'Mengelola website dan konten'),
(3, 'Editor', 'editor', 'Mengelola dan menerbitkan konten'),
(4, 'Author', 'author', 'Membuat dan mengelola konten sendiri')
ON DUPLICATE KEY UPDATE role_name = VALUES(role_name);

INSERT INTO wp_user_roles (user_id, role_id)
VALUES (1, 1)
ON DUPLICATE KEY UPDATE role_id = VALUES(role_id);

INSERT INTO wp_permissions (permission_name, permission_key, description) VALUES
('Lihat dashboard', 'dashboard.view', 'Melihat dashboard'),
('Kelola identitas website', 'settings.manage', 'Mengubah identitas dan konfigurasi website'),
('Kelola tema', 'themes.manage', 'Mengubah tema dan tampilan'),
('Kelola halaman', 'pages.manage', 'Membuat dan mengubah halaman'),
('Kelola section', 'sections.manage', 'Mengelola section page builder'),
('Kelola menu', 'menus.manage', 'Mengelola navigasi'),
('Kelola media', 'media.manage', 'Mengunggah dan menghapus media'),
('Kelola layanan', 'services.manage', 'Mengelola layanan'),
('Kelola artikel', 'posts.manage', 'Mengelola berita dan artikel'),
('Kelola kategori', 'categories.manage', 'Mengelola kategori artikel'),
('Kelola galeri', 'galleries.manage', 'Mengelola galeri'),
('Kelola tim', 'team.manage', 'Mengelola anggota tim'),
('Kelola testimoni', 'testimonials.manage', 'Mengelola testimoni'),
('Kelola pesan kontak', 'contacts.manage', 'Membaca dan menindaklanjuti pesan'),
('Kelola pengguna', 'users.manage', 'Mengelola akun pengguna'),
('Kelola role dan permission', 'roles.manage', 'Mengelola hak akses'),
('Lihat log aktivitas', 'logs.view', 'Melihat riwayat aktivitas'),
('Kelola revisi halaman', 'revisions.manage', 'Melihat dan memulihkan revisi')
ON DUPLICATE KEY UPDATE permission_name = VALUES(permission_name);

INSERT INTO wp_role_permissions (role_id, permission_id)
SELECT 1, id FROM wp_permissions
ON DUPLICATE KEY UPDATE permission_id = VALUES(permission_id);

-- Administrator biasa: semua permission selain pengelolaan role.
INSERT INTO wp_role_permissions (role_id, permission_id)
SELECT 2, id FROM wp_permissions
WHERE permission_key <> 'roles.manage'
ON DUPLICATE KEY UPDATE permission_id = VALUES(permission_id);

-- Editor: konten, media, halaman, section, dan menu.
INSERT INTO wp_role_permissions (role_id, permission_id)
SELECT 3, id FROM wp_permissions
WHERE permission_key IN (
 'dashboard.view','pages.manage','sections.manage','menus.manage',
 'media.manage','services.manage','posts.manage','categories.manage',
 'galleries.manage','team.manage','testimonials.manage','contacts.manage',
 'revisions.manage'
)
ON DUPLICATE KEY UPDATE permission_id = VALUES(permission_id);

-- Author: dashboard, artikel, dan media.
INSERT INTO wp_role_permissions (role_id, permission_id)
SELECT 4, id FROM wp_permissions
WHERE permission_key IN ('dashboard.view','posts.manage','media.manage')
ON DUPLICATE KEY UPDATE permission_id = VALUES(permission_id);

INSERT INTO wp_site_settings
(id, site_name, site_tagline, site_description, site_url, email, phone, address, copyright_text, timezone)
VALUES
(1, 'Nama Website', 'Tagline Website Anda',
 'Deskripsi singkat website profil.',
 'https://example.com', 'info@example.com', '+62', 'Alamat website Anda',
 'Copyright © 2026 Nama Website. All rights reserved.', 'Asia/Jakarta')
ON DUPLICATE KEY UPDATE site_name = VALUES(site_name);

INSERT INTO wp_theme_settings
(id, theme_name, primary_color, secondary_color, accent_color, background_color, text_color,
 font_family, heading_font, body_font_size, container_width, border_radius, is_active)
VALUES
(1, 'Default Corporate', '#1E3A8A', '#0F766E', '#F59E0B', '#FFFFFF', '#1F2937',
 'Inter', 'Inter', '16px', '1200px', '8px', 1)
ON DUPLICATE KEY UPDATE theme_name = VALUES(theme_name);

INSERT INTO wp_theme_configs (config_key, config_value) VALUES
('header_config', JSON_OBJECT('show_topbar', true, 'sticky', true, 'layout', 'logo-left-menu-right')),
('footer_config', JSON_OBJECT('columns', 4, 'show_social_media', true, 'show_copyright', true)),
('button_config', JSON_OBJECT('style', 'rounded', 'radius', '8px')),
('typography_config', JSON_OBJECT('heading_weight', 700, 'body_weight', 400)),
('homepage_layout', JSON_OBJECT('container', 'wide', 'section_spacing', '64px'))
ON DUPLICATE KEY UPDATE config_value = VALUES(config_value);

INSERT INTO wp_pages
(id, title, slug, page_type, template, excerpt, meta_title, meta_description,
 status, is_homepage, sort_order, published_at, created_by)
VALUES
(1, 'Beranda', 'beranda', 'homepage', 'default', 'Halaman utama website.',
 'Beranda - Nama Website', 'Selamat datang di website resmi kami.',
 'published', 1, 1, CURRENT_TIMESTAMP, 1),
(2, 'Tentang Kami', 'tentang-kami', 'standard', 'default', 'Informasi tentang organisasi.',
 'Tentang Kami - Nama Website', 'Profil, sejarah, visi dan misi organisasi.',
 'published', 0, 2, CURRENT_TIMESTAMP, 1),
(3, 'Layanan', 'layanan', 'archive', 'default', 'Daftar layanan kami.',
 'Layanan - Nama Website', 'Informasi layanan yang tersedia.',
 'published', 0, 3, CURRENT_TIMESTAMP, 1),
(4, 'Berita', 'berita', 'archive', 'default', 'Berita dan artikel terbaru.',
 'Berita - Nama Website', 'Informasi dan berita terbaru.',
 'published', 0, 4, CURRENT_TIMESTAMP, 1),
(5, 'Galeri', 'galeri', 'archive', 'default', 'Dokumentasi kegiatan.',
 'Galeri - Nama Website', 'Foto dan dokumentasi kegiatan.',
 'published', 0, 5, CURRENT_TIMESTAMP, 1),
(6, 'Kontak', 'kontak', 'standard', 'default', 'Informasi kontak.',
 'Kontak - Nama Website', 'Hubungi kami melalui informasi kontak berikut.',
 'published', 0, 6, CURRENT_TIMESTAMP, 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO wp_page_sections
(id, page_id, section_name, section_type, content, layout_config, background_type, sort_order, is_active)
VALUES
(1, 1, 'Hero Banner', 'hero',
 JSON_OBJECT('title','Selamat Datang','subtitle','Website Resmi Kami',
 'description','Tuliskan deskripsi singkat organisasi Anda.',
 'image','', 'button_text','Pelajari Selengkapnya','button_url','/tentang-kami',
 'text_alignment','left'),
 JSON_OBJECT('height','600px','overlay',true,'content_width','60%'),
 'image', 1, 1),
(2, 1, 'Tentang Kami', 'about',
 JSON_OBJECT('title','Tentang Kami','description','Tuliskan pengenalan singkat organisasi Anda.',
 'button_text','Selengkapnya','button_url','/tentang-kami','image',''),
 JSON_OBJECT('columns',2,'image_position','right'),
 'color', 2, 1),
(3, 1, 'Layanan Kami', 'services',
 JSON_OBJECT('title','Layanan Kami','description','Layanan unggulan kami.','display_mode','grid','columns',3),
 JSON_OBJECT('columns_desktop',3,'columns_tablet',2,'columns_mobile',1),
 'none', 3, 1),
(4, 1, 'Statistik', 'statistics',
 JSON_OBJECT('title','Pencapaian Kami','display_mode','counter'),
 JSON_OBJECT('columns',4),
 'color', 4, 1),
(5, 1, 'Berita Terbaru', 'articles',
 JSON_OBJECT('title','Berita Terbaru','limit',3,'show_date',true),
 JSON_OBJECT('columns',3),
 'none', 5, 1),
(6, 1, 'Galeri', 'gallery',
 JSON_OBJECT('title','Galeri Kegiatan','limit',6,'display_mode','grid'),
 JSON_OBJECT('columns',3),
 'none', 6, 0),
(7, 1, 'Testimoni', 'testimonials',
 JSON_OBJECT('title','Apa Kata Mereka','limit',3),
 JSON_OBJECT('display_mode','carousel'),
 'color', 7, 0),
(8, 1, 'Hubungi Kami', 'call_to_action',
 JSON_OBJECT('title','Butuh Informasi Lebih Lanjut?','description','Hubungi tim kami.',
 'button_text','Hubungi Kami','button_url','/kontak'),
 JSON_OBJECT('alignment','center'),
 'color', 8, 1)
ON DUPLICATE KEY UPDATE section_name = VALUES(section_name);

INSERT INTO wp_menus (id, menu_name, menu_location, is_active) VALUES
(1, 'Menu Utama', 'header', 1),
(2, 'Menu Footer', 'footer', 1)
ON DUPLICATE KEY UPDATE menu_name = VALUES(menu_name);

INSERT INTO wp_menu_items
(id, menu_id, parent_id, page_id, label, url, target, sort_order, is_active)
VALUES
(1, 1, NULL, 1, 'Beranda', '/', '_self', 1, 1),
(2, 1, NULL, 2, 'Tentang Kami', '/tentang-kami', '_self', 2, 1),
(3, 1, NULL, 3, 'Layanan', '/layanan', '_self', 3, 1),
(4, 1, NULL, 4, 'Berita', '/berita', '_self', 4, 1),
(5, 1, NULL, 5, 'Galeri', '/galeri', '_self', 5, 1),
(6, 1, NULL, 6, 'Kontak', '/kontak', '_self', 6, 1),
(7, 2, NULL, 2, 'Tentang Kami', '/tentang-kami', '_self', 1, 1),
(8, 2, NULL, 6, 'Kontak', '/kontak', '_self', 2, 1)
ON DUPLICATE KEY UPDATE label = VALUES(label);

INSERT INTO wp_categories (id, name, slug, description) VALUES
(1, 'Umum', 'umum', 'Artikel dan berita umum'),
(2, 'Kegiatan', 'kegiatan', 'Informasi kegiatan organisasi'),
(3, 'Pengumuman', 'pengumuman', 'Pengumuman resmi')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO wp_statistics (id, title, value, suffix, icon, sort_order, is_active) VALUES
(1, 'Pengalaman', '10', '+ Tahun', 'calendar', 1, 1),
(2, 'Mitra', '100', '+', 'users', 2, 1),
(3, 'Layanan', '20', '+', 'briefcase', 3, 1),
(4, 'Proyek', '50', '+', 'check-circle', 4, 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO wp_social_media (id, platform, url, icon, sort_order, is_active) VALUES
(1, 'Facebook', 'https://facebook.com/', 'facebook', 1, 0),
(2, 'Instagram', 'https://instagram.com/', 'instagram', 2, 0),
(3, 'YouTube', 'https://youtube.com/', 'youtube', 3, 0),
(4, 'LinkedIn', 'https://linkedin.com/', 'linkedin', 4, 0)
ON DUPLICATE KEY UPDATE platform = VALUES(platform);

-- ============================================================
-- SELESAI
-- ============================================================
-- Jumlah tabel: 26
-- Tabel inti CMS, konten, media, pengguna, keamanan, dan log.
-- ============================================================
