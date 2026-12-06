-- =========================================================
-- SneakerSpot – voorbeelduitwerking CSS Challenges
-- Plak dit in phpMyAdmin bij het tabblad SQL en klik op Starten (Go).
-- Er komt een eigen database, zodat je workshop-database 'webshop'
-- en je eigen 'mijn_webshop' blijven werken.
-- =========================================================

CREATE DATABASE IF NOT EXISTS sneakerspot_challenges CHARACTER SET utf8mb4;
USE sneakerspot_challenges;

DROP TABLE IF EXISTS producten;

CREATE TABLE producten (
  id INT AUTO_INCREMENT PRIMARY KEY,
  naam VARCHAR(100) NOT NULL,
  prijs DECIMAL(6,2) NOT NULL,
  omschrijving TEXT,
  afbeelding VARCHAR(100),
  categorie VARCHAR(50),                              -- Challenge 8.4
  voorraad INT NOT NULL DEFAULT 10,                   -- Challenge 8.1
  toegevoegd DATE,                                    -- Challenge 8.2
  beoordeling DECIMAL(2,1) NOT NULL DEFAULT 4.0,      -- Challenge 8.3
  sale TINYINT(1) NOT NULL DEFAULT 0                  -- Challenge 4.2 (1 = in de sale)
);

-- De datums rekenen vanaf vandaag terug, zodat de badge NIEUW altijd werkt.
INSERT INTO producten (naam, prijs, omschrijving, afbeelding, categorie, voorraad, toegevoegd, beoordeling, sale) VALUES
('Nike Air Max 90', 149.99, 'De Nike Air Max 90 is een klassieker uit 1990, met zichtbare Air-demping in de hak. Comfortabel voor de hele dag.', 'airmax90.jpg', 'Hardlopen', 12, DATE_SUB(CURDATE(), INTERVAL 60 DAY), 4.6, 0),
('Adidas Samba', 109.00, 'De Adidas Samba is ooit gemaakt als zaalvoetbalschoen en is nu een van de populairste sneakers.', 'samba.jpg', 'Lifestyle', 0, DATE_SUB(CURDATE(), INTERVAL 40 DAY), 4.8, 0),
('New Balance 550', 129.99, 'De New Balance 550 is een basketbalschoen uit de jaren 80, met een stevige leren bovenkant.', 'nb550.jpg', 'Basketbal', 8, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 4.2, 0),
('Nike Dunk Low', 119.99, 'De Nike Dunk Low komt in heel veel kleurcombinaties en past bij bijna alles.', 'dunklow.jpg', 'Skate', 5, DATE_SUB(CURDATE(), INTERVAL 90 DAY), 3.9, 1),
('Puma Suede', 79.95, 'De Puma Suede heeft een bovenkant van suède en bestaat al sinds 1968.', 'suede.jpg', 'Lifestyle', 0, DATE_SUB(CURDATE(), INTERVAL 120 DAY), 3.5, 1),
('Vans Old Skool', 74.99, 'De Vans Old Skool is een skateschoen met de bekende streep aan de zijkant.', 'oldskool.jpg', 'Skate', 20, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 4.4, 0),
('Asics Gel-Kayano 14', 159.95, 'De Asics Gel-Kayano 14 is een hardloopschoen uit 2008 die nu weer helemaal terug is.', 'gelkayano.jpg', 'Hardlopen', 6, CURDATE(), 4.7, 0),
('Converse Chuck 70', 89.99, 'De Converse Chuck 70 is de verbeterde versie van de All Star, met dikker canvas en een zachtere zool.', 'chuck70.jpg', 'Lifestyle', 15, DATE_SUB(CURDATE(), INTERVAL 200 DAY), 4.1, 1);
