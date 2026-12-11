-- =====================================================
-- Araç İlan ve Yönetim Sistemi - Veritabanı Şeması
-- phpMyAdmin > İçe Aktar (Import) ile bu dosyayı yükleyin.
-- =====================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS vehicles;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS cities;
SET FOREIGN_KEY_CHECKS = 1;

-- 81 il tek tabloda tutulur; users ve vehicles sadece city_id saklar.
-- id değerleri plaka kodlarıyla aynıdır (1 = Adana, 34 = İstanbul ...).
CREATE TABLE cities (
    id   TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    name VARCHAR(50)      NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE users (
    id         INT UNSIGNED     NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)      NOT NULL UNIQUE,           -- aynı kullanıcı adı ikinci kez alınamaz
    password   VARCHAR(255)     NOT NULL,                  -- password_hash() çıktısı
    email      VARCHAR(100)     NULL,
    phone      VARCHAR(11)      NULL,                      -- INT değil: baştaki 0 kaybolmasın
    city_id    TINYINT UNSIGNED NULL,
    created_at TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_city FOREIGN KEY (city_id) REFERENCES cities(id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE vehicles (
    id                INT UNSIGNED      NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id           INT UNSIGNED      NOT NULL,
    brand             VARCHAR(50)       NOT NULL,
    model             VARCHAR(50)       NOT NULL,
    year              SMALLINT UNSIGNED NOT NULL,
    price             INT UNSIGNED      NOT NULL,
    type              ENUM('Satılık','Kiralık')                     NOT NULL DEFAULT 'Satılık',
    vehicle_condition ENUM('İkinci El','Sıfır')                     NOT NULL DEFAULT 'İkinci El',
    km                INT UNSIGNED      NOT NULL DEFAULT 0,
    fuel_type         ENUM('Benzin','Dizel','LPG','Hibrit','Elektrik') NOT NULL,
    body_type         ENUM('Sedan','Hatchback','SUV','Motorsiklet','Kamyonet','Kamyon','Tır','Traktör','İş Makinası') NOT NULL,
    transmission      ENUM('Manuel','Otomatik','Yarı Otomatik')     NOT NULL,
    city_id           TINYINT UNSIGNED  NULL,
    created_at        TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_vehicles_user FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE,                                     -- kullanıcı silinirse ilanları da silinir
    CONSTRAINT fk_vehicles_city FOREIGN KEY (city_id) REFERENCES cities(id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_price (price)                                    -- fiyat filtresi ve sıralama için
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO cities (id, name) VALUES
(1, 'Adana'),
(2, 'Adıyaman'),
(3, 'Afyonkarahisar'),
(4, 'Ağrı'),
(5, 'Amasya'),
(6, 'Ankara'),
(7, 'Antalya'),
(8, 'Artvin'),
(9, 'Aydın'),
(10, 'Balıkesir'),
(11, 'Bilecik'),
(12, 'Bingöl'),
(13, 'Bitlis'),
(14, 'Bolu'),
(15, 'Burdur'),
(16, 'Bursa'),
(17, 'Çanakkale'),
(18, 'Çankırı'),
(19, 'Çorum'),
(20, 'Denizli'),
(21, 'Diyarbakır'),
(22, 'Edirne'),
(23, 'Elazığ'),
(24, 'Erzincan'),
(25, 'Erzurum'),
(26, 'Eskişehir'),
(27, 'Gaziantep'),
(28, 'Giresun'),
(29, 'Gümüşhane'),
(30, 'Hakkari'),
(31, 'Hatay'),
(32, 'Isparta'),
(33, 'Mersin'),
(34, 'İstanbul'),
(35, 'İzmir'),
(36, 'Kars'),
(37, 'Kastamonu'),
(38, 'Kayseri'),
(39, 'Kırklareli'),
(40, 'Kırşehir'),
(41, 'Kocaeli'),
(42, 'Konya'),
(43, 'Kütahya'),
(44, 'Malatya'),
(45, 'Manisa'),
(46, 'Kahramanmaraş'),
(47, 'Mardin'),
(48, 'Muğla'),
(49, 'Muş'),
(50, 'Nevşehir'),
(51, 'Niğde'),
(52, 'Ordu'),
(53, 'Rize'),
(54, 'Sakarya'),
(55, 'Samsun'),
(56, 'Siirt'),
(57, 'Sinop'),
(58, 'Sivas'),
(59, 'Tekirdağ'),
(60, 'Tokat'),
(61, 'Trabzon'),
(62, 'Tunceli'),
(63, 'Şanlıurfa'),
(64, 'Uşak'),
(65, 'Van'),
(66, 'Yozgat'),
(67, 'Zonguldak'),
(68, 'Aksaray'),
(69, 'Bayburt'),
(70, 'Karaman'),
(71, 'Kırıkkale'),
(72, 'Batman'),
(73, 'Şırnak'),
(74, 'Bartın'),
(75, 'Ardahan'),
(76, 'Iğdır'),
(77, 'Yalova'),
(78, 'Karabük'),
(79, 'Kilis'),
(80, 'Osmaniye'),
(81, 'Düzce');

-- -----------------------------------------------------
-- Örnek veri (isteğe bağlı). Demo kullanıcı: demo / demo123
-- -----------------------------------------------------
INSERT INTO users (id, username, password, city_id) VALUES
(1, 'demo', '$2y$10$Wex9Fydmr3PEVFQa.yiWZeyk.oGelvjRVvt385bi.hbS4RfGtHx/S', 34);

INSERT INTO vehicles (user_id, brand, model, year, price, type, vehicle_condition, km, fuel_type, body_type, transmission, city_id) VALUES
(1, 'Volkswagen', 'Passat',  2019, 1450000, 'Satılık', 'İkinci El',  85000, 'Dizel',  'Sedan',     'Otomatik', 57),
(1, 'Toyota',     'Corolla', 2023, 1199996, 'Satılık', 'İkinci El',  15000, 'Hibrit', 'Sedan',     'Otomatik', 64),
(1, 'Fiat',       'Egea',    2022,  850000, 'Satılık', 'İkinci El',  45000, 'Dizel',  'Sedan',     'Manuel',   55),
(1, 'Renault',    'Clio',    2020,  749996, 'Satılık', 'İkinci El',  72000, 'Benzin', 'Hatchback', 'Otomatik', 61);
