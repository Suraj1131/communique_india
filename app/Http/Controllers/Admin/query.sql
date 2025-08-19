ALTER TABLE homes
ADD COLUMN alt_text_s4_chooseus_center_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s4_chooseus_c1_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s4_chooseus_c2_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s4_chooseus_c3_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s4_chooseus_c4_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s4_chooseus_c5_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s4_chooseus_c6_image VARCHAR(255) DEFAULT NULL;

ALTER TABLE homes
ADD COLUMN alt_text_s2_aboutus_main VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s2_aboutus_card VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s2_aboutus_category_c1_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s2_aboutus_category_c2_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s2_aboutus_category_c3_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s2_aboutus_category_c4_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s2_aboutus_counter_c1_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s2_aboutus_counter_c2_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s2_aboutus_counter_c3_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s2_aboutus_counter_c4_image VARCHAR(255) DEFAULT NULL;

ALTER TABLE homes
ADD COLUMN alt_text_s1_banner VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s2_banner VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s3_banner VARCHAR(255) DEFAULT NULL;

ALTER TABLE abouts
ADD COLUMN alt_text_banner VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s1_center_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s2_before_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_s2_after_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_process_c1_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_process_c2_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_process_c3_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_process_c4_image VARCHAR(255) DEFAULT NULL;

ALTER TABLE legal_pages
ADD COLUMN alt_text_banner VARCHAR(255) DEFAULT NULL;

ALTER TABLE testimonial_lists
ADD COLUMN alt_text_profile_image VARCHAR(255) DEFAULT NULL;

ALTER TABLE testimonials
ADD COLUMN alt_text_banner VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_section1_image VARCHAR(255) DEFAULT NULL;

ALTER TABLE team_members
ADD COLUMN alt_text_profile_image VARCHAR(255) DEFAULT NULL;

ALTER TABLE services
ADD COLUMN alt_text VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_banner VARCHAR(255) DEFAULT NULL;

ALTER TABLE service_images
ADD COLUMN alt_text VARCHAR(255) DEFAULT NULL;

ALTER TABLE portfolio_banners
ADD COLUMN alt_text_banner VARCHAR(255) DEFAULT NULL;

ALTER TABLE portfolios
ADD COLUMN alt_text_banner VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_portfolio_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_section_3_video_image VARCHAR(255) DEFAULT NULL;

ALTER TABLE general_settings
ADD COLUMN alt_text_banner VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_support_image VARCHAR(255) DEFAULT NULL;

ALTER TABLE visual_settings
ADD COLUMN alt_text_logo_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_mini_logo_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_fevicon_image VARCHAR(255) DEFAULT NULL,
ADD COLUMN alt_text_logo_email_image VARCHAR(255) DEFAULT NULL;

ALTER TABLE `home_abouts`
ADD COLUMN `alt_text_s2_aboutus_main` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s2_aboutus_card` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s2_aboutus_category_c1_image` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s2_aboutus_category_c2_image` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s2_aboutus_category_c3_image` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s2_aboutus_category_c4_image` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s2_aboutus_counter_c1_image` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s2_aboutus_counter_c2_image` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s2_aboutus_counter_c3_image` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s2_aboutus_counter_c4_image` VARCHAR(255) NULL;

ALTER TABLE `home_choose_us`
ADD COLUMN `alt_text_s4_chooseus_center_image` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s4_chooseus_c1_image` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s4_chooseus_c2_image` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s4_chooseus_c3_image` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s4_chooseus_c4_image` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s4_chooseus_c5_image` VARCHAR(255) NULL,
ADD COLUMN `alt_text_s4_chooseus_c6_image` VARCHAR(255) NULL;

ALTER TABLE `testimonial_lists` ADD `alt_text_profile_image` VARCHAR(255) NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `portfolios` ADD `alt_text_portfolio_image` VARCHAR(255) NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `blogs` ADD `alt_text` VARCHAR(255) NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `services` ADD `alt_text` VARCHAR(255) NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `services` ADD `alt_text_banner` VARCHAR(255) NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `team_members` ADD `alt_text_profile_image` VARCHAR(255) NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `portfolio_images` ADD `alt_text` VARCHAR(255) NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `testimonial_clients` ADD `alt_text` VARCHAR(255) NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `blog_banners` ADD `alt_text` VARCHAR(255) NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `general_settings` ADD `alt_text` VARCHAR(255) NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `general_settings` ADD `alt_text_banner` VARCHAR(255) NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `general_settings` ADD `alt_text_support_image` VARCHAR(255) NULL DEFAULT NULL AFTER `updated_at`;
