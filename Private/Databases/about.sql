/* 2 -- about */
create table about(
    id_eta varchar(100) primary key,
    mission text,
    objective text,
    vision text,
    presentation text,
    philosophy text,
    image_presentation text,
    image_philosophie text
);

insert into about values('eta12345','ma mission','mon objectif','ma vision','mon histoire','ma philosophie','img/440178philosophie783296.jpg','img/840900presentation825290.jpg');

/* 3 -- contact */ 
create table contact(
    id_eta varchar(100),
    adress varchar(300),
    phone varchar(20),
    segond_phone varchar(20),
    email_domain varchar(150),
    email_gmail varchar(150)
);

alter table contact add constraint fk_about_contact foreign key (id_eta) references about(id_eta) ON DELETE CASCADE ON UPDATE CASCADE;

insert into contact VALUES('eta12345','delmas 75','38213456','23456781','eta@locahost.com','eta@gmail.com');

/* 4 -- social  media */
create table socialmedia(
    id_eta varchar(100),
    url_facebook varchar(200),
    url_instagram varchar(200),
    url_twitter varchar(200),
    url_linkedin varchar(200),
    url_youtube varchar(200),
    url_github varchar(200),
    url_vimeo varchar(200)
);


alter table socialmedia add constraint fk_about_socialmedia foreign key (id_eta) references about(id_eta) ON DELETE CASCADE ON UPDATE CASCADE;

insert into socialmedia VALUES('eta12345','https://web.facebook.com/','https://www.instagram.com/','https://twitter.com/home?lang=fr',
'https://www.linkedin.com/feed/','https://www.youtube.com/','https://github.com/','https://vimeo.com/fr/');

/* 5 -- testimonial */
create table testimonial(
    id_testimonial int primary key AUTO_INCREMENT,
    name_testimonial varchar(150),
    profession_testimonial varchar(100),
    description_testimonial varchar(300),
    image_testimonial text,
    registration_date_testimonial DATETIME
);

create table galery(
    id_picture_galery int primary key AUTO_INCREMENT,
    title_picture_galery varchar(200),
    picture_galery text,
    registration_date_picture_galery DATETIME
);

/* 7.1 -- administration */
create table admnistration(
    id_admin varchar(60) primary key,
    id_person int UNIQUE,
    function_admin varchar(120),
    description_admin TEXT,
    url_cv_admin  TEXT,
    picture_admin TEXT,
    statut_admin bit,
    registration_date_admin DATETIME
);

alter table admnistration add constraint fk_per_admin foreign key (id_person) references personn(id_person) ON DELETE CASCADE ON UPDATE CASCADE;

create table role_user(
    id_role VARCHAR(1) primary key,
    role varchar(60)
);

INSERT INTO role_user VALUES ('E','Etudiant'),('A','Administrateur'),('M','Employé');

create table users(
    id_user int primary key AUTO_INCREMENT,
    id_person int,
    username VARCHAR(60) UNIQUE,
    password TEXT,
    id_role VARCHAR(1),
    token text,
    statut bit,
    created_at DATETIME
);
alter table users add constraint fk_per_users foreign key (id_person) references personn(id_person) ON DELETE CASCADE ON UPDATE CASCADE;
alter table users add constraint fk_role_user_use foreign key (id_role) references role_user(id_role) ON DELETE CASCADE ON UPDATE CASCADE;

create table user_permission(
    id_permission int primary key AUTO_INCREMENT,
    id_user int,
    page_name VARCHAR(255) NOT NULL,
    can_cud INT,
);

alter table  user_permission add  constraint  fk_user_permission foreign key (id_user) references  users (id_user) ON DELETE  CASCADE  ON UPDATE CASCADE;


create table user_confirm(
    id_code int primary key AUTO_INCREMENT,
    id_user int,
    code int
);
alter table  user_confirm add  constraint  fk_user_confirm foreign key (id_user) references  users (id_user) ON DELETE  CASCADE  ON UPDATE CASCADE;

create table register_user(
    id_user int primary key AUTO_INCREMENT,
    email_person varchar(80) UNIQUE,
    id_role VARCHAR(1),
    code int,
    date_expiration DATETIME
);

alter table register_user add constraint fk_role_users foreign key (id_role) references role_user(id_role) ON DELETE CASCADE ON UPDATE CASCADE;
alter table register_user add constraint fk_per_register_user foreign key (email_person) references personn(email_person) ON DELETE CASCADE ON UPDATE CASCADE;


