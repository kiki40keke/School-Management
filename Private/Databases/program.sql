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
    file_program text,
    seo_program text,
    statut_program bit,
    registration_date_program DATETIME
);
ALTER TABLE `program` ADD INDEX (`name_program`);

alter table program add constraint fk_prog_duration foreign key (id_program_duration) references program_duration(id_program_duration);
alter table program add constraint fk_prog_type foreign key (id_program_type) references program_type(id_program_type);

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

alter table fee_program add constraint fk_fee_program_program foreign key (id_program) references program(id_program) ON DELETE CASCADE ON UPDATE CASCADE;
alter table fee_program add constraint fk_fee_program_session_promotion foreign key (id_session_promo) references session_promotion(id_session_promo) ON DELETE CASCADE ON UPDATE CASCADE;


/* -- 11 session_program  */

create table session_program(
    id_session_program int primary key AUTO_INCREMENT,
    id_program varchar(50),
    number_session_program int,
    registration_date_session_program DATETIME
);
alter table session_program add constraint fk_session_program_program foreign key (id_program) references program(id_program) ON DELETE CASCADE ON UPDATE CASCADE;