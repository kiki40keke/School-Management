create table student
(
    id_student                varchar(60)                                                                                                                                                                                                 not null
        primary key,
    id_person                 int                                                                                                                                                                                                         null,
    study_level_student       enum ('Diplôme d''études secondaires', 'Certificat d''études professionnelles (CEP)', 'Diplôme d''études professionnelles (DEP)', 'Bachelor''s Degree (Licence)', 'Maîtrise (Master''s)', 'Doctorat (PhD)') null,
    last_school_student       varchar(255)                                                                                                                                                                                                null,
    statut_student            bit                                                                                                                                                                                                         null,
    picture_student           text                                                                                                                                                                                                        null,
    registration_date_student datetime                                                                                                                                                                                                    null,
    constraint id_person
        unique (id_person),
    constraint fk_etud_per
        foreign key (id_person) references personn (id_person)
            on update cascade on delete cascade
);

create index id_person_2
    on student (id_person);

