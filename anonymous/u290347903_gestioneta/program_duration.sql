create table program_duration
(
    id_program_duration                int auto_increment
        primary key,
    range_program_duration             int      null,
    registration_date_program_duration datetime null,
    constraint range_program_duration
        unique (range_program_duration)
);

create index range_program_duration_2
    on program_duration (range_program_duration);

