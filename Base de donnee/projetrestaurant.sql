-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 26 nov. 2025 à 10:30
-- Version du serveur : 8.3.0
-- Version de PHP : 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `projetrestaurant`
--

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

DROP TABLE IF EXISTS `client`;
CREATE TABLE IF NOT EXISTS `client` (
  `idClient` int NOT NULL AUTO_INCREMENT,
  `nomClient` varchar(30) NOT NULL,
  `prenomClient` varchar(30) NOT NULL,
  `statut` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `telephoneClient` varchar(30) NOT NULL,
  PRIMARY KEY (`idClient`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`idClient`, `nomClient`, `prenomClient`, `statut`, `email`, `telephoneClient`) VALUES
(6, 'RAKOTO', 'koto', 'Famille', 'rakoto@gmail.com', '034 23 000 81'),
(7, 'MUFASA', 'kimpembe', 'Famille', 'kimpembe@gmail.com', '034 67 876 54'),
(8, 'MUFASA', 'kimpembe', 'Famille', 'kimpembe@gmail.com', '034 67 876 43');

-- --------------------------------------------------------

--
-- Structure de la table `personnel`
--

DROP TABLE IF EXISTS `personnel`;
CREATE TABLE IF NOT EXISTS `personnel` (
  `idPersonnel` int NOT NULL AUTO_INCREMENT,
  `nomPersonnel` varchar(30) NOT NULL,
  `prenomPersonnel` varchar(30) NOT NULL,
  `adressePersonnel` varchar(30) NOT NULL,
  `emailPersonnel` varchar(30) NOT NULL,
  `mdpPersonnel` varchar(30) NOT NULL,
  `idReservation` int NOT NULL,
  `validations` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`idPersonnel`),
  KEY `idReservation` (`idReservation`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `personnel`
--

INSERT INTO `personnel` (`idPersonnel`, `nomPersonnel`, `prenomPersonnel`, `adressePersonnel`, `emailPersonnel`, `mdpPersonnel`, `idReservation`, `validations`) VALUES
(1, 'COCO', 'Palmier', 'Tanamakoa', 'cocoPalmier@gmail.com', '1234', 4, 'Valider');

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

DROP TABLE IF EXISTS `reservation`;
CREATE TABLE IF NOT EXISTS `reservation` (
  `idReservation` int NOT NULL AUTO_INCREMENT,
  `dateReservation` date NOT NULL,
  `heureReservation` time NOT NULL,
  `numeroBancaire` int NOT NULL,
  `montant` decimal(10,0) NOT NULL,
  `mdp` int NOT NULL,
  `messageC` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `idTable` int NOT NULL,
  `idClient` int NOT NULL,
  PRIMARY KEY (`idReservation`),
  KEY `idTable` (`idTable`),
  KEY `idClient` (`idClient`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`idReservation`, `dateReservation`, `heureReservation`, `numeroBancaire`, `montant`, `mdp`, `messageC`, `idTable`, `idClient`) VALUES
(4, '2025-02-24', '16:41:00', 231, 1212, 1212, 'une table au coin', 1, 6),
(5, '2025-02-24', '00:00:09', 9341243, 2342, 2025, 'uiuuigug', 2, 6);

-- --------------------------------------------------------

--
-- Structure de la table `tables`
--

DROP TABLE IF EXISTS `tables`;
CREATE TABLE IF NOT EXISTS `tables` (
  `idTable` int NOT NULL AUTO_INCREMENT,
  `capacite` int NOT NULL,
  `categorie` varchar(30) NOT NULL,
  PRIMARY KEY (`idTable`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `tables`
--

INSERT INTO `tables` (`idTable`, `capacite`, `categorie`) VALUES
(1, 4, 'Standard'),
(2, 2, 'VIP'),
(4, 6, 'Standard');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `personnel`
--
ALTER TABLE `personnel`
  ADD CONSTRAINT `fk_reservation` FOREIGN KEY (`idReservation`) REFERENCES `reservation` (`idReservation`) ON DELETE CASCADE ON UPDATE RESTRICT;

--
-- Contraintes pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `fk_client` FOREIGN KEY (`idClient`) REFERENCES `client` (`idClient`) ON DELETE CASCADE ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_table` FOREIGN KEY (`idTable`) REFERENCES `tables` (`idTable`) ON DELETE CASCADE ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
