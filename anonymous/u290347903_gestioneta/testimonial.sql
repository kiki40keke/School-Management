create table testimonial
(
    id_testimonial                int auto_increment
        primary key,
    name_testimonial              varchar(150)  null,
    profession_testimonial        varchar(100)  null,
    description_testimonial       varchar(1000) null,
    image_testimonial             text          null,
    registration_date_testimonial datetime      null
);

