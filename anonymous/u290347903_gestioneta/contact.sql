create table contact
(
    id_eta       varchar(100) null,
    adress       varchar(300) null,
    phone        varchar(20)  null,
    segond_phone varchar(20)  null,
    email_domain varchar(150) null,
    email_gmail  varchar(150) null,
    constraint fk_about_contact
        foreign key (id_eta) references about (id_eta)
            on update cascade on delete cascade
);

