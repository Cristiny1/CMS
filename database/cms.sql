
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for categories
-- ----------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(120) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `slug` varchar(160) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `slug`(`slug`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 4 CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of categories
-- ----------------------------
INSERT INTO `categories` VALUES (1, 'Technology', 'technology', '2026-04-30 13:34:56', '2026-04-30 13:34:56');
INSERT INTO `categories` VALUES (2, 'Business', 'business', '2026-04-30 13:34:56', '2026-04-30 13:34:56');
INSERT INTO `categories` VALUES (3, 'Guides', 'guides', '2026-04-30 13:34:56', '2026-04-30 13:34:56');
INSERT INTO `categories` VALUES (4, 'Chanrorn', 'chanrorn', '2026-04-30 13:43:58', '2026-04-30 13:43:58');

-- ----------------------------
-- Table structure for comments
-- ----------------------------
DROP TABLE IF EXISTS `comments`;
CREATE TABLE `comments`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `post_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `parent_id` int UNSIGNED NULL DEFAULT NULL,
  `body` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `fk_comments_post`(`post_id`) USING BTREE,
  INDEX `fk_comments_user`(`user_id`) USING BTREE,
  INDEX `fk_comments_parent`(`parent_id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 4 CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of comments
-- ----------------------------
INSERT INTO `comments` VALUES (1, 1, 2, NULL, 'This looks like a solid starting point for a custom CMS project.', '2026-04-30 13:34:56', '2026-04-30 13:34:56');
INSERT INTO `comments` VALUES (2, 1, 1, 1, 'Thanks. The reply flow now supports threaded discussions.', '2026-04-30 13:34:56', '2026-04-30 13:34:56');
INSERT INTO `comments` VALUES (3, 2, 1, NULL, 'Admins can moderate and remove any comment from the system.', '2026-04-30 13:34:56', '2026-04-30 13:34:56');
INSERT INTO `comments` VALUES (4, 1, 3, NULL, 'dffd', '2026-04-30 16:22:19', '2026-04-30 16:22:19');

-- ----------------------------
-- Table structure for post_images
-- ----------------------------
DROP TABLE IF EXISTS `post_images`;
CREATE TABLE `post_images`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `post_id` int NOT NULL,
  `image_path` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `image_alt` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `is_featured` tinyint NULL DEFAULT 0,
  `sort_order` int NULL DEFAULT 0,
  `created_at` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_post_id`(`post_id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of post_images
-- ----------------------------

-- ----------------------------
-- Table structure for post_likes
-- ----------------------------
DROP TABLE IF EXISTS `post_likes`;
CREATE TABLE `post_likes`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `post_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uniq_post_likes`(`post_id`, `user_id`) USING BTREE,
  INDEX `fk_post_likes_user`(`user_id`) USING BTREE,
  INDEX `post_id`(`post_id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = Fixed;

-- ----------------------------
-- Records of post_likes
-- ----------------------------
INSERT INTO `post_likes` VALUES (1, 1, 3, '2026-04-30 16:22:12');
INSERT INTO `post_likes` VALUES (2, 3, 3, '2026-04-30 16:41:11');

-- ----------------------------
-- Table structure for posts
-- ----------------------------
DROP TABLE IF EXISTS `posts`;
CREATE TABLE `posts`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  `title` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `slug` varchar(220) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `content` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `likes_count` int UNSIGNED NOT NULL DEFAULT 0,
  `shares_count` int UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `slug`(`slug`) USING BTREE,
  INDEX `fk_posts_user`(`user_id`) USING BTREE,
  INDEX `fk_posts_category`(`category_id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 3 CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of posts
-- ----------------------------
INSERT INTO `posts` VALUES (1, 1, 1, 'Welcome to the Pure PHP CMS', 'welcome-to-the-pure-php-cms', 'This is a sample post created for the CMS. You can edit or delete it from the dashboard after logging in as the admin.', NULL, 1, 0, '2026-04-30 13:34:56', '2026-04-30 16:22:12');
INSERT INTO `posts` VALUES (2, 2, 3, 'Getting Started With Content Publishing', 'getting-started-with-content-publishing', 'Use categories, slugs, comments, and post management screens to run a lightweight publishing workflow in plain PHP.', NULL, 0, 0, '2026-04-30 13:34:56', '2026-04-30 13:34:56');
INSERT INTO `posts` VALUES (3, 3, 1, 'mkdfmdf', 'mkdfmdf', 'fdfdwaawds', 'post_69f324b966651_1777542329.png', 1, 0, '2026-04-30 13:43:05', '2026-04-30 16:45:29');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `role` enum('admin','user') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `username`(`username`) USING BTREE,
  UNIQUE INDEX `email`(`email`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 3 CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'admin', 'admin@example.com', '$2y$12$8k/U9k.p223EfoXXXY3BZOAk6MdII2MHoRoQ9D8vnBdvVt51sFpaG', 'admin', '2026-04-30 13:34:56', '2026-04-30 13:34:56');
INSERT INTO `users` VALUES (2, 'editor', 'editor@example.com', '$2y$12$8k/U9k.p223EfoXXXY3BZOAk6MdII2MHoRoQ9D8vnBdvVt51sFpaG', 'user', '2026-04-30 13:34:56', '2026-04-30 13:34:56');
INSERT INTO `users` VALUES (3, 'rin', 'rorin@gmail.com', '$2y$12$XK/JdhWpJgX9Y8xFm8r7rOzcceNS4Y8ldRngshADtsYa0iPPHQvLi', 'user', '2026-04-30 06:42:01', '2026-04-30 13:42:01');

SET FOREIGN_KEY_CHECKS = 1;
