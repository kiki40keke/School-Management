DROP DATABASE gestioneta;

CREATE DATABASE gestioneta;
USE gestioneta;

/*-- creation des tables et leurs cles */

/* 1 -- personns */

create table personn(
id_person int primary key AUTO_INCREMENT,
nif_or_cin_person varchar(60) UNIQUE,
first_name_person varchar(60),
last_name_person varchar(60),
sexe_person ENUM('Masculin','Féminin','Non Binaire'),
civil_status_person ENUM('Célibataire','Marié(e)','Divorcé(e)','Veuf/veuve','Union libre','Ne pas préciser'),
blood_type_person ENUM('A+', 'A-', 'B+','B-','AB+','AB-','O+','O-','Inconnu'),
tel_person varchar(40),
segond_tel_person varchar(40),
email_person varchar(80) UNIQUE,
address_person varchar(300),
city_person int,
tel_ref_person varchar(40),
place_of_birth_person int,
date_of_birth_person DATE,
valid_passport_person ENUM('oui','non'),
registration_date_person DATETIME
);


alter table personn add constraint fk_personn_commune foreign key (city_person) references commune(id_commune) ON DELETE CASCADE ON UPDATE CASCADE;
alter table personn add constraint fk_personn_commune_palce foreign key (place_of_birth_person) references commune(id_commune) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `personn` ADD INDEX (`nif_or_cin_person`);
ALTER TABLE `personn` ADD INDEX (`email_person`);

create table select_country(
  id_select_country int primary key AUTO_INCREMENT,
  id_country int ,
  id_person int
);

alter table select_country add constraint fk_select_country_country_visited foreign key (id_country) references country_visited(id_country) ON DELETE CASCADE ON UPDATE CASCADE;
alter table select_country add constraint fk_select_country_personn foreign key (id_person) references personn(id_person) ON DELETE CASCADE ON UPDATE CASCADE;
