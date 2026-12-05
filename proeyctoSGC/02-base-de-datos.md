# 02. Análisis de la Base de Datos

El sistema **SGCobranzas** utiliza una base de datos relacional en MySQL. Los esquemas y scripts de creación se encuentran en los archivos `proyecto/REFINAR/bd.sql` y `proyecto/REFINAR/bd2.sql`.

La base de datos actual debe **conservarse sin modificaciones estructurales** para garantizar la compatibilidad con los datos existentes.

---

## Tablas Principales y Relaciones

### 1. `Personal`
Almacena la información de las personas (empleados, administradores, personal operativo).
- `IdPersona` (PK, INT, Auto-increment)
- `Nombre` (VARCHAR)
- `Apellido` (VARCHAR)
- `DNI` (INT / VARCHAR)
- `Celular` (VARCHAR)
- `Correo` (VARCHAR)

### 2. `Usuarios`
Credenciales y credenciales de acceso al sistema vinculadas al personal.
- `IdUsuario` / Relación por `IdPersona` (FK a `Personal.IdPersona`)
- `Usuario` (VARCHAR, Username único)
- `Contrasenia` (VARCHAR, soporta texto plano o hashes `password_hash` / `password_verify`)
- `Privilegio` (VARCHAR: Ej. `'MASTER'`, `'ADMIN'`, `'INACTIVO'`, etc.)
- `FechaCreacion` (DATE)

### 3. `JefesAlmacen`
- `IdJefesAlmacen` (PK)
- `Nombres`, `Apellidos`, `Celular`

### 4. `Entidades`
Entidades públicas o unidades ejecutoras asociadas.
- `idEntidad` (PK)
- `Entidad` (VARCHAR)
- `UnidadEjecutora` (INT)
- `Direccion` (VARCHAR)
- `RUC` (VARCHAR / BIGINT)
- `IdJefeAlmacen` (FK a `JefesAlmacen`)

### 5. `Proveedores`
- `IdProveedor` (PK)
- `Empresa` (VARCHAR)
- `RUC` (VARCHAR)
- `Contacto`, `Celular`, `Correo`

### 6. `OrdenesCompra`
- `idOC` (PK)
- `NumeroOC` (VARCHAR)
- `Monto` / Detalles de la orden.

### 7. `OCregistrada`
Tabla intermedia o registro de órdenes de compra procesadas por personal.
- `idOCregistrada` (PK)
- `IdPersona` (FK a `Personal`)
- `idOC` (FK a `OrdenesCompra`)
- Datos adicionales de seguimiento.

### 8. `ReportOC`
Reportes generados de órdenes de compra / cobranzas.
- `idReport` (PK)
- `IdPersona` (FK a `Usuarios` / `Personal`)
- `montoAdeudo` (DECIMAL)
- `PDF` (VARCHAR / BLOB ruta del archivo)
- `FechaReporte`, `HoraReporte`

---

## Consideraciones para la Migración
- Al migrar a una API REST (ej. Laravel Eloquent / Prisma / TypeORM), se deben mapear los modelos ORM respetando exactamente los nombres de las tablas y llaves foráneas (`Personal`, `Usuarios`, `Entidades`, `JefesAlmacen`, `Proveedores`, `OrdenesCompra`, `OCregistrada`, `ReportOC`).
- Las contraseñas en los seeds actuales (`bd.sql` / `bd2.sql`) pueden estar en texto plano (`password123`, `61964479`), pero la nueva API debe asegurar el uso de hashing seguro (`bcrypt` / `argon2`) manteniendo compatibilidad al primer login si fuera necesario.
