-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 20 fév. 2026 à 22:24
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `cars`
--

-- --------------------------------------------------------

--
-- Structure de la table `car`
--

CREATE TABLE `car` (
  `id` int(11) NOT NULL,
  `brand` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `year` int(11) NOT NULL,
  `color` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `picture` varchar(255) NOT NULL,
  `fuel_type` varchar(20) NOT NULL,
  `price_per_day` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `car`
--

INSERT INTO `car` (`id`, `brand`, `model`, `year`, `color`, `description`, `picture`, `fuel_type`, `price_per_day`) VALUES
(5, 'Mercedes Benz', 'W14', 2025, '#000000', 'F1 car driven by Hamilton', 'https://tse4.mm.bing.net/th/id/OIP.rztXDMZVnu6jl7_xOlGdcAHaEK?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3', '', 600),
(8, 'Bayerische Motoren Werke', 'M5 competition', 2025, '#000000', 'm5 competition bmw', 'https://tse3.mm.bing.net/th/id/OIP.dX_3-ympBCrw0CqtQ9tQGQHaE8?cb=ucfimg2&ucfimg=1&w=5000&h=3334&rs=1&pid=ImgDetMain&o=7&rm=3', '', 599),
(10, 'Porsche', '911 GT3 RS', 2024, '#912b2b', 'Track-focused sports car', 'https://www.topgear.com/sites/default/files/2022/08/CFM_2458v1.jpg', '', 1800),
(13, 'Renault', 'Clio', 2022, 'Bleu', 'Compacte et économique, idéale pour la ville. Boîte manuelle, climatisation, radio Bluetooth.', 'https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?w=300', 'Essence', 45),
(14, 'Peugeot', '308', 2023, 'Noir', 'Berline élégante avec finition GT. Intérieur cuir, écran tactile, régulateur de vitesse.', 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=300', 'Diesel', 75),
(15, 'BMW', 'Serie 3', 2024, 'Blanc', 'Luxueuse berline allemande. Moteur puissant, toit ouvrant, sièges chauffants, GPS intégré.', 'https://images.unsplash.com/photo-1556189250-72ba954cfc2b?w=300', 'Hybride', 120),
(16, 'Audi', 'Q5', 2023, 'Gris', 'SUV spacieux et confortable, parfait pour les voyages en famille. Transmission intégrale, grand coffre.', 'https://assets.adac.de/image/upload/v1/Autodatenbank/Fahrzeugbilder/im06112-1-audi-q5.jpg', 'Diesel', 140),
(17, 'Toyota', 'Yaris', 2022, 'Rouge', 'Citadine fiable et très économique. Idéale pour les déplacements quotidiens. Caméra de recul.', 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=300', 'Hybride', 38),
(18, 'Mercedes', 'Classe C', 2024, 'Argent', 'Berline de standing avec finition AMG. Cuir Nappa, affichage tête haute, suspension pneumatique.', 'https://sf1.autojournal.fr/wp-content/uploads/autojournal/2020/11/Mercedes_Classe_C_2018_f6cdb.jpg', 'Essence', 150),
(19, 'Volkswagen', 'Golf', 2023, 'Bleu', 'La référence des compactes. Agréable à conduire, bon compromis confort/prix.', 'https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?w=300', 'Essence', 55),
(20, 'Ford', 'Kuga', 2022, 'Blanc', 'SUV familial avec hayon mains‑libres, toit panoramique, et système audio premium.', 'https://www.carscoops.com/wp-content/uploads/2023/04/2023-Ford-Kuga-Graphite-Edition-12.jpg', 'Hybride', 95),
(21, 'Fiat', '500', 2023, 'Jaune', 'Iconique citadine italienne. Style rétro, idéale pour se garer partout, toit ouvrant en toile.', 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=300', 'Essence', 42),
(22, 'Citroën', 'C3', 2022, 'Orange', 'Compacte au look original avec ses Airbumps. Suspension confortable, caméra de recul.', 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=300', 'Essence', 48),
(23, 'BMW', 'X1', 2023, 'Noir', 'SUV compact premium. Moteur essence, finition M Sport, jantes alliage 19\".', 'https://tse3.mm.bing.net/th/id/OIP.wZpwXtBgW6ITG7NQ8rNq4AHaE8?rs=1&pid=ImgDetMain&o=7&rm=3', 'Essence', 110),
(24, 'Audi', 'A3', 2022, 'Gris', 'Compacte sportive et élégante. Intérieur high-tech, tableau de bord virtuel.', 'https://tse4.mm.bing.net/th/id/OIP.foGGT-4LIeCbwXKaGX7IjQHaEK?rs=1&pid=ImgDetMain&o=7&rm=3', 'Diesel', 85),
(25, 'Renault', 'Captur', 2023, 'Rouge', 'SUV urbain au style dynamique. Banquette coulissante, toit panoramique.', 'https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?w=300', 'Essence', 65),
(26, 'Peugeot', '3008', 2024, 'Bleu', 'SUV au design affirmé. I-Cockpit, sièges avant massants, conduite semi-autonome.', 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=300', 'Hybride', 130),
(27, 'Mercedes', 'GLA', 2023, 'Blanc', 'SUV compact premium. Transmission intégrale 4MATIC, intérieur cuir, toit ouvrant panoramique.', 'https://vehicle-images.dealerinspire.com/f10f-11001117/W1N4N4GB2SJ660399/45dc4cabb94ef46c5f5b10e92c329a13.jpg', 'Diesel', 135),
(28, 'Volkswagen', 'Tiguan', 2022, 'Argent', 'SUV familial robuste. 7 places, coffre modulable, aides à la conduite.', 'https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?w=300', 'Diesel', 100),
(29, 'Ford', 'Focus', 2023, 'Bleu', 'Berline compacte dynamique. Boîte automatique 8 rapports, écran tactile 12\".', 'https://static0.hotcarsimages.com/wordpress/wp-content/uploads/wm/2023/08/hotcars-car-renders-2024-ford-focus-rs-1.jpg', 'Essence', 60),
(30, 'Toyota', 'Corolla', 2024, 'Gris', 'Berline hybride fiable et économique. Conduite souple, faibles émissions.', 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=300', 'Hybride', 70),
(31, 'Fiat', 'Panda', 2022, 'Vert', 'Petite citadine pratique et économique. Parfaite pour la ville.', 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=300', 'Essence', 30),
(32, 'Citroën', 'Berlingo', 2023, 'Blanc', 'Utilitaire familial. Grand volume de chargement, idéal pour les professionnels ou les grands voyages.', 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=300', 'Diesel', 80);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `car`
--
ALTER TABLE `car`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `car`
--
ALTER TABLE `car`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
