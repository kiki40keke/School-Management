/* 14 -- vacation */
create table vacation(
    id_vacation int primary key AUTO_INCREMENT,
    name_vaction ENUM('Matin','Median','Soir','Week-end')
);

insert into vacation (name_vaction) values
('Matin'),
('Median'),
('Soir'),
('Week-end');

/* 15 -- session promotion */
create  table session_promotion(
    id_session_promo int primary key AUTO_INCREMENT,
    start_session date UNIQUE,
    registration_date_session datetime
);
ALTER TABLE `session_promotion` ADD INDEX (`start_session`);

/* 16 -- groupe session */
create table group_session(
    id_group_session int primary key AUTO_INCREMENT,
    id_session_promo int,
    id_vacation int,
    group_session_number int 
); 


alter table group_session add constraint fk_session_promotion_group_session foreign key (id_session_promo) references session_promotion(id_session_promo) ON DELETE CASCADE ON UPDATE CASCADE;

alter table group_session add constraint fk_vacation_group_session foreign key (id_vacation) references vacation(id_vacation) ON DELETE CASCADE ON UPDATE CASCADE;

/* 17 -- classroom */
create table classroom(
    id_classroom int primary key AUTO_INCREMENT,
    name_classroom varchar(255),
    registration_date_classroom datetime
);



