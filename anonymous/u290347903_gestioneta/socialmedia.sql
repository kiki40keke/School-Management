create table socialmedia
(
    id_eta        varchar(100) null,
    url_facebook  varchar(200) null,
    url_instagram varchar(200) null,
    url_twitter   varchar(200) null,
    url_linkedin  varchar(200) null,
    url_youtube   varchar(200) null,
    url_github    varchar(200) null,
    url_vimeo     varchar(200) null,
    constraint fk_about_socialmedia
        foreign key (id_eta) references about (id_eta)
            on update cascade on delete cascade
);

