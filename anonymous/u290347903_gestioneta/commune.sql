create table commune
(
    id_commune     int         not null
        primary key,
    nom_commune    varchar(50) null,
    id_departement int         null,
    constraint commune_ibfk_1
        foreign key (id_departement) references departement (id_departement),
    constraint fk_commune_departement
        foreign key (id_departement) references departement (id_departement)
            on update cascade on delete cascade
);

