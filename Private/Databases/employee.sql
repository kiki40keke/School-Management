/* 7 -- employee */

create table employee(
 id_emp varchar(60) primary key,
 id_person int UNIQUE,
 function_emp varchar(120),
 description_emp TEXT,
 url_cv_emp  TEXT,
 picture_emp TEXT,
 statut_emp bit,
 registration_date_emp DATETIME
);
ALTER TABLE `employee` ADD INDEX (`id_person`);

alter table employee add constraint fk_per_emp foreign key (id_person) references personn(id_person) ON DELETE CASCADE ON UPDATE CASCADE;

create table user_employee(
    id_user_emp int primary key AUTO_INCREMENT,
    id_emp varchar(60),
    password_user_emp varchar(20),
    statut_user_emp bit,
    registration_date_user_emp DATETIME
);
alter table user_employee add constraint fk_emp_user_employee foreign key (id_emp) references employee(id_emp) ON DELETE CASCADE ON UPDATE CASCADE;
