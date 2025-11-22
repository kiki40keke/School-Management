DROP DATABASE ecoleeta;
CREATE DATABASE ecoleeta;
USE ecoleeta;


CREATE TABLE departement (
    id_departement INT PRIMARY KEY,
    nom_departement VARCHAR(50)
);

CREATE TABLE commune (
    id_commune INT PRIMARY KEY,
    nom_commune VARCHAR(50),
    id_departement INT,
    FOREIGN KEY (id_departement) REFERENCES departement(id_departement)
);

create table country_visited(
id_country int primary key AUTO_INCREMENT,
country varchar(100)
);


create table about(
    id_eta varchar(100) primary key,
    mission text,
    objective text,
    vision text,
    presentation text,
    philosophy text,
    image_presentation text,
    image_philosophie text
);

/* 3 -- contact */ 
create table contact(
    id_eta varchar(100),
    adress varchar(300),
    phone varchar(20),
    segond_phone varchar(20),
    email_domain varchar(150),
    email_gmail varchar(150)
);

alter table contact add constraint fk_about_contact foreign key (id_eta) references about(id_eta);

/* 4 -- social  media */
create table socialmedia(
    id_eta varchar(100),
    facebook varchar(200),
    instagram varchar(200),
    twitter varchar(200),
    linkedin varchar(200),
    youtube varchar(200),
    github varchar(200),
    vimeo varchar(200)
);

alter table socialmedia add constraint fk_about_socialmedia foreign key (id_eta) references about(id_eta);

/* 5 -- testimonial */
create table testimonial(
    id_testimonial int primary key AUTO_INCREMENT,
    name_testimonial varchar(150),
    profession_testimonial varchar(100),
    description_testimonial varchar(300),
    image_testimonial text
);

create table galery(
    id_picture_galery int primary key AUTO_INCREMENT,
    title_picture_galery varchar(100),
    short_description_picture_galery varchar(255),
    picture_galery text,
    registration_date_picture_galery DATETIME
);

create table vacation(
    id_vacation int primary key AUTO_INCREMENT,
    name_vaction ENUM('Matin','Median','Soir','Week-end')
);

create  table session_promotion(
    id_session_promo int primary key AUTO_INCREMENT,
    start_session date UNIQUE,
    registration_date_session datetime
);
ALTER TABLE `session_promotion` ADD INDEX (`start_session`);

create table group_session(
    id_group_session int primary key AUTO_INCREMENT,
    id_session_promo int,
    id_vacation int,
    group_session_number int 
); 

alter table group_session add constraint fk_session_promotion_group_session foreign key (id_session_promo) references session_promotion(id_session_promo);

alter table group_session add constraint fk_vacation_group_session foreign key (id_vacation) references vacation(id_vacation);

/* 17 -- classroom */
create table classroom(
    id_classroom int primary key AUTO_INCREMENT,
    name_classroom varchar(255),
    registration_date_classroom datetime
);


/* 8 -- program_durations */

create table program_duration (
    id_program_duration int primary key AUTO_INCREMENT,
    range_program_duration int  UNIQUE ,
    registration_date_program_duration DATETIME
);
ALTER TABLE `program_duration` ADD INDEX (`range_program_duration`);

/* 9 -- program_type */

create table program_type(
    id_program_type int primary key AUTO_INCREMENT,
    title_program_type varchar(100) UNIQUE,
    registration_date_program_type DATETIME
);
ALTER TABLE `program_type` ADD INDEX (`title_program_type`);

/* 10 -- programs */

create table program(
    id_program varchar(50) primary key,
    id_program_duration int,
    id_program_type int,
    name_program varchar(150) UNIQUE,
    profile_program text,
    description_program text,
    course_grid_program text,
    picture_program text,
    seo_program text,
    statut_program bit,
    registration_date_program DATETIME
);
ALTER TABLE `program` ADD INDEX (`name_program`);
alter table program add constraint fk_for_dur foreign key (id_program_duration) references program_duration(id_program_duration);
alter table program add constraint fk_for_typ foreign key (id_program_type) references program_type(id_program_type);

