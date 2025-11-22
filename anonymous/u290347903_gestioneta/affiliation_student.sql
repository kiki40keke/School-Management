create table affiliation_student
(
    id_affiliation_student        varchar(60) not null
        primary key,
    id_student                    varchar(60) null,
    id_group_session              int         null,
    id_program                    varchar(50) null,
    enabled_student               bit         null,
    registration_date_affiliation date        null,
    constraint fk_aff_etud
        foreign key (id_student) references student (id_student)
            on update cascade on delete cascade,
    constraint fk_aff_group
        foreign key (id_group_session) references group_session (id_group_session)
            on update cascade on delete cascade,
    constraint fk_aff_prog
        foreign key (id_program) references program (id_program)
            on update cascade on delete cascade
);

