create table select_country
(
    id_select_country int auto_increment
        primary key,
    id_country        int null,
    id_person         int null,
    constraint fk_select_country_country_visited
        foreign key (id_country) references country_visited (id_country)
            on update cascade on delete cascade,
    constraint fk_select_country_personn
        foreign key (id_person) references personn (id_person)
            on update cascade on delete cascade
);

