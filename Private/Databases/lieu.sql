/* 22 -- departement */
CREATE TABLE departement (
    id_departement INT PRIMARY KEY,
    nom_departement VARCHAR(50)
);

INSERT INTO departement (id_departement, nom_departement)VALUES
    (1, 'Artibonite'),
    (2, 'Centre'),
    (3, 'Grand''Anse'),
    (4, 'Nippes'),
    (5, 'Nord'),
    (6, 'Nord-Est'),
    (7, 'Nord-Ouest'),
    (8, 'Ouest'),
    (9, 'Sud'),
    (10, 'Sud-Est'),
    (11,'Inconnu');

/* 23 -- commune */
CREATE TABLE commune (
    id_commune INT PRIMARY KEY,
    nom_commune VARCHAR(50),
    id_departement INT
);


alter table commune add constraint fk_commune_departement foreign key (id_departement) references departement(id_departement) ON DELETE CASCADE ON UPDATE CASCADE;


INSERT INTO commune (id_commune, nom_commune, id_departement)
VALUES
    -- Artibonite
    (1, 'Desdunes', 1),
    (2, 'Dessalines', 1),
    (3, 'Gonaïves', 1),
    (4, 'Ennery', 1),
    (5, 'Marmelade', 1),
    (6, 'Saint-Marc', 1),
    (7, 'Verrettes', 1),
    -- Centre
    (8, 'Hinche', 2),
    (9, 'Cerca-la-Source', 2),
    (10, 'Mirebalais', 2),
    (11, 'Lascahobas', 2),
    (12, 'Belladère', 2),
    (13, 'Saut-d''Eau', 2),
    -- Grand'Anse
    (14, 'Anse d''Hainault', 3),
    (15, 'Corail', 3),
    (16, 'Jérémie', 3),
    (17, 'Moron', 3),
    (18, 'Abricots', 3),
    (19, 'Bonbon', 3),
    -- Nippes
    (20, 'Miragoâne', 4),
    (21, 'Petite-Rivière-de-Nippes', 4),
    (22, 'Fonds-des-Nègres', 4),
    (23, 'Anse-à-Veau', 4),
    -- Nord
    (24, 'Cap-Haïtien', 5),
    (25, 'Limonade', 5),
    (26, 'Quartier-Morin', 5),
    (27, 'Acul-du-Nord', 5),
    (28, 'Plaisance', 5),
    (29, 'Milot', 5),
    -- Nord-Est
    (30, 'Fort-Liberté', 6),
    (31, 'Ouanaminthe', 6),
    (32, 'Trou-du-Nord', 6),
    (33, 'Ferrier', 6),
    (34, 'Perches', 6),
    -- Nord-Ouest
    (35, 'Port-de-Paix', 7),
    (36, 'Saint-Louis-du-Nord', 7),
    (37, 'Môle-Saint-Nicolas', 7),
    (38, 'Baie-de-Henne', 7),
    -- Ouest
    (39, 'Port-au-Prince', 8),
    (40, 'Carrefour', 8),
    (41, 'Pétion-Ville', 8),
    (42, 'Delmas', 8),
    (43, 'Cité Soleil', 8),
    -- Sud
    (44, 'Les Cayes', 9),
    (45, 'Chantal', 9),
    (46, 'Port-Salut', 9),
    (47, 'Saint-Louis-du-Sud', 9),
    -- Sud-Est
    (48, 'Bainet', 10),
    (49, 'Belle-Anse', 10),
    (50, 'Jacmel', 10),
    (51, 'Marigot', 10),
    (52, 'Cayes-Jacmel', 10),
    (53,'Inconnu',11);


    CREATE TABLE pays_visiter (
  id_pays INT NOT NULL AUTO_INCREMENT,
  pays VARCHAR(50) NOT NULL,
  PRIMARY KEY (id_pays)
);

/* 24 -- pays visiter */
create table country_visited(
id_country int primary key AUTO_INCREMENT,
country varchar(100)
);

INSERT INTO country_visited (country) VALUES 
  ('Afrique du Sud'),
  ('Allemagne'),
  ('Argentine'),
  ('Australie'),
  ('Bolivie'),
  ('Brésil'),
  ('Cambodge'),
  ('Canada'),
  ('Chili'),
  ('Chine'),
  ('Colombie'),
  ('Corée du Sud'),
  ('Costa Rica'),
  ('Croatie'),
  ('Cuba'),
  ('Danemark'),
  ('Dubai'),
  ('Équateur'),
  ('Espagne'),
  ('États-Unis'),
  ('Finlande'),
  ('France'),
  ('Grèce'),
  ('Guatemala'),
  ('Honduras'),
  ('Inde'),
  ('Indonésie'),
  ('Islande'),
  ('Italie'),
  ('Japon'), 
  ('Kenya'),
  ('Malaisie'),
  ('Mexique'),
  ('Nicaragua'),
  ('Népal'),
  ('Norvège'),
  ('Nouvelle-Zélande'),
  ('Pays-Bas'),
  ('Panama'),
  ('Paraguay'),
  ('Pérou'),
  ('Philippines'),
  ('Pologne'),
  ('Porto Rico'),
  ('Portugal'),
  ('République Dominicaine'),
  ('Russie'),
  ('Salvador'),
  ('Singapour'),
  ('Suède'),
  ('Suisse'),
  ('Tanzanie'),
  ('Thaïlande'),
  ('Turquie'),
  ('Uruguay'),
  ('Ukraine'),
  ('Vietnam'),
  ('Venezuela'),
  ('Zambie'),
('Zimbabwe');