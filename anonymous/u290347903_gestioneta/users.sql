create table users
(
    id_user    int auto_increment
        primary key,
    id_person  int         null,
    username   varchar(60) null,
    password   text        null,
    id_role    varchar(1)  null,
    token      text        not null,
    statut     bit         null,
    created_at datetime    null,
    constraint username
        unique (username),
    constraint fk_per_users
        foreign key (id_person) references personn (id_person)
            on update cascade on delete cascade,
    constraint fk_role_user_use
        foreign key (id_role) references role_user (id_role)
            on update cascade on delete cascade
);