create table fee_program(
    id_fee_program int primary key AUTO_INCREMENT,
    id_program varchar(50),
    id_session_promo int,
    registration_fee decimal(10,2),
    entrance_fee decimal(10,2),
    enabled_month_fee ENUM('oui','non'),
    session_or_month_fee decimal(10,2),
    total_fee_program decimal(10,2),
    details_fee_program varchar(255),
    registration_date_fee_program DATETIME
);

alter table fee_program add constraint fk_fee_program_program foreign key (id_program) references program(id_program);
alter table fee_program add constraint fk_fee_program_session_promotion foreign key (id_session_promo) references session_promotion(id_session_promo);


/* -- 11 session_program  */

create table session_program(
    id_session_program int primary key AUTO_INCREMENT,
    id_program varchar(50),
    number_session_program int,
    registration_date_session_program DATETIME
);

alter table session_program add constraint fk_session_program_program foreign key (id_program) references program(id_program);

/* 12 -- course  */

create table course(
    id_course int primary key AUTO_INCREMENT,
    id_session_program int,
    name_course varchar(100),
    registration_date_course DATETIME
);

alter table course add constraint fk_course_session_program foreign key (id_session_program) references session_program(id_session_program);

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
valid_passport_person bit,
registration_date_person DATETIME
);

alter table personn add constraint fk_personn_commune foreign key (city_person) references commune(id_commune);
alter table personn add constraint fk_personn_commune_palce foreign key (place_of_birth_person) references commune(id_commune);

ALTER TABLE `personn` ADD INDEX (`nif_or_cin_person`);
ALTER TABLE `personn` ADD INDEX (`email_person`);

create table select_country(
  id_select_country int primary key AUTO_INCREMENT,
  id_country int ,
  id_person int
);

alter table select_country add constraint fk_select_country_country_visited foreign key (id_country) references country_visited(id_country);
alter table select_country add constraint fk_select_country_personn foreign key (id_person) references personn(id_person);


create table employee(
 id_emp varchar(60) primary key,
 id_person int UNIQUE,
 function_emp varchar(120),
 description_emp TEXT,
 url_cv_emp  TEXT,
 statut_emp bit,
 picture_emp TEXT,
 registration_date_emp DATETIME
);
ALTER TABLE `employee` ADD INDEX (`id_person`);

alter table employee add constraint fk_per_emp foreign key (id_person) references personn(id_person);

/* 7.1 -- administration */
create table admnistration(
    id_admin varchar(100) primary key,
    id_emp varchar(60) UNIQUE,
    role_admin varchar(100)
);

ALTER TABLE `admnistration` ADD INDEX (`role_admin`);
alter table admnistration add constraint fk_emp_adm foreign key (id_emp) references employee(id_emp);

create table user_employee(
    id_user_emp int primary key AUTO_INCREMENT,
    id_emp varchar(60),
    password_user_emp varchar(20),
    statut_user_emp bit,
    registration_date_user_emp DATETIME
);
alter table user_employee add constraint fk_emp_user_employee foreign key (id_emp) references employee(id_emp);

/* 21 -- teacher */

create table teacher(
id_teacher varchar(60) primary key,
id_person int UNIQUE,
description_teacher TEXT,
url_cv_teacher TEXT,
picture_teacher TEXT,
statut_teacher boolean,
registration_date_teacher DATETIME
);
ALTER TABLE `teacher` ADD INDEX (`id_person`);

alter table teacher add constraint fk_person_teacher foreign key (id_person) references personn(id_person);

create table affiliation_course(
    id_affiliate int primary key AUTO_INCREMENT,
    id_teacher varchar(60),
    id_course int,
    id_group_session int,
    hourly_rate int,
    registration_date_affiliate DATETIME
);

alter table affiliation_course add constraint fk_affiliation_course_group_session foreign key (id_group_session) references group_session(id_group_session);
alter table affiliation_course add constraint fk_affiliation_course_cours foreign key (id_course) references course(id_course);
alter table affiliation_course add constraint fk_affiliation_course_teacher foreign key (id_teacher) references teacher(id_teacher);


/* 18 -- schedule */
create table schedule(
    id_schedule int primary key AUTO_INCREMENT,
    id_affiliate int,
    id_classroom int,
    day_of_week ENUM('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'),
    start_time time,
    range_time int,
    registration_date_schedule DATETIME
);

