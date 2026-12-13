CREATE DATABASE Dormnet_db;
use dormnet_db;

create table users(
    id int auto_increment PRIMARY KEY,
    name varchar(100) not null,
    email varchar(150) not null unique,
    password_hash varchar(255) not ull,
    created_at timestamp default current_timestamp
);

create table routers(
    id int auto_increment PRIMARY KEY,
    user_id int not null,
    title varchar(120) not null,
    block varchar(50) not null,
    speed varchar(50) not null,
    price varchar(30)not null,
    image_path varchar(255),
    created_at timestamp default current_timestamp,
    foreign key(user_id) references users(id)
);