create database tarefas;
use tarefas;

create table usuarios (
id int auto_increment primary key,
usuario varchar(100) not null unique,
senha varchar(32) not null
);

create table tarefas (
id int auto_increment primary key,
titulo varchar(255) not null,
descricao varchar(500),
status_ enum ("pendente", "concluída")
);

insert into usuarios (usuario, senha) values 
("admin", MD5('123456')
);
