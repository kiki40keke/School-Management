create table group_session
(
    id_group_session     int auto_increment
        primary key,
    id_session_promo     int null,
    id_vacation          int null,
    group_session_number int null,
    constraint fk_session_promotion_group_session
        foreign key (id_session_promo) references session_promotion (id_session_promo)
            on update cascade on delete cascade,
    constraint fk_vacation_group_session
        foreign key (id_vacation) references vacation (id_vacation)
            on update cascade on delete cascade
);

