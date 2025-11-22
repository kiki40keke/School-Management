create table session_program
(
    id_session_program                int auto_increment
        primary key,
    id_program                        varchar(50) null,
    number_session_program            int         null,
    registration_date_session_program datetime    null,
    constraint fk_session_program_program
        foreign key (id_program) references program (id_program)
            on update cascade on delete cascade
);

