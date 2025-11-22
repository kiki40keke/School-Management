create table teacher
(
    id_teacher                varchar(60) not null
        primary key,
    id_person                 int         null,
    description_teacher       text        null,
    url_cv_teacher            text        null,
    picture_teacher           text        null,
    statut_teacher            tinyint(1)  null,
    registration_date_teacher datetime    null,
    constraint id_person
        unique (id_person),
    constraint fk_person_teacher
        foreign key (id_person) references personn (id_person)
            on update cascade on delete cascade
);

create index id_person_2
    on teacher (id_person);

