# Esquema de la Base de Datos

## Tabla `Personal`
Contiene la información personal de las personas registradas.

| Columna   | Tipo         | Restricciones                              |
|-----------|--------------|--------------------------------------------|
| IdPersona | int          | AUTO_INCREMENT PRIMARY KEY                 |
| Nombre    | varchar(100) | NOT NULL                                    |
| Apellido  | varchar(100) | NOT NULL                                    |
| DNI       | int(8)       | NOT NULL                                    |
| Celular   | varchar(10)  | NOT NULL                                    |
| Correo    | varchar(100) | -                                           |

## Tabla `Usuarios`
Contiene la información de los usuarios asociados a las personas.

| Columna       | Tipo         | Restricciones                                  |
|---------------|--------------|------------------------------------------------|
| IdPersona     | int          | NOT NULL, FOREIGN KEY (`IdPersona`) REFERENCES `Personas` (`IdPersona`) |
| Usuario       | varchar(100) | NOT NULL                                       |
| Contrasenia   | varchar(100) | NOT NULL                                       |
| Privilegio    | varchar(20)  | YES NULL                                       |
| FechaCreacion | date         | NOT NULL                                       |

## Tabla `OrdenesCompra`
Contiene la información de las órdenes de compra.

| Columna           | Tipo           | Restricciones                                                   |
|-------------------|----------------|-----------------------------------------------------------------|
| idOC              | int            | PRIMARY KEY AUTO_INCREMENT                                      |
| NumeroOC          | int            | NOT NULL                                                        |
| idEntidad               | int         | NOT NULL, FOREIGN KEY (`idEntidad`) REFERENCES `Entidades` (`idEntidad`)     |
| Estado            | varchar(100)   | NOT NULL                                                        |
| Fase              | varchar(100)   | NOT NULL                                                        |
| RegistroSIAF      | varchar(100)   | NOT NULL                                                        |
| MontoAdeudo       | DOUBLE(15,2)   | NOT NULL                                                        |
| GuiaRemision      | VARCHAR(100)   | NOT NULL                                                        |
| Factura           | VARCHAR(100)   | NOT NULL                                                        |
| PDF               | LONGBLOB       | NOT NULL                                                        |
| FechaEmicion      | DATE           | NOT NULL                                                        |
| FechaVencimiento  | DATE           | NOT NULL                                                        |
| IdProveedor       | INT            | NOT NULL, FOREIGN KEY (`IdProveedor`) REFERENCES `Proveedores` (`IdProveedor`) |

## Tabla `Entidades`
Contiene la información de las entidades.

| Columna        | Tipo         | Restricciones                                      |
|----------------|--------------|----------------------------------------------------|
| idEntidad            | int       | PRIMARY KEY                                        |
| Entidad        | VARCHAR(100) | NOT NULL                                           |
| UnidadEjecutora   | int            | NOT NULL                                                        |
| Direccion      | VARCHAR(200) | NOT NULL                                           |
| RUC            | BIGINT       | PRIMARY KEY                                        |
| IdJefeAlmacen  | int          | FOREIGN KEY (`IdJefeAlmacen`) REFERENCES `JefesAlmacen` (`IdJefesAlmacen`) |

## Tabla `JefesAlmacen`
Contiene la información de los jefes de almacén.

| Columna         | Tipo         | Restricciones          |
|-----------------|--------------|------------------------|
| IdJefesAlmacen  | int          | AUTO_INCREMENT PRIMARY KEY |
| Nombres         | varchar(100) | NOT NULL               |
| Apellidos       | varchar(100) | NOT NULL               |
| Celular         | varchar(12)  | NOT NULL               |

## Tabla `ReportesCobranzas`
Contiene la información de los reportes de cobranzas.

| Columna       | Tipo | Restricciones |
|---------------|------|--------------------------------------------------------|
| IdReporte     | int  | AUTO_INCREMENT PRIMARY KEY                             |
| IdPersona     | int  | NOT NULL, FOREIGN KEY (`IdPersona`) REFERENCES `Personas` (`IdPersona`) |
| idOC          | int  | NOT NULL, FOREIGN KEY (`idOC`) REFERENCES `OrdenesCompra` (`idOC`)      |
| FechaReporte  | date | -                                                      |

## Tabla `Proveedores`
Contiene la información de los proveedores.

| Columna    | Tipo         | Restricciones |
|------------|--------------|--------------------------------------------|
| IdProveedor| int          | AUTO_INCREMENT NOT NULL PRIMARY KEY        |
| Empresa    | VARCHAR(50)  | NOT NULL                                   |
| RUC        | BIGINT       | NOT NULL                                   |
| Direccion  | VARCHAR(100) | -                                          |

## Relaciones y Constraints
- `Usuarios.IdPersona` es una llave foránea que referencia `Personas.IdPersona`.
- `OrdenesCompra.idEntidad` es una llave foránea que referencia `Entidades.idEntidad`.
- `Entidades.IdJefeAlmacen` es una llave foránea que referencia `JefesAlmacen.IdJefesAlmacen`.
- `ReportesCobranzas.IdPersona` es una llave foránea que referencia `Personas.IdPersona`.
- `ReportesCobranzas.idOC` es una llave foránea que referencia `OrdenesCompra.idOC`.
- `OrdenesCompra.IdProveedor` es una llave foránea que referencia `Proveedores.IdProveedor`.

