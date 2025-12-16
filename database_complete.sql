-- ============================================
-- Database Schema for Booking System
-- WBDV112paltep - Complete Production Setup
-- ============================================
-- Database: WBDV112paltep
-- Tables: 8 core tables (users, venues, services, bookings, booking_services, payments, reviews)
-- Engine: InnoDB (ACID compliance, Foreign Keys)
-- Character Set: UTF8MB4 (Full Unicode support)
-- ============================================

-- Drop existing database if it exists
DROP DATABASE IF EXISTS `WBDV112paltep`;

-- Create the database
CREATE DATABASE `WBDV112paltep` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `WBDV112paltep`;

-- ============================================
-- Table 1: users
-- Core user accounts with role-based access control
-- ============================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique user identifier',
  `email` VARCHAR(255) NOT NULL UNIQUE COMMENT 'Unique email address',
  `password_hash` VARCHAR(255) NOT NULL COMMENT 'Bcrypt hashed password',
  `name` VARCHAR(255) NOT NULL COMMENT 'Full name of user',
  `phone` VARCHAR(20) COMMENT 'Contact phone number',
  `address` TEXT COMMENT 'Physical address',
  `city` VARCHAR(100) COMMENT 'City',
  `state` VARCHAR(100) COMMENT 'State/Province',
  `postal_code` VARCHAR(20) COMMENT 'Postal/Zip code',
  `country` VARCHAR(100) COMMENT 'Country',
  `role` ENUM('customer', 'vendor', 'admin') DEFAULT 'customer' COMMENT 'User role for access control',
  `is_active` BOOLEAN DEFAULT TRUE COMMENT 'Account activation status',
  `is_verified` BOOLEAN DEFAULT FALSE COMMENT 'Email verification status',
  `verification_token` VARCHAR(255) COMMENT 'Email verification token',
  `verification_expires_at` TIMESTAMP NULL COMMENT 'Token expiration time',
  `last_login_at` TIMESTAMP NULL COMMENT 'Last login timestamp',
  `profile_image_url` VARCHAR(500) COMMENT 'Profile picture URL',
  `bio` TEXT COMMENT 'User biography',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Account creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  INDEX `idx_email` (`email`),
  INDEX `idx_role` (`role`),
  INDEX `idx_is_active` (`is_active`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='User accounts and authentication data';

-- ============================================
-- Table 2: venues
-- Event venue listings with capacity and pricing
-- ============================================
CREATE TABLE IF NOT EXISTS `venues` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique venue identifier',
  `vendor_id` INT UNSIGNED COMMENT 'Vendor who owns this venue (Foreign Key)',
  `name` VARCHAR(255) NOT NULL COMMENT 'Venue name',
  `location` VARCHAR(500) NOT NULL COMMENT 'Physical location/address',
  `city` VARCHAR(100) NOT NULL COMMENT 'City',
  `state` VARCHAR(100) COMMENT 'State/Province',
  `postal_code` VARCHAR(20) COMMENT 'Postal/Zip code',
  `country` VARCHAR(100) COMMENT 'Country',
  `latitude` DECIMAL(10, 8) COMMENT 'Geographic latitude',
  `longitude` DECIMAL(11, 8) COMMENT 'Geographic longitude',
  `capacity` INT NOT NULL COMMENT 'Maximum guest capacity',
  `min_capacity` INT DEFAULT 10 COMMENT 'Minimum guest capacity',
  `price_per_hour` DECIMAL(10, 2) NOT NULL COMMENT 'Hourly rental rate',
  `price_per_person` DECIMAL(10, 2) COMMENT 'Per-person rate if applicable',
  `description` LONGTEXT COMMENT 'Detailed venue description',
  `amenities` JSON COMMENT 'JSON array of amenities offered',
  `house_rules` LONGTEXT COMMENT 'Venue-specific rules and restrictions',
  `parking_info` TEXT COMMENT 'Parking availability and details',
  `cancellation_policy` TEXT COMMENT 'Cancellation terms',
  `featured_image_url` VARCHAR(500) COMMENT 'Primary venue image',
  `images_json` JSON COMMENT 'JSON array of additional image URLs',
  `rating_avg` DECIMAL(3, 2) DEFAULT 0.00 COMMENT 'Average rating (1-5)',
  `rating_count` INT DEFAULT 0 COMMENT 'Number of ratings',
  `is_active` BOOLEAN DEFAULT TRUE COMMENT 'Venue availability status',
  `is_featured` BOOLEAN DEFAULT FALSE COMMENT 'Featured on homepage',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Listing creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  `deleted_at` TIMESTAMP NULL COMMENT 'Soft delete timestamp',
  FOREIGN KEY (`vendor_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  INDEX `idx_vendor_id` (`vendor_id`),
  INDEX `idx_city` (`city`),
  INDEX `idx_capacity` (`capacity`),
  INDEX `idx_price_per_hour` (`price_per_hour`),
  INDEX `idx_rating_avg` (`rating_avg`),
  INDEX `idx_is_active` (`is_active`),
  INDEX `idx_is_featured` (`is_featured`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Event venue inventory and details';

-- ============================================
-- Table 3: services
-- Available services (catering, photography, etc.)
-- ============================================
CREATE TABLE IF NOT EXISTS `services` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique service identifier',
  `vendor_id` INT UNSIGNED COMMENT 'Vendor providing this service (Foreign Key)',
  `name` VARCHAR(255) NOT NULL COMMENT 'Service name',
  `category` VARCHAR(100) NOT NULL COMMENT 'Service category (catering, photography, etc.)',
  `description` LONGTEXT COMMENT 'Detailed service description',
  `price` DECIMAL(10, 2) NOT NULL COMMENT 'Service pricing',
  `price_unit` ENUM('flat_rate', 'per_hour', 'per_person', 'per_person_per_hour') DEFAULT 'flat_rate' COMMENT 'How price is calculated',
  `min_quantity` INT DEFAULT 1 COMMENT 'Minimum quantity bookable',
  `max_quantity` INT COMMENT 'Maximum quantity bookable',
  `duration_hours` INT COMMENT 'Standard service duration in hours',
  `image_url` VARCHAR(500) COMMENT 'Service image/thumbnail',
  `images_json` JSON COMMENT 'JSON array of additional images',
  `rating_avg` DECIMAL(3, 2) DEFAULT 0.00 COMMENT 'Average rating (1-5)',
  `rating_count` INT DEFAULT 0 COMMENT 'Number of ratings',
  `availability_days` JSON COMMENT 'JSON array of available days (0=Monday, 6=Sunday)',
  `availability_start_time` TIME COMMENT 'Daily availability start time',
  `availability_end_time` TIME COMMENT 'Daily availability end time',
  `is_active` BOOLEAN DEFAULT TRUE COMMENT 'Service availability status',
  `is_featured` BOOLEAN DEFAULT FALSE COMMENT 'Featured service',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Service creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  `deleted_at` TIMESTAMP NULL COMMENT 'Soft delete timestamp',
  FOREIGN KEY (`vendor_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  INDEX `idx_vendor_id` (`vendor_id`),
  INDEX `idx_category` (`category`),
  INDEX `idx_price` (`price`),
  INDEX `idx_rating_avg` (`rating_avg`),
  INDEX `idx_is_active` (`is_active`),
  INDEX `idx_is_featured` (`is_featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Service offerings from vendors';

-- ============================================
-- Table 4: bookings
-- Core booking records linking users and venues
-- ============================================
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique booking identifier',
  `user_id` INT UNSIGNED NOT NULL COMMENT 'Customer who made the booking',
  `venue_id` INT UNSIGNED NOT NULL COMMENT 'Selected venue',
  `event_type` VARCHAR(100) NOT NULL COMMENT 'Type of event (wedding, corporate, etc.)',
  `event_date` DATE NOT NULL COMMENT 'Event date',
  `start_time` TIME NOT NULL COMMENT 'Event start time',
  `end_time` TIME NOT NULL COMMENT 'Event end time',
  `duration_hours` DECIMAL(5, 2) COMMENT 'Duration in hours (auto-calculated)',
  `guest_count` INT COMMENT 'Expected number of guests',
  `budget` DECIMAL(12, 2) COMMENT 'Customer budget',
  `status` ENUM('pending', 'confirmed', 'paid', 'cancelled', 'completed', 'no_show') DEFAULT 'pending' COMMENT 'Booking status',
  `special_requests` LONGTEXT COMMENT 'Customer special requests/notes',
  `contract_notes` LONGTEXT COMMENT 'Vendor contract/terms notes',
  `subtotal` DECIMAL(12, 2) DEFAULT 0.00 COMMENT 'Subtotal before taxes/fees',
  `discount_amount` DECIMAL(12, 2) DEFAULT 0.00 COMMENT 'Applied discount',
  `tax_amount` DECIMAL(12, 2) DEFAULT 0.00 COMMENT 'Tax amount',
  `service_fee` DECIMAL(12, 2) DEFAULT 0.00 COMMENT 'Platform service fee',
  `total_price` DECIMAL(12, 2) DEFAULT 0.00 COMMENT 'Final total (auto-calculated)',
  `venue_cost` DECIMAL(12, 2) DEFAULT 0.00 COMMENT 'Venue rental cost',
  `services_cost` DECIMAL(12, 2) DEFAULT 0.00 COMMENT 'Total services cost',
  `confirmation_code` VARCHAR(50) UNIQUE COMMENT 'Unique confirmation code for reference',
  `notes_internal` LONGTEXT COMMENT 'Internal admin notes (not visible to user)',
  `cancelled_at` TIMESTAMP NULL COMMENT 'Cancellation timestamp',
  `completed_at` TIMESTAMP NULL COMMENT 'Completion timestamp',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Booking creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`venue_id`) REFERENCES `venues`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_id` (`user_id`),
  INDEX `idx_venue_id` (`venue_id`),
  INDEX `idx_status` (`status`),
  INDEX `idx_event_date` (`event_date`),
  INDEX `idx_confirmation_code` (`confirmation_code`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Event bookings and reservations';

-- ============================================
-- Table 5: booking_services
-- Junction table linking bookings to services (Many-to-Many)
-- ============================================
CREATE TABLE IF NOT EXISTS `booking_services` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique record identifier',
  `booking_id` INT UNSIGNED NOT NULL COMMENT 'Associated booking',
  `service_id` INT UNSIGNED NOT NULL COMMENT 'Selected service',
  `quantity` INT DEFAULT 1 COMMENT 'Quantity of service booked',
  `unit_price` DECIMAL(10, 2) NOT NULL COMMENT 'Price per unit at time of booking',
  `total_price` DECIMAL(12, 2) NOT NULL COMMENT 'Quantity × Unit Price',
  `notes` TEXT COMMENT 'Service-specific notes',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Record creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_booking_service` (`booking_id`, `service_id`),
  INDEX `idx_booking_id` (`booking_id`),
  INDEX `idx_service_id` (`service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Booking service selections';

-- ============================================
-- Table 6: payments
-- Payment and transaction records
-- ============================================
CREATE TABLE IF NOT EXISTS `payments` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique payment identifier',
  `booking_id` INT UNSIGNED NOT NULL COMMENT 'Associated booking',
  `user_id` INT UNSIGNED NOT NULL COMMENT 'User making the payment',
  `amount` DECIMAL(12, 2) NOT NULL COMMENT 'Payment amount',
  `currency` VARCHAR(3) DEFAULT 'USD' COMMENT 'Currency code (ISO 4217)',
  `payment_method` ENUM('credit_card', 'debit_card', 'bank_transfer', 'paypal', 'cash', 'check') DEFAULT 'credit_card' COMMENT 'Payment method used',
  `status` ENUM('pending', 'processing', 'completed', 'failed', 'refunded', 'cancelled') DEFAULT 'pending' COMMENT 'Payment status',
  `transaction_id` VARCHAR(255) UNIQUE COMMENT 'Payment gateway transaction ID',
  `payment_gateway` VARCHAR(100) COMMENT 'Payment processor (Stripe, PayPal, etc.)',
  `receipt_url` VARCHAR(500) COMMENT 'URL to payment receipt',
  `failure_reason` TEXT COMMENT 'Reason for failed payment',
  `refund_amount` DECIMAL(12, 2) DEFAULT 0.00 COMMENT 'Amount refunded',
  `refund_date` TIMESTAMP NULL COMMENT 'Refund processing date',
  `refund_notes` TEXT COMMENT 'Notes about refund',
  `notes` TEXT COMMENT 'Internal payment notes',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Payment creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  INDEX `idx_booking_id` (`booking_id`),
  INDEX `idx_user_id` (`user_id`),
  INDEX `idx_status` (`status`),
  INDEX `idx_transaction_id` (`transaction_id`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Payment transactions and receipts';

-- ============================================
-- Table 7: reviews
-- Customer reviews and ratings for venues/services
-- ============================================
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique review identifier',
  `user_id` INT UNSIGNED NOT NULL COMMENT 'User who wrote the review',
  `booking_id` INT UNSIGNED COMMENT 'Associated booking',
  `venue_id` INT UNSIGNED COMMENT 'Reviewed venue',
  `service_id` INT UNSIGNED COMMENT 'Reviewed service',
  `rating` TINYINT NOT NULL COMMENT 'Rating (1-5 stars)',
  `title` VARCHAR(255) COMMENT 'Review title',
  `comment` LONGTEXT COMMENT 'Detailed review text',
  `is_verified_purchase` BOOLEAN DEFAULT FALSE COMMENT 'Customer actually booked this',
  `helpful_count` INT DEFAULT 0 COMMENT 'Number of helpful votes',
  `unhelpful_count` INT DEFAULT 0 COMMENT 'Number of unhelpful votes',
  `is_moderated` BOOLEAN DEFAULT FALSE COMMENT 'Manually reviewed by admin',
  `is_published` BOOLEAN DEFAULT TRUE COMMENT 'Visible to public',
  `moderation_notes` TEXT COMMENT 'Admin moderation comments',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Review creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`venue_id`) REFERENCES `venues`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_id` (`user_id`),
  INDEX `idx_venue_id` (`venue_id`),
  INDEX `idx_service_id` (`service_id`),
  INDEX `idx_booking_id` (`booking_id`),
  INDEX `idx_rating` (`rating`),
  INDEX `idx_is_published` (`is_published`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Customer reviews and ratings';

-- ============================================
-- Database Creation Complete
-- ============================================
-- Total Tables Created: 7
-- Ready for production use
-- Data seeding handled by PHP seeders (seed_users.php, seed_venues.php, seed_services.php)
-- ============================================
