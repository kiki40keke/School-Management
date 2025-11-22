create table session_promotion
(
    id_session_promo          int auto_increment
        primary key,
    start_session             date     null,
    registration_date_session datetime null,
    constraint start_session
        unique (start_session)
);

create index start_session_2
    on session_promotion (start_session);

