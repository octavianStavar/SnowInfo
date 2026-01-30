-- ========================================
-- SNOWINFO - Baza de Date MySQL
-- ========================================

-- Creare bază de date
CREATE DATABASE IF NOT EXISTS snowinfo;
USE snowinfo;

-- ========================================
-- Tabel: users
-- ========================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Tabel: slopes (Pârtii)
-- ========================================
CREATE TABLE IF NOT EXISTS slopes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL,
    altitude INT NOT NULL,
    difficulty ENUM('Ușoară', 'Medie', 'Grea') NOT NULL,
    length DECIMAL(5,2) NOT NULL,
    status ENUM('Deschisă', 'Închisă', 'Parțial deschisă') NOT NULL DEFAULT 'Deschisă',
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_location (location),
    INDEX idx_difficulty (difficulty),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Tabel: images
-- ========================================
CREATE TABLE IF NOT EXISTS images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('carousel', 'slope', 'gallery') NOT NULL,
    slope_id INT,
    filename VARCHAR(255) NOT NULL,
    caption VARCHAR(255),
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (slope_id) REFERENCES slopes(id) ON DELETE SET NULL,
    INDEX idx_type (type),
    INDEX idx_slope_id (slope_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Tabel: weather_data (Condiții Meteo)
-- ========================================
CREATE TABLE IF NOT EXISTS weather_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slope_id INT NOT NULL,
    temperature DECIMAL(5,2),
    snow_depth DECIMAL(5,2),
    conditions VARCHAR(100),
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (slope_id) REFERENCES slopes(id) ON DELETE CASCADE,
    INDEX idx_slope_id (slope_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Inserare date inițiale - PÂRTII
-- ========================================
INSERT INTO slopes (name, location, altitude, difficulty, length, status, description) VALUES
('Poiana Brașov', 'Brașov', 2500, 'Medie', 3.5, 'Deschisă',
'Cea mai populară stație de schi din România. Poiana Brașov oferă condiții excelente pentru tous niveurile de schior. Cu o altitudine de 2500m, garantează zăpadă abundentă pe tot sezonul de iarnă. Pârtia are o lungime de 3.5km și o dificultate medie, fiind ideală pentru schiorii cu experiență.'),

('Bâlea Lac', 'Sibiu', 2231, 'Grea', 2.0, 'Deschisă',
'Bâlea Lac este cunoscută ca cea mai înaltă pârtie din România. Localizată la o altitudine de 2231m, aceasta oferă viste spectaculoase și condiții de schi de top. Cu o dificultate grea, este recomandată pentru schiorii avansați. Lungimea pârtiei este de 2km, iar condițiile meteo sunt adesea provocatoare.'),

('Semenic', 'Caraș-Severin', 1800, 'Ușoară', 2.5, 'Deschisă',
'Semenic este o pârtie perfectă pentru începători și familii. Cu o dificultate ușoară și o altitudine de 1800m, aceasta oferă o experiență de schi sigură și plăcută. Lungimea pârtiei este de 2.5km, iar infrastructura este bine dezvoltată cu lifturi moderne.'),

('Predeal', 'Brașov', 1600, 'Medie', 2.2, 'Deschisă',
'Predeal este o stație de schi clasică din Transilvania. Cu o altitudine de 1600m și o dificultate medie, aceasta este potrivită pentru schiorii cu experiență. Pârtia are o lungime de 2.2km și beneficiază de o bună accesibilitate din Brașov.'),

('Băile Herculane', 'Caraș-Severin', 1500, 'Ușoară', 1.8, 'Parțial deschisă',
'Băile Herculane oferă o experiență de schi relaxantă în munții Banatului. Cu o dificultate ușoară și o altitudine de 1500m, aceasta este ideală pentru familii. Lungimea pârtiei este de 1.8km, iar zona este cunoscută pentru stațiunile termale din apropiere.'),

('Anina', 'Caraș-Severin', 1200, 'Ușoară', 1.5, 'Închisă',
'Anina este o pârtie mai mică din Banat. Cu o altitudine de 1200m și o dificultate ușoară, aceasta este potrivită pentru copii și începători. Lungimea pârtiei este de 1.5km. În sezonul curent, pârtia este închisă din cauza condițiilor meteo neadecvate.');

-- ========================================
-- Inserare date inițiale - IMAGINI CARUSEL
-- ========================================
INSERT INTO images (type, filename, caption, slope_id) VALUES
('carousel', 'poiana-brasov.jpg', 'Poiana Brașov - Pârtia principală', NULL),
('carousel', 'bela-lac.jpg', 'Bâlea Lac - Cea mai înaltă pârtie', NULL),
('carousel', 'semenic.jpg', 'Semenic - Pârtie pentru începători', NULL);

-- ========================================
-- Inserare date inițiale - CONDIȚII METEO
-- ========================================
INSERT INTO weather_data (slope_id, temperature, snow_depth, conditions) VALUES
(1, -5.5, 120.0, 'Parțial Înnorat'),
(2, -8.0, 150.0, 'Cer Senin'),
(3, -3.0, 100.0, 'Ninge ușor'),
(4, -4.0, 95.0, 'Ninge moderat'),
(5, -2.0, 80.0, 'Parțial Înnorat'),
(6, 0.0, 50.0, 'Ploaie');

-- ========================================
-- Verificare tabele
-- ========================================
SHOW TABLES;
