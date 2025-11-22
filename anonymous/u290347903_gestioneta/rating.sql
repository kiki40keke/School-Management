create table rating
(
    id_rating                varchar(60) not null
        primary key,
    id_evaluation            varchar(60) null,
    id_student               varchar(60) null,
    value_rating             double      null,
    registration_date_rating date        null,
    constraint fk_rating_evaluation
        foreign key (id_evaluation) references evaluation (id_evaluation)
            on update cascade on delete cascade,
    constraint fk_rating_student
        foreign key (id_student) references student (id_student)
            on update cascade on delete cascade
);

