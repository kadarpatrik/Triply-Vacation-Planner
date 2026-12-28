create database Triply default character set utf8mb4 collate utf8mb4_hungarian_ci;

create table groups(
	id int primary key AUTO_INCREMENT,
    group_name varchar(255),
    user_id_list varchar(50)
)

create table plan(
	id int primary key AUTO_INCREMENT,
    days int,
    plan text
)

create table users(
	id INT PRIMARY KEY AUTO_INCREMENT,
    username varchar(100) not null,
    email varchar(250) not null,
    password varchar(255) not null,
    interests varchar(500) DEFAULT "",
    group_id int default null,
    plan_id int default null,
    FOREIGN KEY (group_id) REFERENCES groups (id),
    FOREIGN KEY (plan_id) REFERENCES plan (id)
)
