DROP DATABASE IF EXISTS gestion_stagiaires;
CREATE DATABASE gestion_stagiaires;
USE gestion_stagiaires;

CREATE Table users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(500) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO users VALUES (DEFAULT, "admin", "admin");

CREATE Table stagiaires (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cne VARCHAR(50) NOT NULL UNIQUE,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_naissance DATE NOT NULL,
    telephone VARCHAR(10) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    filiere VARCHAR(100) NOT NULL
);

INSERT INTO `stagiaires` (`id`, `cne`, `nom`, `prenom`, `date_naissance`, `telephone`, `email`, `filiere`) VALUES
(7, '52', 'Irure enim eum neque', 'Ut fuga Exercitatio', '1971-05-08', '0651386555', 'vigovicagy@mailinator.com', 'DEV'),
(8, '72', 'Alias aliquid ad eli', 'Ut odio quos debitis', '1989-06-20', '0651386559', 'tubebywobo@mailinator.com', 'DEV'),
(9, '2', 'Rerum ex a labore hi', 'Adipisicing aut mole', '2013-10-25', '0651386566', 'cuxo@mailinator.com', 'IDORS'),
(10, '53', 'Anim cumque possimus', 'Proident commodi ma', '1999-08-13', '0651386569', 'jeze@mailinator.com', 'IDORS'),
(11, '5', 'Voluptates nemo moll', 'Est pariatur Enim', '2019-01-20', '0651386532', 'zaroj@mailinator.com', 'DEV'),
(12, '32', 'Aut porro facere ass', 'Impedit quasi hic e', '1979-05-19', '0651386533', 'qoqavona@mailinator.com', 'DEV'),
(13, '55', 'Laboriosam quis pos', 'Ipsam quis dolores a', '1982-10-21', '0651386535', 'vergin@mailinator.com', 'IDORS'),
(15, '38', 'Ea quos nihil enim n', 'Deserunt voluptate p', '2013-12-05', '0651386598', 'lehomaqude@mailinator.com', 'IDORS');