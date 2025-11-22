create table employee
(
    id_emp                varchar(60)  not null
        primary key,
    id_person             int          null,
    function_emp          varchar(120) null,
    description_emp       text         null,
    url_cv_emp            text         null,
    picture_emp           text         null,
    statut_emp            bit          null,
    registration_date_emp datetime     null,
    constraint id_person
        unique (id_person),
    constraint fk_per_emp
        foreign key (id_person) references personn (id_person)
            on update cascade on delete cascade
);

create index id_person_2
    on employee (id_person);

