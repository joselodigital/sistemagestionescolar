create table usuario
(id_usuario int(11) not null auto_increment primary key,
nomb_usua varchar(255) not null,
carg_usua varchar(255) not null,
emai_usua varchar(255) not null unique key,
password text not null,
fyh_creacion datetime null,
fyh_actualizacion datetime null,
esta_usua varchar(1)
)ENGINE=InnoDB;

insert into usuario(nomb_usua,carg_usua,emai_usua,password,fyh_creacion,esta_usua)
values('EDWIN FARRO','ADMINISTRADOR','efarro@gmail.com','123','2025-10-13 21:36:00','1');

insert into usuario(nomb_usua,carg_usua,emai_usua,password,fyh_creacion,esta_usua)
values('KIMBERLY ROBLES','ADMINISTRADOR','krobles@gmail.com','456','2025-10-20 18:07:00','1');

INSERT INTO usuario (nomb_usua, carg_usua, emai_usua, password, fyh_creacion, esta_usua)
VALUES ('JOSELO', 'ADMINISTRADOR', 'joselodigital.peru@gmail.com', '123456', '2025-10-27 18:00:00', '1');

create table rol(
    id_rol int(11) not null auto_increment primary key,
    nomb_rol varchar(255) not null unique key,
    fyh_creacion datetime null,
    fyh_actualizacion datetime null,
    esta_rol char(1)
)ENGINE=InnoDB;

insert into rol(nomb_rol,fyh_creacion,esta_rol) values('ADMINISTRADOR','2025-10-27 10:00:00','1');
insert into rol(nomb_rol,fyh_creacion,esta_rol) values('DIRECTOR ACADEMICO','2025-10-27 14:30:00','1');
insert into rol(nomb_rol,fyh_creacion,esta_rol) values('DIRECTOR ADMINISTRATIVO','2025-10-27 09:00:00','1');
insert into rol(nomb_rol,fyh_creacion,esta_rol) values('CONTADOR','2025-10-27 11:45:00','1');
insert into rol(nomb_rol,fyh_creacion,esta_rol) values('SECRETARIA','2025-10-27 09:20:00','1');

