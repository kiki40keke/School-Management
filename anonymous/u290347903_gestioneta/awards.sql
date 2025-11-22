create table awards
(
    id_awards                varchar(60) not null
        primary key,
    id_course_program        int         null,
    id_group_session         int         null,
    registration_date_awards date        null,
    constraint fk_awards_course
        foreign key (id_course_program) references affiliate_course (id_course_program)
            on update cascade on delete cascade,
    constraint fk_awards_group_session
        foreign key (id_group_session) references group_session (id_group_session)
            on update cascade on delete cascade
);

