create table course(
    id_course varchar(50) primary key,
    name_course varchar(150) UNIQUE,
    registration_date_course DATETIME
);
ALTER TABLE `course` ADD INDEX (`name_course`);



create table course_public(
    id_program_duration int,
    id_program_type int,
    profile_course text,
    description_course text,
    plan_course text,
    picture_course text,
    seo_course text,
    statut_course bit
);


alter table course_public add constraint fk_for_dur_course foreign key (id_program_duration) references program_duration(id_program_duration) ON DELETE CASCADE ON UPDATE CASCADE;
alter table course_public add constraint fk_for_typ_course foreign key (id_program_type) references program_type(id_program_type) ON DELETE CASCADE ON UPDATE CASCADE;


create table fee_course(
    id_fee_course int primary key AUTO_INCREMENT,
    id_course varchar(50),
    payment_fee decimal(10,2),
    details_fee_course varchar(255),
    registration_date_fee_course DATETIME
);



alter table fee_course add constraint fk_fee_course_course foreign key (id_course) references course(id_course);


create table affiliate_course(
    id_course_program int primary key AUTO_INCREMENT,
    id_session_program int,
    id_course varchar(50),
    registration_date_course_affiliate DATETIME
);

alter table affiliate_course add constraint fk_course_affiliate_session_program foreign key (id_session_program) references session_program(id_session_program) ON DELETE CASCADE ON UPDATE CASCADE;
alter table affiliate_course add constraint fk_course_session_affiliate foreign key (id_course) references course(id_course) ON DELETE CASCADE ON UPDATE CASCADE;

