create table admnistration
(
    id_admin                varchar(60)  not null
        primary key,
    id_person               int          null,
    function_admin          varchar(120) null,
    description_admin       text         null,
    url_cv_admin            text         null,
    picture_admin           text         null,
    statut_admin            bit          null,
    registration_date_admin datetime     null,
    constraint id_person
        unique (id_person),
    constraint fk_per_admin
        foreign key (id_person) references personn (id_person)
            on update cascade on delete cascade
);

create index id_person_2
    on admnistration (id_person);

