create table fee_program
(
    id_fee_program                int auto_increment
        primary key,
    id_program                    varchar(50)         null,
    id_session_promo              int                 null,
    registration_fee              decimal(10, 2)      null,
    entrance_fee                  decimal(10, 2)      null,
    enabled_month_fee             enum ('oui', 'non') null,
    session_or_month_fee          decimal(10, 2)      null,
    total_fee_program             decimal(10, 2)      null,
    details_fee_program           varchar(255)        null,
    registration_date_fee_program datetime            null,
    constraint fk_fee_program_program
        foreign key (id_program) references program (id_program)
            on update cascade on delete cascade,
    constraint fk_fee_program_session_promotion
        foreign key (id_session_promo) references session_promotion (id_session_promo)
            on update cascade on delete cascade
);

