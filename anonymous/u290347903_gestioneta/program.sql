create table program
(
    id_program                varchar(50)  not null
        primary key,
    id_program_duration       int          null,
    id_program_type           int          null,
    name_program              varchar(150) null,
    profile_program           text         null,
    description_program       text         null,
    course_grid_program       text         null,
    picture_program           text         null,
    seo_program               text         null,
    statut_program            bit          null,
    registration_date_program datetime     null,
    constraint name_program
        unique (name_program),
    constraint fk_prog_duration
        foreign key (id_program_duration) references program_duration (id_program_duration),
    constraint fk_prog_type
        foreign key (id_program_type) references program_type (id_program_type)
);

create index fk_for_dur
    on program (id_program_duration);

create index fk_for_typ
    on program (id_program_type);

create index name_program_2
    on program (name_program);

