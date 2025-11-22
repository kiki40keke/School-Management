create table assignement_course_teacher
(
    id_affiliate                int auto_increment
        primary key,
    id_teacher                  varchar(60) null,
    id_course_program           int         null,
    id_group_session            int         null,
    registration_date_affiliate datetime    null,
    constraint fk_assignement_course_teacher_course
        foreign key (id_course_program) references affiliate_course (id_course_program)
            on update cascade on delete cascade,
    constraint fk_assignement_course_teacher_group_session
        foreign key (id_group_session) references group_session (id_group_session)
            on update cascade on delete cascade,
    constraint fk_assignement_course_teacher_teacher
        foreign key (id_teacher) references teacher (id_teacher)
            on update cascade on delete cascade
);

