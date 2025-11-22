create table affiliate_course
(
    id_course_program                  int auto_increment
        primary key,
    id_session_program                 int         null,
    id_course                          varchar(50) null,
    registration_date_course_affiliate datetime    null,
    constraint fk_course_affiliate_session_program
        foreign key (id_session_program) references session_program (id_session_program)
            on update cascade on delete cascade,
    constraint fk_course_session_affiliate
        foreign key (id_course) references course (id_course)
            on update cascade on delete cascade
);