alter table schedule add constraint fk_schedule_classroom foreign key (id_classroom) references classroom(id_classroom);
alter table schedule add constraint fk_affiliation_course_classroom foreign key (id_affiliate) references affiliation_course(id_affiliate);







/*19 -- student  */

create table student(
    id_student varchar(60) primary key,
    id_person int UNIQUE,
    study_level_student 
    ENUM("Diplôme d'études secondaires","Certificat d'études professionnelles (CEP)","Diplôme d'études professionnelles (DEP)",
    "Bachelor's Degree (Licence)","Maîtrise (Master's)","Doctorat (PhD)"),
    last_school_student varchar(255),
    statut_student bit,
    picture_student TEXT,
    registration_date_student DATETIME
);

alter table student add constraint fk_etud_per foreign key (id_person) references personn(id_person);
ALTER TABLE `student` ADD INDEX (`id_person`);

/* 20 -- affiliation student */
create table affiliation_student(
    id_affiliation_student int primary key AUTO_INCREMENT,
    id_student varchar(60),
    id_group_session int,
    id_program varchar(50),
    enabled_student bit,
    registration_date_affiliation DATETIME
);


alter table affiliation_student add constraint fk_aff_etud foreign key (id_student) references student(id_student);
alter table affiliation_student add constraint fk_aff_group foreign key (id_group_session) references group_session(id_group_session);
alter table affiliation_student add constraint fk_aff_prog foreign key (id_program) references program(id_program);

create table block_student(
    id_block_student int primary key AUTO_INCREMENT,
    id_affiliation_student int,
    notice_block_student varchar(255),
    registration_date_unlock_student DATETIME,
    registration_date_block_student DATETIME
);

alter table block_student add constraint fk_block_student_affiliation_student foreign key (id_affiliation_student) references affiliation_student(id_affiliation_student);

create table user_student(
    id_user_student int primary key AUTO_INCREMENT,
    id_student varchar(60),
    password_user_student varchar(20),
    statut_user_student bit,
    registration_date_user_student DATETIME
);
alter table user_student add constraint fk_user_student_etud foreign key (id_student) references student(id_student);

create table admission_request(
    id_admission_request int primary key AUTO_INCREMENT,
    first_name_admission_request varchar(80),
    last_name_admission_request varchar(80),
    sexe_admission_request ENUM('Masculin','Féminin','Non Binaire'),
    tel_admission_request varchar(40),
    email_admission_request varchar(80),
    address_admission_request varchar(300),
    city_admission_request int,
    already_student enum("probable","non"),
    registration_date_admission_request DATETIME
);

alter table admission_request add constraint fk_admission_request_commune foreign key (city_admission_request) references commune(id_commune);

create table account_student(
    id_account_student int primary key AUTO_INCREMENT,
    id_affiliation_student int,
    payment_student decimal(10,2),
    payment_note varchar(300),
    registration_date_payment DATETIME
);

alter table account_student add constraint fk_account_student_affiliation_student foreign key (id_affiliation_student) references affiliation_student(id_affiliation_student);

create table awards(
    id_awards int primary key AUTO_INCREMENT,
    id_course int,
    id_group_session int,
    registration_date_awards DATETIME
);

alter table awards add constraint fk_awards_group_session foreign key (id_group_session) references group_session(id_group_session);
alter table awards add constraint fk_awards_course foreign key (id_course) references course(id_course);

create table evaluation(
    id_evaluation int primary key AUTO_INCREMENT,
    id_awards int,
    type_evaluation enum("intra","final"),
    type_activite enum("examen","devoir"),
    coefficient int,
    registration_date_evaluation DATETIME
);

alter table evaluation add constraint fk_awards_evaluation foreign key (id_awards) references awards(id_awards);

create table rating (
    id_rating int primary key AUTO_INCREMENT,
    id_evaluation int,
    id_student varchar(60),
    value_rating decimal(3,2),
    registration_date_rating DATETIME
);

alter table rating add constraint fk_rating_evaluation foreign key (id_evaluation) references evaluation(id_evaluation);
alter table rating add constraint fk_rating_student foreign key (id_student) references student(id_student);



