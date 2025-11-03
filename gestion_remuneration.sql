-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 08 mai 2025 à 19:48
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
-- Base de données : `gestion_remuneration`
--

-- --------------------------------------------------------

--
-- Structure de la table `personnels`
--

CREATE TABLE `personnels` (
  `id` int(11) NOT NULL,
  `matricule` varchar(50) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `postnom` varchar(100) DEFAULT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `sexe` enum('M','F') NOT NULL,
  `tel` varchar(20) DEFAULT NULL,
  `adresse` text DEFAULT NULL,
  `date_embauche` int(11) NOT NULL,
  `type_contrat` varchar(50) DEFAULT NULL,
  `salbase` decimal(10,2) NOT NULL,
  `transport` decimal(10,2) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `personnels`
--

INSERT INTO `personnels` (`id`, `matricule`, `nom`, `postnom`, `prenom`, `sexe`, `tel`, `adresse`, `date_embauche`, `type_contrat`, `salbase`, `transport`, `date`) VALUES
(6, '1001', 'BADILA', 'KAZIMALI', 'DIVIN', 'M', '+243817767357', 'kinshasa', 2024, 'FORMATEUR', 200.00, 0.00, '2025-05-06 14:39:42'),
(7, 'ABC001', 'LUYINDULA', 'LUYINDULA', 'JOSE', 'F', '0817767357', 'kinshasa/Lingwala ', 2020, 'Informaticien', 150.00, 0.00, '2025-05-08 13:48:12'),
(8, 'ABC003', 'MPUNDU', 'AMOR', 'Benjamine', 'F', '0817767357', 'kinshasa/Lingwala/Barumbu', 2020, 'Formatrice', 300.00, 50.00, '2025-05-08 16:49:09');

-- --------------------------------------------------------

--
-- Structure de la table `presence`
--

CREATE TABLE `presence` (
  `id` int(11) NOT NULL,
  `matr_enseignant` varchar(50) NOT NULL,
  `nbre_prest` int(11) NOT NULL,
  `mois` varchar(20) NOT NULL,
  `annee` int(11) NOT NULL,
  `obsr` text DEFAULT NULL,
  `date_enreg` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `presence`
--

INSERT INTO `presence` (`id`, `matr_enseignant`, `nbre_prest`, `mois`, `annee`, `obsr`, `date_enreg`) VALUES
(5, '1001', 20, '05', 25, 'RAS', '2025-05-06 14:40:51');

-- --------------------------------------------------------

--
-- Structure de la table `salaire`
--

CREATE TABLE `salaire` (
  `id` int(11) NOT NULL,
  `matricule` varchar(50) NOT NULL,
  `anciennete` int(11) NOT NULL,
  `absence` decimal(10,2) NOT NULL,
  `salbase` decimal(10,2) NOT NULL,
  `transport` decimal(10,2) NOT NULL,
  `prime` decimal(10,2) DEFAULT NULL,
  `salnet` decimal(10,2) NOT NULL,
  `mois` varchar(20) NOT NULL,
  `annee` int(11) NOT NULL,
  `statut` varchar(15) NOT NULL DEFAULT 'Payé',
  `ipr` decimal(10,2) NOT NULL,
  `dates` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `salaire`
--

INSERT INTO `salaire` (`id`, `matricule`, `anciennete`, `absence`, `salbase`, `transport`, `prime`, `salnet`, `mois`, `annee`, `statut`, `ipr`, `dates`) VALUES
(2, '1001', 1, 80.00, 200.00, 0.00, 0.00, 118.00, '05', 25, 'Payé', 2.00, '2025-05-08 17:40:33');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nom` varchar(10) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `nom`, `password`) VALUES
(2, 'benjamine', '827ccb0eea8a706c4c34a16891f84e7b');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `personnels`
--
ALTER TABLE `personnels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricule` (`matricule`);

--
-- Index pour la table `presence`
--
ALTER TABLE `presence`
  ADD PRIMARY KEY (`id`),
  ADD KEY `matr_enseignant` (`matr_enseignant`);

--
-- Index pour la table `salaire`
--
ALTER TABLE `salaire`
  ADD PRIMARY KEY (`id`),
  ADD KEY `matricule` (`matricule`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `personnels`
--
ALTER TABLE `personnels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `presence`
--
ALTER TABLE `presence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `salaire`
--
ALTER TABLE `salaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `presence`
--
ALTER TABLE `presence`
  ADD CONSTRAINT `presence_ibfk_1` FOREIGN KEY (`matr_enseignant`) REFERENCES `personnels` (`matricule`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `salaire`
--
ALTER TABLE `salaire`
  ADD CONSTRAINT `salaire_ibfk_1` FOREIGN KEY (`matricule`) REFERENCES `personnels` (`matricule`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
