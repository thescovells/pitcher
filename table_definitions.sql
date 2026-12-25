-- PitchWorm Table Definitions
-- Prefix: pitcher_
-- Using DATETIME instead of TIMESTAMP for explicit timezone handling (Pacific/Auckland)

-- Core SaaS Structure
CREATE TABLE IF NOT EXISTS pitcher_hosts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE,
    magic_token VARCHAR(255) NULL,
    token_expires_at DATETIME NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pitcher_pitches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    host_id INT,
    name VARCHAR(255),
    access_code VARCHAR(10) UNIQUE,
    status ENUM('waiting', 'active', 'ended') DEFAULT 'waiting',
    kill_threshold INT DEFAULT 20,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Real-time Sentiment
CREATE TABLE IF NOT EXISTS pitcher_sentiment_stream (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    pitch_id INT,
    user_name VARCHAR(100),
    score TINYINT, -- 0-100
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX (pitch_id, timestamp)
);

-- Annotations & Final Ratings
CREATE TABLE IF NOT EXISTS pitcher_run_markers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pitch_id INT,
    label VARCHAR(255), -- e.g. "The Big Reveal"
    offset_seconds INT
);

CREATE TABLE IF NOT EXISTS pitcher_final_ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pitch_id INT,
    stars TINYINT -- 1-5
);
