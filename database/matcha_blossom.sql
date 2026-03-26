-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:8889
-- Généré le : lun. 15 déc. 2025 à 03:38
-- Version du serveur : 8.0.40
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `matcha_blossom`
--

-- --------------------------------------------------------

--
-- Structure de la table `Articles`
--

CREATE TABLE `Articles` (
  `id_art` int NOT NULL,
  `nom` varchar(255) NOT NULL,
  `quantite` int NOT NULL DEFAULT '0',
  `prix` float NOT NULL DEFAULT '0',
  `url_photo` varchar(255) DEFAULT NULL,
  `description` text,
  `id_stripe` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Articles`
--

INSERT INTO `Articles` (`id_art`, `nom`, `quantite`, `prix`, `url_photo`, `description`, `id_stripe`) VALUES
(1, 'Matcha cérémonie', 15, 30, 'images/matcha-latte.png', 'Découvrez l’authenticité du matcha cérémonial japonais, une poudre de thé vert finement moulue, issue des feuilles les plus tendres cultivées à l’ombre dans les jardins traditionnels du Japon. Sa texture veloutée et légère se mélange parfaitement à l’eau chaude, créant une mousse onctueuse qui fond délicatement sur la langue.\r\nAu goût, le matcha cérémonial révèle une harmonie subtile entre douceur végétale, notes herbacées et légère amertume, accompagnée d’une touche umami unique qui ravit les palais les plus fins.\r\nIdéal pour vos rituels matinaux, il apporte une énergie douce et durable grâce à la caféine naturelle associée à la L-théanine, favorisant concentration et clarté mentale sans nervosité. Consommé en début d’après-midi, il aide à rester éveillé et alerte tout en procurant un moment de détente et de pleine conscience. Évitez le soir si vous êtes sensible à la caféine, pour ne pas perturber le sommeil.\r\nRiche en antioxydants, vitamines et minéraux, il soutient le métabolisme et contribue au bien-être général. Chaque tasse devient un véritable rituel de sérénité, vous transportant au cœur des jardins japonais, et offrant une pause harmonieuse pour le corps et l’esprit.', 'price_1SeNPw7mvSoQThkLxVCsAQgz'),
(2, 'Mochi au Matcha', 29, 12, 'images/mochi-matcha.png', 'Savourez l’authenticité des mochi au matcha, ces petites douceurs japonaises préparées avec soin à partir de riz gluant et de la plus fine poudre de matcha cérémonial. Leur texture moelleuse et fondante fond délicatement en bouche, offrant une expérience à la fois légère et réconfortante.\r\nAu goût, les mochi révèlent une saveur délicate de matcha, subtilement sucrée, qui met en valeur les notes végétales et umami du thé vert. Chaque bouchée est un équilibre parfait entre douceur et raffinement.\r\nCes douceurs sont idéales pour un moment de pause l’après-midi, accompagnées d’un bol de matcha traditionnel ou d’une boisson chaude. Elles apportent un petit boost d’énergie grâce aux antioxydants du matcha, tout en offrant un instant de plaisir gourmand et léger.\r\nTraditionnellement consommés pendant les fêtes et célébrations japonaises, les mochi sont bien plus qu’une pâtisserie : ils incarnent la culture japonaise et l’art de savourer chaque instant avec sérénité et joie.', 'price_1SeNR37mvSoQThkLYRkCAPNQ'),
(3, 'Chasen - Fouet à Matcha', 20, 15, 'images/chasen.png', 'Découvrez le chasen, l\'instrument traditionnel essentiel pour révéler l\'âme du matcha. Ce fouet en bambou, taillé artisanalement dans une seule pièce de bambou, possède des branches souples et résistantes conçues pour épouser parfaitement la forme de votre bol.\r\n\r\nSon mouvement délicat et précis ne se contente pas de mélanger. Il unifie la poudre de thé vert à l\'eau en incorporant délicatement de l\'air pour créer une mousse onctueuse et microbulleuse, signature d\'un matcha parfaitement préparé. Cette mousse légère permet aux arômes umami de s\'épanouir et adoucit la texture sur la langue.\r\n\r\nLe chasen transforme la préparation en un rituel de pleine conscience. Le geste lent et circulaire, semblable à une méditation, favorise la concentration et invite à apprécier l\'instant présent. Cet objet incarne l\'essence de l\'artisanat japonais, où chaque courbe naturelle raconte une histoire de patience et de respect pour la tradition.\r\n\r\nOffrez à votre matcha la texture et l\'équilibre qu\'il mérite. Faites du chasen le compagnon de vos pauses précieuses et transformez chaque préparation en une cérémonie personnelle, un voyage au cœur de la tradition japonaise pour l\'harmonie du corps et de l\'esprit.', 'price_1SeNS77mvSoQThkLPZky2EBZ'),
(4, 'Matcha Fraise', 18, 30, 'images/matcha-fraise.png', 'Une fusion délicate entre l\'intensité umami du matcha et la douceur fruitée de la fraise. Notre matcha à la fraise offre une expérience gustative unique : la rondeur des fraises lyophilisées équilibre parfaitement l\'amertume végétale du thé vert. Parfait pour une pause gourmande ou pour impressionner vos invités avec une boisson tendance et photogénique.', 'price_1SeNSu7mvSoQThkLdxT5oPKI'),
(5, 'Chawan - Bol à Matcha', 15, 22, 'images/chawan-bol.png', 'Bol traditionnel japonais (chawan) spécialement conçu pour la cérémonie du matcha. En céramique artisanale, son format évasé permet au fouet (chasen) de circuler librement pour créer une mousse onctueuse. La paroi épaisse conserve la chaleur idéale pour révéler tous les arômes du matcha. Chaque bol est unique, portant les marques de son artisanat authentique.', 'price_1SeNTm7mvSoQThkLpQbs1PYD'),
(6, 'Matcha à la Vanille', 17, 30, 'images/matcha-vanille.png', 'Un délicieux matcha latte infusé à la vanille de Madagascar. La douceur de la vanille se marie parfaitement avec l\'amertume végétale du matcha pour une expérience gourmande et réconfortante.', 'price_1SeNUn7mvSoQThkLS3RT1DqR'),
(7, 'Tote Bag Matcha Blossom', 35, 18, 'images/tote-bag.png', 'Tote bag écologique en coton bio avec notre logo Matcha Blossom. Parfait pour transporter vos achats ou pour vos sorties shopping. Spacieux, résistant et stylé.', 'price_1SeNVf7mvSoQThkLSqseYFdd'),
(8, 'Masque Visage au Matcha', 25, 22, 'images/masque-matcha.png', 'Masque visage purifiant à la poudre de matcha bio. Riche en antioxydants, il nettoie en profondeur, réduit les imperfections et laisse la peau fraîche et radieuse.', 'price_1SeNWO7mvSoQThkLz4Ec3tBT'),
(12, 'Matcha Caramel', 20, 30, 'images/matcha-caramel.png', 'Matcha latte gourmand au caramel, alliance parfaite entre l’amertume du thé vert et la douceur du caramel.', 'price_1SeRjF7mvSoQThkLYtz8jVIP'),
(13, 'Matcha Framboise', 20, 30, 'images/matcha-framboise.png', 'Matcha fruité à la framboise, légèrement acidulé et rafraîchissant, idéal en boisson chaude ou froide.', 'price_1SeRjn7mvSoQThkL3yaPqbZO'),
(14, 'Matcha Mangue', 20, 30, 'images/matcha-mangue.png', 'Matcha exotique à la mangue, saveur douce et tropicale pour un latte original et ensoleillé.', 'price_1SeRl67mvSoQThkLSD0WBvxk'),
(15, 'Matcha Spéculoos', 20, 30, 'images/matcha-speculoos.png', 'Matcha épicé au spéculoos, notes de cannelle et de biscuit pour une boisson chaleureuse et réconfortante.', 'price_1SeRlf7mvSoQThkLvmvpzxEX');

-- --------------------------------------------------------

--
-- Structure de la table `Clients`
--

CREATE TABLE `Clients` (
  `id_client` int NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `adresse` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `numero` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mail` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mdp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_stripe` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `Clients`
--

INSERT INTO `Clients` (`id_client`, `nom`, `prenom`, `adresse`, `numero`, `mail`, `mdp`, `id_stripe`) VALUES
(1, 'ribault', 'chloe', 'zoudhkjq', '0836482', 'khgdchqlis@gmail.com', '$2y$10$Yy2pLioijKYbT9gYZCcWBuHtA9kuIeFKIK0PIQ8i.gbeTVGRTJTgO', NULL),
(2, 'OUKNINE', 'SARAH', 'QJHGXJKQ', '9716397', 'kazgdjhb@gmail.com', 'SS', NULL),
(3, 'ribault', 'nina', 'htdhgf', '526589', 'cgjtedgr@gmail.com', 'SS', NULL),
(4, 'kh', 'gcfjgfc', 'hkgcfhg', '98687', 'fc@gmail.com', 'c', NULL),
(5, 'jhfgj', ',hdv', 'jhsgd', '0869', 'jgv@gmail.com', 'p', NULL),
(6, 'jade', 'jade', 'jade', '0000', 'jade@gmail.com', '$2y$10$YE857RpvZSw80hcGvRdJuOfu1w2dp75jm438AxDX9N4N75.MXT57W', NULL),
(7, 'CHLOE', 'RIBAULT', 'chloeribault@icloud.com', '0768473004', 'chloeribault@icloud.com', '$2y$10$StWNh7sphJ5/7ABoYZwzEOVtpbEt30eZOeh/LD9m099hGT0P.CtqC', NULL),
(8, 'Test', 'Utilisateur', '123 Rue Test', '0612345678', 'test@test.com', 'test123', NULL),
(9, 'RIBAULT', 'chloé', '1579 route de mende', '0768473004', 'chloe.ribabde@gmail.com', 'Ninaantoine1827', NULL),
(10, 'RIBAULT', 'HAYAT', '6 impasse du japon', '0674409417', 'hayat.ribault@gmail.com', 'HAYAT', NULL),
(12, 'ouknine', 'sarah', '23 rue', '0987', 'sarah@gmail.com', 'sarah', NULL),
(13, 'ds', 'df', 'df', '34', 'df@g', '$2y$10$Efks7FomNjoVMTNcyWQf9ONmYg5yrlEEKMGj7WiDSzgBfZ//b2P3u', NULL),
(14, 'THIEBAULT', 'LINDSAY', 'pinet', '7686', 'lindsay@lindsay.com', '$2y$10$chTu8kVHXJr3S1ZotaQgMuc.olm6atwJ92dblfYtvUP4q9r/95EFe', NULL),
(15, 'ribault', 'hayat', '12 japon', '78', 'hayat@hayat.com', '$2y$10$jND4Qgq0EQ/AXQNfk7kUnuhGkIrXy/KTvzMZ9gXZyrABCY.wySw6O', NULL),
(16, 'ribault', 'cyril', '34', '11', 'cyril@cyril.com', '$2y$10$U8Ea9RrQpXwtulrH0I5BBuGfxjy.oI72F7VCruAAxnBrXsbnjhC0a', NULL),
(17, 'rib', 'antoine', '29 impasse', '5678', 'antoine@antoine.com', '$2y$10$9XbothxOMOFgBHlUPZ/Sd.mXYnYdZ9dU0iRh7GGSR1bZov9SipaHS', NULL),
(18, 'abdellah', 'hassania', '56', '6789', 'hassania@gmail.com', '$2y$10$yA97bG1eexMnYm6ehPuE0O7Jia6R78EERQ0vkpAsRySesabsYeBiK', NULL),
(19, 'maman', 'papa', '78', '6765', 'papa@maman.com', '$2y$10$tYHmpoWcTtkYD6i9z2g3vOdVkebFrvONuO2NYJucc91wzNNBRo8ay', NULL),
(20, 'ABDELLAH', 'SARAH', '56', '4567', 'sarahabdellah@gmail.com', '$2y$10$iegV3yviy7sN4Xv94FB6/e/0y3EXJkdfAxlN0ONMXuDV0Zl1OKNPO', NULL),
(21, 'valentine', 'valentin', '45 impasse', '0987', 'valentin@gmail.com', '$2y$10$RDygRDzrTWj2XCFwJ9b.IeKMuqJhHXeXTUx1vsWljNm/tRL8632Pu', NULL),
(22, 'abdellah', 'fatima', '23 impasse du japon', '0767453640', 'fatima@gmail.com', '$2y$10$uNJ6itC3ZKRkQczMPCI06OmRcicTv97bJc8f.aGqftSmENtSTVnSK', NULL),
(23, 'jule', 'jules', '876 impasse', '676567', 'jules@gmail.com', '$2y$10$JM2kOZKDdv8HuvbDO.6DruvkNBu5Thza5hIowS/a9VJF.vhl1qyDC', NULL),
(24, 'ribault', 'julie', '23 rue saint denis', '0768473003', 'julieribault@gmail.com', '$2y$10$5B/yDq8L01fU0q3/DQ2lJ.zqa7KmmL3ZPjEnXIedaMp/cMiz2Y8qO', NULL),
(25, 'ribault', 'hugo', '34 avenue japon', '0768443005', 'hugoribault@gmail.com', '$2y$10$vXUfi7kR3/gReG2apYI7vOsgImBTluZ0PaBt/ZBMvi3AMH5o31PKO', 'cus_TbbOdVoBIf6kEO');

-- --------------------------------------------------------

--
-- Structure de la table `Commandes`
--

CREATE TABLE `Commandes` (
  `id_commande` int NOT NULL,
  `id_art` int NOT NULL,
  `id_client` int NOT NULL,
  `quantite` int NOT NULL,
  `envoi` tinyint(1) DEFAULT '0',
  `date_commande` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `Commandes`
--

INSERT INTO `Commandes` (`id_commande`, `id_art`, `id_client`, `quantite`, `envoi`, `date_commande`) VALUES
(2, 2, 8, 1, 0, '2025-10-16 17:43:27'),
(3, 3, 8, 2, 0, '2025-10-16 17:43:27'),
(4, 3, 8, 2, 0, '2025-10-16 17:56:51'),
(17, 2, 25, 1, 0, '2025-12-14 23:06:53'),
(18, 6, 25, 3, 0, '2025-12-14 23:06:53');

-- --------------------------------------------------------

--
-- Structure de la table `CommentaireLikes`
--

CREATE TABLE `CommentaireLikes` (
  `id_commentaire` int NOT NULL,
  `id_client` int NOT NULL,
  `date_like` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Commentaires`
--

CREATE TABLE `Commentaires` (
  `id_commentaire` int NOT NULL,
  `id_art` int NOT NULL,
  `id_client` int NOT NULL,
  `note` tinyint NOT NULL,
  `contenu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenu_filtre` text COLLATE utf8mb4_unicode_ci,
  `est_filtre` tinyint(1) NOT NULL DEFAULT '0',
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  `date_commentaire` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `Commentaires`
--

INSERT INTO `Commentaires` (`id_commentaire`, `id_art`, `id_client`, `note`, `contenu`, `contenu_filtre`, `est_filtre`, `date_creation`, `date_commentaire`) VALUES
(1, 2, 25, 3, 'nul', 'nul', 0, '2025-12-15 01:06:24', '2025-12-15 04:02:08'),
(2, 2, 25, 5, 'sale connard', 'sale ***', 1, '2025-12-15 01:06:38', '2025-12-15 04:02:08');

-- --------------------------------------------------------

--
-- Structure de la table `Questions`
--

CREATE TABLE `Questions` (
  `id_question` int NOT NULL,
  `id_art` int NOT NULL,
  `id_client` int NOT NULL,
  `contenu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenu_filtre` text COLLATE utf8mb4_unicode_ci,
  `est_filtre` tinyint(1) NOT NULL DEFAULT '0',
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `Questions`
--

INSERT INTO `Questions` (`id_question`, `id_art`, `id_client`, `contenu`, `contenu_filtre`, `est_filtre`, `date_creation`) VALUES
(1, 1, 25, 'est-ce qu\'il est bien ?', 'est-ce qu\'il est bien ?', 0, '2025-12-15 01:36:12');

-- --------------------------------------------------------

--
-- Structure de la table `Reponses`
--

CREATE TABLE `Reponses` (
  `id_reponse` int NOT NULL,
  `id_question` int NOT NULL,
  `id_client` int NOT NULL,
  `id_parent` int DEFAULT NULL,
  `contenu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenu_filtre` text COLLATE utf8mb4_unicode_ci,
  `est_filtre` tinyint(1) NOT NULL DEFAULT '0',
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `Articles`
--
ALTER TABLE `Articles`
  ADD PRIMARY KEY (`id_art`);

--
-- Index pour la table `Clients`
--
ALTER TABLE `Clients`
  ADD PRIMARY KEY (`id_client`),
  ADD UNIQUE KEY `mail` (`mail`);

--
-- Index pour la table `Commandes`
--
ALTER TABLE `Commandes`
  ADD PRIMARY KEY (`id_commande`),
  ADD KEY `idx_client` (`id_client`),
  ADD KEY `idx_article` (`id_art`);

--
-- Index pour la table `CommentaireLikes`
--
ALTER TABLE `CommentaireLikes`
  ADD PRIMARY KEY (`id_commentaire`,`id_client`),
  ADD KEY `idx_like_client` (`id_client`);

--
-- Index pour la table `Commentaires`
--
ALTER TABLE `Commentaires`
  ADD PRIMARY KEY (`id_commentaire`),
  ADD KEY `idx_art` (`id_art`),
  ADD KEY `idx_client` (`id_client`);

--
-- Index pour la table `Questions`
--
ALTER TABLE `Questions`
  ADD PRIMARY KEY (`id_question`),
  ADD KEY `idx_q_art` (`id_art`),
  ADD KEY `idx_q_client` (`id_client`);

--
-- Index pour la table `Reponses`
--
ALTER TABLE `Reponses`
  ADD PRIMARY KEY (`id_reponse`),
  ADD KEY `idx_r_q` (`id_question`),
  ADD KEY `idx_r_client` (`id_client`),
  ADD KEY `idx_r_parent` (`id_parent`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `Articles`
--
ALTER TABLE `Articles`
  MODIFY `id_art` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `Clients`
--
ALTER TABLE `Clients`
  MODIFY `id_client` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `Commandes`
--
ALTER TABLE `Commandes`
  MODIFY `id_commande` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `Commentaires`
--
ALTER TABLE `Commentaires`
  MODIFY `id_commentaire` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `Questions`
--
ALTER TABLE `Questions`
  MODIFY `id_question` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `Reponses`
--
ALTER TABLE `Reponses`
  MODIFY `id_reponse` int NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `Commandes`
--
ALTER TABLE `Commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`id_art`) REFERENCES `Articles` (`id_art`) ON DELETE CASCADE,
  ADD CONSTRAINT `commandes_ibfk_2` FOREIGN KEY (`id_client`) REFERENCES `Clients` (`id_client`) ON DELETE CASCADE;

--
-- Contraintes pour la table `CommentaireLikes`
--
ALTER TABLE `CommentaireLikes`
  ADD CONSTRAINT `fk_like_client` FOREIGN KEY (`id_client`) REFERENCES `Clients` (`id_client`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_like_com` FOREIGN KEY (`id_commentaire`) REFERENCES `Commentaires` (`id_commentaire`) ON DELETE CASCADE;

--
-- Contraintes pour la table `Commentaires`
--
ALTER TABLE `Commentaires`
  ADD CONSTRAINT `fk_com_art` FOREIGN KEY (`id_art`) REFERENCES `Articles` (`id_art`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_com_client` FOREIGN KEY (`id_client`) REFERENCES `Clients` (`id_client`) ON DELETE CASCADE;

--
-- Contraintes pour la table `Questions`
--
ALTER TABLE `Questions`
  ADD CONSTRAINT `fk_q_art` FOREIGN KEY (`id_art`) REFERENCES `Articles` (`id_art`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_q_client` FOREIGN KEY (`id_client`) REFERENCES `Clients` (`id_client`) ON DELETE CASCADE;

--
-- Contraintes pour la table `Reponses`
--
ALTER TABLE `Reponses`
  ADD CONSTRAINT `fk_r_client` FOREIGN KEY (`id_client`) REFERENCES `Clients` (`id_client`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_r_parent` FOREIGN KEY (`id_parent`) REFERENCES `Reponses` (`id_reponse`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_r_q` FOREIGN KEY (`id_question`) REFERENCES `Questions` (`id_question`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
