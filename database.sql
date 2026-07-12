-- ローカルXAMPP用:
-- phpMyAdminでDBを選択していない場合は、下の2行を使ってDBを作成・選択してください。
CREATE DATABASE IF NOT EXISTS maniarc_db
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE maniarc_db;

-- さくらサーバー用:
-- さくらのphpMyAdminでは、先に作成済みのDBを選択してから、
-- 下の CREATE TABLE 文だけを実行しても問題ありません。

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_users_username (username)
);

CREATE TABLE IF NOT EXISTS passions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  category VARCHAR(50) NOT NULL,
  target_name VARCHAR(100) NOT NULL,
  start_year INT NOT NULL,
  years INT NOT NULL,
  love_types TEXT NOT NULL,
  comment TEXT,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL,
  INDEX idx_user_id (user_id),
  CONSTRAINT fk_passions_user_id
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE
);

-- 既存DBをmini04構成へ更新する場合は、usersテーブルを作成し、
-- passionsテーブルへ user_id を追加してから外部キーを設定してください。
