CREATE TABLE `cards` (
	`id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	`title` VARCHAR(255) NOT NULL,
	`description` TEXT DEFAULT '',
	`created_at` timestamp DEFAULT now() NOT NULL,
	`updated_at` timestamp DEFAULT now() NOT NULL
);
CREATE UNIQUE INDEX `cards_pkey` ON `cards` (`id`);

CREATE TABLE `images` (
	`id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	`path_name` text,
	`card_id` integer UNSIGNED NOT NULL,
	`created_at` timestamp DEFAULT now() NOT NULL,
	`updated_at` timestamp DEFAULT now() NOT NULL
);
CREATE UNIQUE INDEX `images_pkey` ON `images` (`id`);
ALTER TABLE `images` ADD CONSTRAINT `images_card_id_cards_id_fkey` FOREIGN KEY (`card_id`) REFERENCES `cards`(`id`) ON DELETE CASCADE ON UPDATE CASCADE;