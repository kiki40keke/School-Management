create table schedule
(
    id_schedule                int auto_increment
        primary key,
    id_affiliate               int                                                                            null,
    id_classroom               int                                                                            null,
    day_of_week                enum ('Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche') null,
    start_time                 time                                                                           null,
    end_time                   time                                                                           null,
    registration_date_schedule datetime                                                                       null,
    constraint fk_affiliation_course_classroom
        foreign key (id_affiliate) references assignement_course_teacher (id_affiliate)
            on update cascade on delete cascade,
    constraint fk_schedule_classroom
        foreign key (id_classroom) references classroom (id_classroom)
            on update cascade on delete cascade
);

