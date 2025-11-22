create table program_type
(
    id_program_type                int auto_increment
        primary key,
    title_program_type             varchar(100) null,
    registration_date_program_type datetime     null,
    constraint title_program_type
        unique (title_program_type)
);

create index title_program_type_2
    on program_type (title_program_type);

