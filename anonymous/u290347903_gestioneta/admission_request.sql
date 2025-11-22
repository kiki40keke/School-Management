create table admission_request
(
    id_admission_request                varchar(60)                                                     not null
        primary key,
    first_name_admission_request        varchar(80)                                                     null,
    last_name_admission_request         varchar(80)                                                     null,
    tel_admission_request               varchar(40)                                                     null,
    email_admission_request             varchar(80)                                                     null,
    address_admission_request           varchar(300)                                                    null,
    id_vacation                         int                                                             null,
    id_program                          varchar(50)                                                     null,
    notice_admission_request            varchar(300)                                                    null,
    marketing_about                     enum ('Google', 'Médias sociaux', 'Agent de marketing', 'Amis') null,
    course_online                       enum ('oui', 'non')                                             null,
    already_student                     enum ('probable', 'non')                                        null,
    registration_date_admission_request datetime                                                        null,
    constraint fk_admission_request_prog
        foreign key (id_program) references program (id_program)
            on update cascade on delete cascade,
    constraint fk_vacation_admission_request
        foreign key (id_vacation) references vacation (id_vacation)
            on update cascade on delete cascade
);

