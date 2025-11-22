create table personn
(
    id_person                int auto_increment
        primary key,
    nif_or_cin_person        varchar(60)                                                                                    null,
    first_name_person        varchar(60)                                                                                    null,
    last_name_person         varchar(60)                                                                                    null,
    sexe_person              enum ('Masculin', 'Féminin', 'Non Binaire')                                                    null,
    civil_status_person      enum ('Célibataire', 'Marié(e)', 'Divorcé(e)', 'Veuf/veuve', 'Union libre', 'Ne pas préciser') null,
    blood_type_person        enum ('A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', 'Inconnu')                             null,
    tel_person               varchar(40)                                                                                    null,
    segond_tel_person        varchar(40)                                                                                    null,
    email_person             varchar(80)                                                                                    null,
    address_person           varchar(300)                                                                                   null,
    city_person              int                                                                                            null,
    tel_ref_person           varchar(40)                                                                                    null,
    place_of_birth_person    int                                                                                            null,
    date_of_birth_person     date                                                                                           null,
    valid_passport_person    enum ('oui', 'non')                                                                            null,
    registration_date_person datetime                                                                                       null,
    constraint email_person
        unique (email_person),
    constraint nif_or_cin_person
        unique (nif_or_cin_person),
    constraint fk_personn_commune
        foreign key (city_person) references commune (id_commune)
            on update cascade on delete cascade,
    constraint fk_personn_commune_palce
        foreign key (place_of_birth_person) references commune (id_commune)
            on update cascade on delete cascade
);

create index email_person_2
    on personn (email_person);

create index nif_or_cin_person_2
    on personn (nif_or_cin_person);

