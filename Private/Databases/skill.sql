create table awards(
    id_awards varchar(60) primary key ,
    id_course_program int,
    id_group_session int,
    registration_date_awards DATE
);

alter table awards add constraint fk_awards_group_session foreign key (id_group_session) references group_session(id_group_session) ON DELETE CASCADE ON UPDATE CASCADE;
alter table awards add constraint fk_awards_course foreign key (id_course_program) references affiliate_course(id_course_program) ON DELETE CASCADE ON UPDATE CASCADE;

create table evaluation(
    id_evaluation varchar(60) primary key,
    id_awards varchar(60),
    type_evaluation enum("Intra","Final","Reprise"),
    type_activite enum("Examen","Devoir"),
    registration_date_evaluation DATE
);

alter table evaluation add constraint fk_awards_evaluation foreign key (id_awards) references awards(id_awards) ON DELETE CASCADE ON UPDATE CASCADE;




create table rating (
    id_rating varchar(60) primary key,
    id_evaluation varchar(60),
    id_student varchar(60),
    value_rating double,
    registration_date_rating DATE
);


alter table rating add constraint fk_rating_evaluation foreign key (id_evaluation) references evaluation(id_evaluation) ON DELETE CASCADE ON UPDATE CASCADE;
alter table rating add constraint fk_rating_student foreign key (id_student) references student(id_student) ON DELETE CASCADE ON UPDATE CASCADE;