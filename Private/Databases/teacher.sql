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

alter table teacher add constraint fk_person_teacher foreign key (id_person) references personn(id_person) ON DELETE CASCADE ON UPDATE CASCADE;

create table assignement_course_teacher(
    id_affiliate int primary key AUTO_INCREMENT,
    id_teacher varchar(60),
    id_course_program int,
    id_group_session int,
    registration_date_affiliate DATETIME
);

alter table assignement_course_teacher add constraint fk_assignement_course_teacher_group_session foreign key (id_group_session) references group_session(id_group_session) ON DELETE CASCADE ON UPDATE CASCADE;
alter table assignement_course_teacher add constraint fk_assignement_course_teacher_course foreign key (id_course_program) references affiliate_course(id_course_program) ON DELETE CASCADE ON UPDATE CASCADE;
alter table assignement_course_teacher add constraint fk_assignement_course_teacher_teacher foreign key (id_teacher) references teacher(id_teacher) ON DELETE CASCADE ON UPDATE CASCADE;


/* 18 -- schedule */
create table schedule(
    id_schedule int primary key AUTO_INCREMENT,
    id_affiliate int,
    id_classroom int,
    day_of_week ENUM('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'),
    start_time time,
    end_time time,
    registration_date_schedule DATETIME
);


alter table schedule add constraint fk_schedule_classroom foreign key (id_classroom) references classroom(id_classroom) ON DELETE CASCADE ON UPDATE CASCADE;
alter table schedule add constraint fk_affiliation_course_classroom foreign key (id_affiliate) references assignement_course_teacher(id_affiliate) ON DELETE CASCADE ON UPDATE CASCADE;


 


CREATE TABLE assignement_history (
    id_assignment INT PRIMARY KEY AUTO_INCREMENT,
    id_group_session INT,
    id_classroom INT,
    day_of_week ENUM('Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'),
    start_time TIME,
    range_time time,
    assignment_date DATETIME
);
