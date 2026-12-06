-- Table des comptes clients (espace clients)
CREATE TABLE IF NOT EXISTS `clients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `identifiant` varchar(30) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `entreprise` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `identifiant` (`identifiant`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Un client de test : identifiant "dupont", mot de passe "client123"
INSERT INTO `clients` (`identifiant`, `mot_de_passe`, `prenom`, `nom`, `entreprise`, `email`, `telephone`, `adresse`) VALUES
('dupont', '$2y$12$74YsEV1zgaIMzA6s8QRy0eCcQvcWfxZ12m1vNRpiCkY7STPVMLsBm', 'Paul', 'Dupont', 'Boulangerie Dupont', 'paul.dupont@exemple.fr', '05 55 00 00 00', '12 rue du Marché, 19100 Brive-la-Gaillarde');
