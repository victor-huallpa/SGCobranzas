CREATE TABLE `Personal` (
  `IdPersona` int AUTO_INCREMENT PRIMARY KEY,
  `Nombre` varchar(100) NOT NULL,
  `Apellido` varchar(100) NOT NULL,
  `DNI` int(8) NOT NULL,
  `Celular` varchar(10) NOT NULL,
  `Correo` varchar(100)
);
CREATE TABLE `Usuarios` (
  `IdPersona` int NOT NULL PRIMARY KEY, 
  `Usuario` varchar(100) NOT NULL,
  `Contrasenia` varchar(100) NOT NULL,
  `Privilegio` varchar(20) NOT NULL,
  `FechaCreacion` date NOT NULL
);

CREATE TABLE `OrdenesCompra` (
  `idOC` int PRIMARY KEY AUTO_INCREMENT,
  `NumeroOC` int NOT NULL,
  `idEntidad` int NOT NULL COMMENT 'llave foranea de idEntidad TB Entidades',
  `Estado` varchar(100) NOT NULL,
  `Fase` varchar(100) NOT NULL,
  `RegistroSIAF` varchar(100) NOT NULL,
  `MontoAdeudo` DOUBLE(15,2) NOT NULL,
  `GuiaRemision` VARCHAR(100) NOT NULL,
  `Factura` VARCHAR(100) NOT NULL,
  `PDF` LONGBLOB NOT NULL,
  `FechaInterna` DATE NOT NULL,
  `FechaVencimiento` DATE NOT NULL,
  `IdProveedor` INT NOT NULL COMMENT 'llave foranea de IdProveedor TB Proveedores',
  `Descripcion` VARCHAR(255) COMMENT 'campo opcional para llenar' 
);

CREATE TABLE `Entidades` (
  `idEntidad` int PRIMARY KEY AUTO_INCREMENT,
  `Entidad` VARCHAR(100) NOT NULL,
  `UnidadEjecutora` int NOT NULL UNIQUE,
  `Direccion` VARCHAR (200) NOT NULL,
  `RUC` BIGINT NOT NULL UNIQUE,
  `IdJefeAlmacen` int COMMENT 'llave foranea de IdJefeAlmacen TB JefesAlmacen'
);
CREATE TABLE `JefesAlmacen` (
  `IdJefesAlmacen` int AUTO_INCREMENT PRIMARY KEY,
  `Nombres` varchar(100) NOT NULL,
  `Apellidos` varchar(100) NOT NULL,
  `Celular` varchar(12) NOT NULL
);
CREATE TABLE `OCregistrada` (
  `IdRegistro` int AUTO_INCREMENT PRIMARY KEY,
  `IdPersona` int NOT NULL COMMENT 'llave foranea de IdPersona TB Personas',
  `idOC` int NOT NULL COMMENT 'llave foranea de idOC TB OrdenesCompra',
  `FechaRegistro` DATE NOT NULL COMMENT 'Fecha y hora del reporte'
);
CREATE TABLE `ReportOC` (
  `IdReporte` int AUTO_INCREMENT PRIMARY KEY,
  `IdPersona` int NOT NULL COMMENT 'llave foranea de IdPersona TB Personas',
  `montoAdeudo` DOUBLE(15,2) NOT NULL ,
  `PDF`  LONGBLOB NOT NULL,
  `FechaReporte` DATE NOT NULL ,
  `HoraReporte` TIME NOT NULL 
);
CREATE TABLE `Proveedores` (
  `IdProveedor` int AUTO_INCREMENT NOT NULL PRIMARY KEY,
  `Empresa` VARCHAR (50) NOT NULL,
  `RUC` BIGINT NOT NULL,
  `Direccion` VARCHAR (100)
);

ALTER TABLE `OrdenesCompra` ADD FOREIGN KEY (`IdProveedor`) REFERENCES `Proveedores` (`IdProveedor`);

ALTER TABLE `Usuarios` ADD FOREIGN KEY (`IdPersona`) REFERENCES `Personal` (`IdPersona`);

ALTER TABLE `OrdenesCompra` ADD FOREIGN KEY (`idEntidad`) REFERENCES `Entidades` (`idEntidad`);

ALTER TABLE `Entidades` ADD FOREIGN KEY (`IdJefeAlmacen`) REFERENCES `JefesAlmacen` (`IdJefesAlmacen`);

ALTER TABLE `OCregistrada` ADD FOREIGN KEY (`IdPersona`) REFERENCES `Personal` (`IdPersona`);

ALTER TABLE `OCregistrada` ADD FOREIGN KEY (`idOC`) REFERENCES `OrdenesCompra` (`idOC`);

ALTER TABLE `ReportOC` ADD FOREIGN KEY (`IdPersona`) REFERENCES `Usuarios` (`IdPersona`);

INSERT INTO Personal (IdPersona, Nombre, Apellido, DNI, Celular, Correo) 
VALUES (1, 'victor', 'huallpa huahuacondori', 61964479, '915334671', 'huallpa@gmail.com');

INSERT INTO Usuarios (IdPersona, Usuario, Contrasenia, Privilegio, FechaCreacion) 
VALUES (1, 'huallpa', '61964479', 'MASTER', '2024-05-23');