create table register_user
(
    id_user         int auto_increment
        primary key,
    email_person    varchar(80) null,
    id_role         varchar(1)  null,
    code            int         null,
    date_expiration datetime    null,
    constraint email_person
        unique (email_person),
    constraint fk_per_register_user
        foreign key (email_person) references personn (email_person)
            on update cascade on delete cascade,
    constraint fk_role_users
        foreign key (id_role) references role_user (id_role)
            on update cascade on delete cascade
);

