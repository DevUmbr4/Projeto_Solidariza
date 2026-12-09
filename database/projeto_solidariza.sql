create table usuarios (
id_usuario int primary key auto_increment,
nome varchar(100) not null,
email varchar(100) not null unique,
senha varchar(255) not null,
cep char(8) not null,
logradouro varchar(200),
bairro varchar(200),
localidade varchar(200),
uf varchar(2),
nivel_acesso enum('doador', 'admin') default 'doador',
data_cadastro datetime default current_timestamp
);

create table campanhas (
id_campanha int primary key auto_increment,
titulo varchar(100) not null,
descricao text not null,
status enum('ativa', 'encerrada') default 'ativa',
data_criacao datetime default current_timestamp
);

create table doacoes (
id_doacao int primary key auto_increment,
usuario_id int,
campanha_id int,
item_descricao varchar(255) not null,
quantidade int not null,
status_logistica enum('pendente', 'aprovado', 'coletado') default 'pendente',
data_registro datetime default current_timestamp
);

insert into campanhas (titulo, descricao, status) values
('Campanha do agasalho', 'Arrecadação de roupas de inverno, cobertores e calçados em bom estado', 'ativa'),
('Cesta básica solidária', 'Doe alimentos não perecíveis e itens de higiene.', 'ativa'),
('Móveis que transformam', 'Doe móveis usados e eletrodomésticos em bom estado.', 'ativa'),
('Campanha teste', 'campanha de teste', 'encerrada');

SELECT count(*) from campanhas;
SELECT * from usuarios;
SELECT * from campanhas;

select id, titulo, descricao, status
from campanhas 
where status = 'ativa'
order by id desc;

update campanhas set status = 'encerrada' where id = 4;
update campanhas set status = 'encerrada' where id = 2;

select id, titulo, descricao, status
from campanhas
where status = 'ativa'
order by id desc;

drop table usuarios, campanhas, doacoes;