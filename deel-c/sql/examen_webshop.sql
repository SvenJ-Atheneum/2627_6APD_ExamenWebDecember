DROP DATABASE IF EXISTS examen_webshop;
CREATE DATABASE examen_webshop CHARACTER SET utf8mb4;
USE examen_webshop;

CREATE TABLE Categorie (
  CategorieID INT AUTO_INCREMENT,
  Naam        VARCHAR(100) NOT NULL,
  PRIMARY KEY (CategorieID)
);

CREATE TABLE Product (
  ProductID   INT AUTO_INCREMENT,
  Naam        VARCHAR(200)  NOT NULL,
  Prijs       DECIMAL(10,2) NOT NULL,
  Voorraad    INT           NOT NULL DEFAULT 0,
  CategorieID INT,
  PRIMARY KEY (ProductID),
  CONSTRAINT chk_prijs    CHECK (Prijs > 0),
  CONSTRAINT chk_voorraad CHECK (Voorraad >= 0),
  FOREIGN KEY (CategorieID) REFERENCES Categorie(CategorieID)
);

INSERT INTO Categorie (CategorieID, Naam) VALUES
  (1, 'Sportkleding'), (2, 'Accessoires'), (3, 'Voeding');

INSERT INTO Product (ProductID, Naam, Prijs, Voorraad, CategorieID) VALUES
  (1, 'Trainingsshirt',      24.99, 15, 1),
  (2, 'Sportbroek',          29.99,  0, 1),
  (3, 'Springtouw',           9.99, 40, 2),
  (4, 'Shakerfles',           7.50,  0, 2),
  (5, 'Proteïnereep',         2.49, 120, 3),
  (6, 'Gymtas',              39.99,  6, 2),
  (7, 'Isotone drank',        1.99, 80, 3);
