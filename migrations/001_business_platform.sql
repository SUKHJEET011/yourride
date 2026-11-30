-- Additive migration for the YourRide booking/admin platform.
-- It does not alter or delete the existing cabs, customers, or users tables.
CREATE TABLE IF NOT EXISTS enquiries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  reference_code VARCHAR(24) NOT NULL,
  customer_name VARCHAR(120) NOT NULL,
  mobile VARCHAR(24) NOT NULL,
  email VARCHAR(190) DEFAULT NULL,
  pickup_location VARCHAR(190) NOT NULL,
  destination VARCHAR(190) NOT NULL,
  travel_date DATE NOT NULL,
  return_date DATE DEFAULT NULL,
  passenger_count SMALLINT UNSIGNED NOT NULL,
  trip_type ENUM('local','one_way','round_trip','tour') NOT NULL DEFAULT 'one_way',
  vehicle_id INT UNSIGNED DEFAULT NULL,
  vehicle_preference VARCHAR(120) DEFAULT NULL,
  requirements TEXT DEFAULT NULL,
  status ENUM('new','pending','contacted','confirmed','cancelled') NOT NULL DEFAULT 'new',
  ip_hash CHAR(64) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_enquiries_reference (reference_code),
  KEY idx_enquiries_status_created (status, created_at),
  KEY idx_enquiries_travel_date (travel_date),
  KEY idx_enquiries_ip_created (ip_hash, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notification_deliveries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  enquiry_id BIGINT UNSIGNED NOT NULL,
  channel ENUM('email','whatsapp') NOT NULL,
  status ENUM('sent','failed','not_configured') NOT NULL,
  provider_message_id VARCHAR(190) DEFAULT NULL,
  error_code VARCHAR(80) DEFAULT NULL,
  attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_notification_enquiry_channel (enquiry_id, channel),
  KEY idx_notification_status_attempted (status, attempted_at),
  CONSTRAINT fk_notification_enquiry FOREIGN KEY (enquiry_id) REFERENCES enquiries (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS vehicles (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  category ENUM('SUV','Sedan','Tempo Traveler','Hybrid','Electric','Luxury') NOT NULL,
  description TEXT DEFAULT NULL,
  image_path VARCHAR(255) DEFAULT NULL,
  passenger_capacity SMALLINT UNSIGNED DEFAULT NULL,
  luggage_capacity VARCHAR(100) DEFAULT NULL,
  specifications TEXT DEFAULT NULL,
  price_note VARCHAR(190) DEFAULT NULL,
  is_available TINYINT(1) NOT NULL DEFAULT 1,
  sort_order SMALLINT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_vehicles_available_sort (is_available, sort_order, category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tour_packages (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(150) NOT NULL,
  destination VARCHAR(190) NOT NULL,
  description TEXT DEFAULT NULL,
  duration VARCHAR(100) DEFAULT NULL,
  price_note VARCHAR(190) DEFAULT NULL,
  image_path VARCHAR(255) DEFAULT NULL,
  is_published TINYINT(1) NOT NULL DEFAULT 0,
  sort_order SMALLINT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_packages_published_sort (is_published, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS administrators (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_login_at TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_administrators_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS administrator_login_limits (
  ip_hash CHAR(64) NOT NULL,
  attempts SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  window_started TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  locked_until TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (ip_hash),
  KEY idx_admin_login_locked_until (locked_until)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS site_content (
  content_key VARCHAR(80) NOT NULL,
  content_value TEXT NOT NULL,
  updated_by INT UNSIGNED DEFAULT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (content_key),
  KEY idx_site_content_updated_by (updated_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed only the six categories and photographs already present in the supplied project.
-- No passenger capacities, vehicle models, or prices are invented.
INSERT INTO vehicles (name, category, description, image_path, sort_order)
SELECT seed.name, seed.category, seed.description, seed.image_path, seed.sort_order
FROM (
  SELECT 'SUV' AS name, 'SUV' AS category, 'Ask about SUV availability for your route.' AS description, 'pics/car1-optimized.webp' AS image_path, 1 AS sort_order
  UNION ALL SELECT 'Sedan', 'Sedan', 'Ask about sedan availability for your route.', 'pics/sedan-optimized.webp', 2
  UNION ALL SELECT 'Tempo Traveler', 'Tempo Traveler', 'Ask about group travel availability for your route.', 'pics/tempo-optimized.webp', 3
  UNION ALL SELECT 'Hybrid', 'Hybrid', 'Ask about hybrid vehicle availability for your route.', 'pics/hybrid-optimized.webp', 4
  UNION ALL SELECT 'Electric', 'Electric', 'Ask about electric vehicle availability for your route.', 'pics/electric-optimized.webp', 5
  UNION ALL SELECT 'Luxury', 'Luxury', 'Ask about premium vehicle availability for your route.', 'pics/luxury-optimized.webp', 6
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM vehicles existing WHERE existing.category = seed.category);
