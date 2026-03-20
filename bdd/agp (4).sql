-- phpMyAdmin SQL Dump
-- version 4.8.0.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le :  ven. 11 déc. 2020 à 18:36
-- Version du serveur :  10.1.32-MariaDB
-- Version de PHP :  7.2.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `agp`
--

-- --------------------------------------------------------

--
-- Structure de la table `caution`
--

CREATE TABLE `caution` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_logement` int(11) NOT NULL,
  `montant_caution` int(13) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `commission`
--

CREATE TABLE `commission` (
  `id` int(11) NOT NULL,
  `id_courtier` int(11) NOT NULL,
  `id_bailleur` int(11) NOT NULL,
  `chiffre_vente` int(11) NOT NULL,
  `nbr_client` int(11) NOT NULL,
  `nouveau_logement` enum('0','1') NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `contrat`
--

CREATE TABLE `contrat` (
  `id` int(11) NOT NULL,
  `id_user` varchar(100) NOT NULL,
  `objet_contrat` varchar(100) NOT NULL,
  `date` varchar(50) NOT NULL,
  `nom_secondmembre` varchar(100) NOT NULL,
  `nom_client` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `contrat`
--

INSERT INTO `contrat` (`id`, `id_user`, `objet_contrat`, `date`, `nom_secondmembre`, `nom_client`) VALUES
(10, '  Mame diarra MBENGUE #14', 'Location villa Ã  mermoz', '1607106858', 'Habib Kouta', '');

-- --------------------------------------------------------

--
-- Structure de la table `facture`
--

CREATE TABLE `facture` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_logement` int(9) NOT NULL,
  `amount_due` int(20) NOT NULL,
  `date` varchar(20) NOT NULL,
  `delai_paiement` varchar(50) NOT NULL,
  `ifPaid` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `facture`
--

INSERT INTO `facture` (`id`, `id_user`, `id_logement`, `amount_due`, `date`, `delai_paiement`, `ifPaid`) VALUES
(15, 14, 1, 250000, '1607106958', '', 1);

-- --------------------------------------------------------

--
-- Structure de la table `logement`
--

