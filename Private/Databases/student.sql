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

alter table student add constraint fk_etud_per foreign key (id_person) references personn(id_person) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `student` ADD INDEX (`id_person`);

/* 20 -- affiliation student */
create table affiliation_student(
    id_affiliation_student varchar(60) primary key,
    id_student varchar(60),
    id_group_session int,
    id_program varchar(50),
    enabled_student bit,
    registration_date_affiliation DATETIME
);



alter table affiliation_student add constraint fk_aff_etud foreign key (id_student) references student(id_student) ON DELETE CASCADE ON UPDATE CASCADE;
alter table affiliation_student add constraint fk_aff_group foreign key (id_group_session) references group_session(id_group_session) ON DELETE CASCADE ON UPDATE CASCADE;
alter table affiliation_student add constraint fk_aff_prog foreign key (id_program) references program(id_program) ON DELETE CASCADE ON UPDATE CASCADE;

create table block_student(
    id_block_student int primary key AUTO_INCREMENT,
    id_affiliation_student varchar(60),
    notice_block_student varchar(255),
    registration_date_unlock_student DATETIME,
    registration_date_block_student DATETIME
);

alter table block_student add constraint fk_block_student_affiliation_student foreign key (id_affiliation_student) references affiliation_student(id_affiliation_student) ON DELETE CASCADE ON UPDATE CASCADE;

create table user_student(
    id_user_student int primary key AUTO_INCREMENT,
    id_student varchar(60),
    password_user_student varchar(20),
    statut_user_student bit,
    registration_date_user_student DATETIME
);
alter table user_student add constraint fk_user_student_etud foreign key (id_student) references student(id_student) ON DELETE CASCADE ON UPDATE CASCADE;

create table admission_request(
    id_admission_request varchar(60) primary key ,
    first_name_admission_request varchar(80),
    last_name_admission_request varchar(80),
    tel_admission_request varchar(40),
    email_admission_request varchar(80),
    address_admission_request varchar(300),
    id_vacation int,
    id_program varchar(50),
    notice_admission_request varchar(300),
    marketing_about enum('Google','Médias sociaux','Agent de marketing','Amis'),
    course_online enum("oui,non"),
    already_student enum("probable","non"),
    registration_date_admission_request DATETIME
);

alter table admission_request add constraint fk_vacation_admission_request foreign key (id_vacation) references vacation(id_vacation) ON DELETE CASCADE ON UPDATE CASCADE;
alter table admission_request add constraint fk_admission_request_prog foreign key (id_program) references program(id_program) ON DELETE CASCADE ON UPDATE CASCADE;


create table account_student(
    id_account_student int primary key AUTO_INCREMENT,
    id_affiliation_student int,
    payment_student decimal(10,2),
    payment_note varchar(300),
    registration_date_payment DATETIME
);

alter table account_student add constraint fk_account_student_affiliation_student foreign key (id_affiliation_student) references affiliation_student(id_affiliation_student) ON DELETE CASCADE ON UPDATE CASCADE;

SELECT  COUNT(*) as count 
FROM personn p
INNER JOIN student s ON p.id_person = s.id_person
INNER JOIN teacher t ON p.id_person = t.id_person
INNER JOIN employee e ON p.id_person = e.id_person
INNER JOIN admnistration a ON p.id_person = a.id_person
WHERE p.id_person =34;

