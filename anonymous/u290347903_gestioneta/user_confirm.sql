create table user_confirm
(
    id_code int auto_increment
        primary key,
    id_user int null,
    code    int null,
    constraint fk_user_confirm
        foreign key (id_user) references users (id_user)
            on update cascade on delete cascade
);

