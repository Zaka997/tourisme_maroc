-- Base de données
CREATE DATABASE IF NOT EXISTS `nessar_tourisme` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `nessar_tourisme`;

-- --------------------------------------------------------
-- Table `region`
CREATE TABLE `region` (
  `id_region` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id_region`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `region` (nom, description) VALUES
('Nord', 'Région du nord du Maroc'),
('Sud', 'Région du sud du Maroc'),
('Centre', 'Région du centre du Maroc'),
('Est', 'Région de l est du Maroc'),
('Ouest', 'Région de l ouest du Maroc');

-- --------------------------------------------------------
-- Table `destination`
CREATE TABLE `destination` (
  `id_destination` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `id_region` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_destination`),
  KEY `id_region` (`id_region`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `destination` (nom, description, photo, id_region) VALUES
('Marrakech', 'La ville rouge, capitale touristique du Maroc.', 'images/marrakech.jpg', 3),
('Fès', 'La ville impériale, berceau de la culture marocaine.', 'images/fes.jpg', 3),
('Agadir', 'Station balnéaire au bord de l Atlantique.', 'images/agadir.jpg', 2),
('Chefchaouen', 'La ville bleue nichée dans le Rif.', 'images/chefchaouen.jpg', 1),
('Essaouira', 'Ville côtière au charme unique.', 'images/essaouira.jpg', 5),
('Merzouga', 'Aux portes du désert du Sahara.', 'images/merzouga.jpg', 4);

-- --------------------------------------------------------
-- Table `activite`
CREATE TABLE `activite` (
  `id_activite` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `prix` decimal(10,2) DEFAULT 0.00,
  `duree_heures` int(11) DEFAULT NULL,
  `id_destination` int(11) NOT NULL,
  PRIMARY KEY (`id_activite`),
  KEY `id_destination` (`id_destination`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `activite` (nom, description, prix, duree_heures, id_destination) VALUES
('Visite de la Médina', 'Découvrez les souks et ruelles de Marrakech.', 15.00, 3, 1),
('Balade en calèche', 'Tour de la ville en calèche traditionnelle.', 20.00, 2, 1),
('Hammam traditionnel', 'Expérience authentique du hammam marocain.', 30.00, 2, 1),
('Visite de la Médina de Fès', 'La plus grande médina du monde.', 20.00, 4, 2),
('Cours de poterie', 'Apprenez la poterie de Fès avec un artisan.', 35.00, 3, 2),
('Plage d Agadir', 'Profitez de la plage et du soleil.', 0.00, null, 3),
('Surf à Agadir', 'Cours de surf pour débutants.', 40.00, 2, 3),
('Balade dans la ville bleue', 'Promenade dans les ruelles bleues.', 10.00, 2, 4),
('Randonnée dans le Rif', 'Trek dans les montagnes du Rif.', 50.00, 6, 4),
('Balade en chameau', 'Traversée des dunes du Sahara.', 60.00, 3, 6),
('Nuit sous les étoiles', 'Camping dans le désert avec dîner.', 120.00, 12, 6);

-- --------------------------------------------------------
-- Table `client`
CREATE TABLE `client` (
  `id_client` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `mail` varchar(100) NOT NULL UNIQUE,
  `tel` varchar(20) DEFAULT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  PRIMARY KEY (`id_client`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table `reservation`
CREATE TABLE `reservation` (
  `id_reservation` int(11) NOT NULL AUTO_INCREMENT,
  `id_client` int(11) NOT NULL,
  `id_destination` int(11) NOT NULL,
  `date_depart` date NOT NULL,
  `date_retour` date NOT NULL,
  `nb_personnes` int(11) NOT NULL DEFAULT 1,
  `prix_total` decimal(10,2) DEFAULT 0.00,
  `statut` enum('en_attente','confirmee','annulee') NOT NULL DEFAULT 'en_attente',
  `date_reservation` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_reservation`),
  KEY `id_client` (`id_client`),
  KEY `id_destination` (`id_destination`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Contraintes de clé étrangère
ALTER TABLE `destination`
  ADD CONSTRAINT `destination_ibfk_1` FOREIGN KEY (`id_region`) REFERENCES `region` (`id_region`);

ALTER TABLE `activite`
  ADD CONSTRAINT `activite_ibfk_1` FOREIGN KEY (`id_destination`) REFERENCES `destination` (`id_destination`) ON DELETE CASCADE;

ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`),
  ADD CONSTRAINT `reservation_ibfk_2` FOREIGN KEY (`id_destination`) REFERENCES `destination` (`id_destination`);
