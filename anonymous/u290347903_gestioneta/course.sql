create table course
(
    id_course                varchar(50)  not null
        primary key,
    name_course              varchar(150) null,
    registration_date_course datetime     null,
    constraint name_course
        unique (name_course)
);

create index name_course_2
    on course (name_course);

