create table evaluation
(
    id_evaluation                varchar(60)                        not null
        primary key,
    id_awards                    varchar(60)                        null,
    type_evaluation              enum ('Intra', 'Final', 'Reprise') null,
    registration_date_evaluation date                               null,
    constraint fk_awards_evaluation
        foreign key (id_awards) references awards (id_awards)
            on update cascade on delete cascade
);

