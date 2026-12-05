CREATE TABLE `Personal` (--seleccionar hehco
  `IdPersona` int AUTO_INCREMENT PRIMARY KEY,
  `Nombre` varchar(100) NOT NULL,
  `Apellido` varchar(100) NOT NULL,
  `DNI` int(8) NOT NULL,
  `Celular` varchar(10) NOT NULL,
  `Correo` varchar(100)
);
CREATE TABLE `Usuarios` (--seleccion hecho
  `IdPersona` int NOT NULL COMMENT 'llave foranea de IdPersonas TB Personas',
  `Usuario` varchar(100) NOT NULL,
  `Contrasenia` varchar(100) NOT NULL,
  `Privilegio` varchar(20) NOT NULL,
  `FechaCreacion` date NOT NULL
);
-- datos ordenes de compra
CREATE TABLE `OrdenesCompra` (--registrar hecho
  `idOC` int PRIMARY KEY AUTO_INCREMENT ,
  `NumeroOC` int NOT NULL,
  `idEntidad` int NOT NULL COMMENT 'llave foranea de idEntidad TB Entidades',
  `Estado` varchar(100) NOT NULL,
  `Fase` varchar(100) NOT NULL,
  `RegistroSIAF` varchar(100) NOT NULL,
  `MontoAdeudo` DOUBLE(15,2) NOT NULL,
  `GuiaRemision` VARCHAR(100) NOT NULL,
  `Factura` VARCHAR(100) NOT NULL,
  `PDF`  LONGBLOB NOT NULL,
  `FechaInterna` DATE NOT NULL,
  `FechaVencimiento` DATE NOT NULL,
  `IdProveedor` INT NOT NULL COMMENT 'llave foranea de IdProveedor TB Proveedores',
  `Descripcion` VARCHAR COMMENT 'campo opcional para llenar'
);
CREATE TABLE `Entidades` (--registrar hecho
  `idEntidad` int PRIMARY KEY AUTO_INCREMENT,
  `Entidad` VARCHAR(100) NOT NULL,
  `UnidadEjecutora` int NOT NULL UNIQUE,
  `Direccion` VARCHAR (200) NOT NULL,
  `RUC` BIGINT NOT NULL UNIQUE,
  `IdJefeAlmacen` int COMMENT 'llave foranea de IdJefeAlmacen TB JefesAlmacen'
);
CREATE TABLE `JefesAlmacen` ( --registrar hecho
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
CREATE TABLE `Proveedores` (--registro hecho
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

--consultas JOIN
  --personas y usuarios
  SELECT 
      p.IdPersona,
      p.Nombre,
      p.Apellido,
      u.Usuario,
      u.FechaCreacion
  FROM 
      Personas p
  JOIN 
      Usuarios u ON p.IdPersona = u.IdPersona;
    -- orden compra, entidad y proveedor
    SELECT 
      oc.idOC,
      oc.NumeroOC,
      oc.Estado,
      oc.Fase,
      oc.RegistroSIAF,
      oc.MontoAdeudo,
      oc.UnidadEjecutora,
      oc.GuiaRemision,
      oc.Factura,
      oc.FechaInterna,
      oc.FechaVencimiento,
      e.Entidad,
      e.Direccion AS DireccionEntidad,
      p.Empresa AS Proveedor,
      p.Direccion AS DireccionProveedor
  FROM 
      OrdenesCompra oc
  JOIN 
      Entidades e ON oc.RUC = e.RUC
  JOIN 
      Proveedores p ON oc.IdProveedor = p.IdProveedor;

  --entidad y jefe almacen
  SELECT 
    e.Entidad,
    e.Direccion,
    e.RUC,
    ja.Nombres AS JefeNombre,
    ja.Apellidos AS JefeApellido,
    ja.Celular AS JefeCelular
  FROM 
      Entidades e
  JOIN 
      JefesAlmacen ja ON e.IdJefeAlmacen = ja.IdJefesAlmacen;

  --reporteCo, persona y orden compra
  SELECT 
    rc.IdReporte,
    rc.FechaReporte,
    p.Nombre,
    p.Apellido,
    oc.NumeroOC,
    oc.Estado,
    oc.Fase
  FROM 
      ReportesCobranzas rc
  JOIN 
      Personas p ON rc.IdPersona = p.IdPersona
  JOIN 
      OrdenesCompra oc ON rc.idOC = oc.idOC;

--consultas mostrar tablas entidad, orden compra, proveedor y jefe almacen
  SELECT 
      idOC,
      NumeroOC,
      RUC,
      Estado,
      Fase,
      RegistroSIAF,
      MontoAdeudo,
      UnidadEjecutora,
      GuiaRemision,
      Factura,
      FechaInterna,
      FechaVencimiento,
      IdProveedor,
      Descripcion
  FROM 
      OrdenesCompra;
  SELECT 
      *
  FROM 
      JefesAlmacen;
  SELECT 
      *
  FROM 
      Entidades;
  SELECT 
      *
  FROM 
      Proveedores;

--insertar datos
  INSERT INTO Personal (Nombre, Apellido, DNI, Celular, Correo) VALUES
  ('Juan', 'Perez', 12345678, '9876543210', 'juan.perez@example.com'),
  ('Maria', 'Gonzalez', 23456789, '9876543211', 'maria.gonzalez@example.com'),
  ('Carlos', 'Lopez', 34567890, '9876543212', 'carlos.lopez@example.com'),
  ('Ana', 'Martinez', 45678901, '9876543213', 'ana.martinez@example.com'),
  ('Luis', 'Rodriguez', 56789012, '9876543214', 'luis.rodriguez@example.com');
  INSERT INTO Usuarios (IdPersona, Usuario, Contrasenia, FechaCreacion) VALUES
  (1, 'juanp', 'password123', '2024-05-01'),
  (2, 'mariag', 'password123', '2024-05-02'),
  (3, 'carlosl', 'password123', '2024-05-03'),
  (4, 'anam', 'password123', '2024-05-04'),
  (5, 'luisr', 'password123', '2024-05-05');
  INSERT INTO `Entidades` (`Entidad`, `UnidadEjecutora`, `Direccion`, `RUC`, `IdJefeAlmacen`) VALUES
  ('MUNICIPALIDAD DISTRITAL DE QUIACA', 301690, 'Calle Principal Nº 1', 20448119711, 6),
  ('MUNICIPALIDAD DISTRITAL DE SAN JUAN DEL ORO', 301691, 'Av. Secundaria Nº 2', 20542753316, 7),
  ('MUNICIPALIDAD DISTRITAL DE YANAHUAYA', 301692, 'Jr. Terciario Nº 3', 20605963928, 8),
  ('MUNICIPALIDAD DISTRITAL DE ALTO INAMBARI', 301693, 'Pasaje Cuarto Nº 4', 20712345678, 9);
  INSERT INTO `JefesAlmacen` (`Nombres`, `Apellidos`, `Celular`) VALUES
  ('Juan', 'Pérez', '1234567890'),
  ('María', 'García', '0987654321'),
  ('Carlos', 'López', '1122334455'),
  ('Ana', 'Martínez', '6677889900'),
  ('Luis', 'Rodríguez', '5566778899');

SELECT p.Nombre, r.montoAdeudo, r.PDF, r.FechaReporte, r.HoraReporte from ReportOC r join Personal p on r.IdPersona = p.IdPersona where r.FechaReporte = "2024-05-31" and REchaReporte = "2024-06-01";
SELECT p.Nombre, r.montoAdeudo, r.PDF, r.FechaReporte, r.HoraReporte FROM ReportOC r JOIN Personal p ON r.IdPersona = p.IdPersona  WHERE r.FechaReporte BETWEEN '2024-05-31' AND '2024-06-01';
SELECT e.idEntidad, p.IdProveedor FROM Entidades e JOIN Proveedores p WHERE e.Entidad = '$nombreEntidad' AND p.Empresa = '$nombreProveedor';

SELECT 
    p.IdPersona, 
    p.Nombre, 
    p.Apellido, 
    p.DNI, 
    p.Celular, 
    p.Correo, 
    u.Usuario, 
    u.Contrasenia, 
    u.Privilegio, 
    u.FechaCreacion
FROM 
    Personal p
JOIN 
    Usuarios u 
ON 
    p.IdPersona = u.IdPersona
WHERE 
    u.Usuario = 'nombre_a_buscar'
    AND
    u.Contrasenia = 'nombre_a_buscar';
-- filtrador de consultas
SELECT OC.idOC, OC.NumeroOC, E.Entidad, OC.Estado, OC.Fase
FROM OrdenesCompra OC
INNER JOIN Entidades E ON OC.idEntidad = E.idEntidad
WHERE 
    (OC.NumeroOC = :numeroOC OR :numeroOC IS NULL)
    AND (E.Entidad = :entidad OR :entidad IS NULL)
    AND (OC.Fase = :fase OR :fase IS NULL)
    AND (OC.Estado = :estado OR :estado IS NULL);