CREATE TABLE `logement` (
  `id` int(11) NOT NULL,
  `id_bailleur` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `adresse` varchar(50) NOT NULL,
  `quartier` varchar(50) NOT NULL,
  `commune` varchar(50) NOT NULL,
  `prix` int(11) NOT NULL,
  `type_logement` varchar(50) NOT NULL,
  `superficie` int(50) NOT NULL,
  `description` text NOT NULL,
  `date_ajout` varchar(50) NOT NULL,
  `date_location` varchar(50) NOT NULL,
  `piece` varchar(75) NOT NULL DEFAULT '3 chambres, salon, cuisine, salle de bain',
  `img1` varchar(100) NOT NULL,
  `img2` varchar(100) NOT NULL,
  `img3` varchar(100) NOT NULL,
  `ifRented` int(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `logement`
--

INSERT INTO `logement` (`id`, `id_bailleur`, `id_user`, `adresse`, `quartier`, `commune`, `prix`, `type_logement`, `superficie`, `description`, `date_ajout`, `date_location`, `piece`, `img1`, `img2`, `img3`, `ifRented`) VALUES
(1, 4, 14, 'Unite 17 villa 1003', 'Parcelles', 'Dakar', 250000, 'Villa', 200, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\r\n\r\n3 chambres, salon, cuisine, salle de bain\r\n', '1606919157', '1606480100', '3 chambres, salon, cuisine, salle de bain', 'http://localhost:8012/AGP_POO/assets/img/test2.jpg', 'http://localhost:8012/AGP_POO/assets/img/test1.jpg', 'http://localhost:8012/AGP_POO/assets/img/test.jpg', 0),
(2, 5, 9, 'Cite air afrique villa 11', 'Nord-foire', 'Dakar', 300000, 'Villa', 600, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', '1606919157', '1606480100', '2 chambres, salon, cuisine, salle de bain', 'http://localhost:8012/AGP_POO/assets/img/test1.jpg', 'http://localhost:8012/AGP_POO/assets/img/test2.jpg', 'http://localhost:8012/AGP_POO/assets/img/test.jpg', 0),
(3, 4, 14, 'BECEAO LOT 2 villa 14', 'Nord-foire', 'Dakar', 175000, 'Studio', 700, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', '1606919157', '1606480100', '3 chambres, salon, cuisine, salle de bain, buandrie', 'http://localhost:8012/AGP_POO/assets/img/test.jpg', 'http://localhost:8012/AGP_POO/assets/img/test1.jpg', 'http://localhost:8012/AGP_POO/assets/img/test.jpg', 1);

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

CREATE TABLE `paiement` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_facture` int(9) NOT NULL,
  `date` varchar(75) NOT NULL,
  `paiement_archive` enum('0','1') NOT NULL DEFAULT '0',
  `paid` int(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `paiement`
--

INSERT INTO `paiement` (`id`, `id_user`, `id_facture`, `date`, `paiement_archive`, `paid`) VALUES
(16, 14, 15, '1607107061', '0', 1);

-- --------------------------------------------------------

--
-- Structure de la table `reclamation`
--

CREATE TABLE `reclamation` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `objet_recla` varchar(100) NOT NULL,
  `date` varchar(100) NOT NULL,
  `message` varchar(300) NOT NULL,
  `arch` int(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `reclamation`
--

INSERT INTO `reclamation` (`id`, `id_user`, `objet_recla`, `date`, `message`, `arch`) VALUES
(11, 17, 'Manque d\'electricÃ©', '1607106028', 'Test', 1);

-- --------------------------------------------------------

--
-- Structure de la table `rendez_vous`
--

CREATE TABLE `rendez_vous` (
  `id` int(11) NOT NULL,
  `id_logement` int(11) NOT NULL,
  `id_user` int(9) NOT NULL,
  `date` varchar(100) NOT NULL,
  `num_client` varchar(100) NOT NULL,
  `nom_client` varchar(70) NOT NULL,
  `email` varchar(100) NOT NULL,
  `rdv_fixe` int(1) NOT NULL DEFAULT '0',
  `rdv_effectue` int(1) NOT NULL DEFAULT '0',
  `date_visite` varchar(20) NOT NULL,
  `h_visite` varchar(20) NOT NULL,
  `courtier` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `rendez_vous`
--

INSERT INTO `rendez_vous` (`id`, `id_logement`, `id_user`, `date`, `num_client`, `nom_client`, `email`, `rdv_fixe`, `rdv_effectue`, `date_visite`, `h_visite`, `courtier`) VALUES
(31, 1, 17, '1607106103', '776165345', 'ESTIM Desmonstration', 'estim@hotmail.com', 1, 1, '12/12/2020', '16h', 17),
(32, 3, 0, '1607106551', '773452416', 'ESTIM Test', 'estimfictif@hotmail.com', 1, 1, '11/12:Ã©Ã©Ã ', '15h', 17);

-- --------------------------------------------------------

--
-- Structure de la table `salaire`
--

CREATE TABLE `salaire` (
  `id` int(11) NOT NULL,
  `id_user_salarie` int(11) NOT NULL,
  `amount` int(20) NOT NULL,
  `date` varchar(50) NOT NULL,
  `cheque` varchar(50) NOT NULL,
  `fulfilled` int(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `salaire`
--

INSERT INTO `salaire` (`id`, `id_user_salarie`, `amount`, `date`, `cheque`, `fulfilled`) VALUES
(10, 14, 40000, '1607094306', 'RF7673784', 1),
(11, 17, 100000, '1607106228', 'REF886755', 1);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `rank` int(11) NOT NULL,
  `nom` varchar(70) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `num` varchar(50) NOT NULL,
  `adresse` varchar(100) NOT NULL,
  `ip` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `rank`, `nom`, `email`, `password`, `num`, `adresse`, `ip`) VALUES
(14, 1, '  Mame diarra MBENGUE', 'sokhnadiarra@gmail.com', 'cb9f11fb258517e4bc31d5eb25dcb5472dea0793', '  778756456', '   jeojvieiveivhzuehvueh ', '::1'),
(15, 7, 'Compte demo admin', 'contact@agpsenegal.com', 'cb9f11fb258517e4bc31d5eb25dcb5472dea0793', '777100189', 'VDN en face de Eticca', '::1'),
(16, 1, 'ijzdj ijzdj Test', 'jueuueu@hotmail.com', 'd309c33b66dd0c03dd26428d0a3d1aefbbf55c1f', '', '', '::1'),
(17, 6, '    ESTIM Desmonstration', 'estim@hotmail.com', 'd309c33b66dd0c03dd26428d0a3d1aefbbf55c1f', '    776165345', '    NF villa 11    ', '::1');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `caution`
--
ALTER TABLE `caution`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `commission`
--
ALTER TABLE `commission`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `contrat`
--
ALTER TABLE `contrat`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `facture`
--
ALTER TABLE `facture`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `logement`
--
ALTER TABLE `logement`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `reclamation`
--
ALTER TABLE `reclamation`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `salaire`
--
ALTER TABLE `salaire`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `caution`
--
ALTER TABLE `caution`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `commission`
--
ALTER TABLE `commission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `contrat`
--
ALTER TABLE `contrat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `facture`
--
ALTER TABLE `facture`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `logement`
--
ALTER TABLE `logement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `paiement`
--
ALTER TABLE `paiement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `reclamation`
--
ALTER TABLE `reclamation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT pour la table `salaire`
--
ALTER TABLE `salaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
