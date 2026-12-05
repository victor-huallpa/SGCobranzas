# 04. Guía de Migración del Backend (API REST)

Para separar el backend del frontend y construir una API robusta (recomendado: Laravel, Node.js/Express, o Spring Boot), se deben implementar los siguientes endpoints RESTful conectándose a la base de datos MySQL existente (`SGCobranzas`).

---

## Especificación de Endpoints por Módulo

### 1. Autenticación (`/api/auth`)
- `POST /api/auth/login`
  - **Body:** `{ "usuario": "string", "passU": "string" }`
  - **Respuesta:** Token JWT o sesión y datos del usuario con su privilegio.
- `POST /api/auth/logout`
  - **Headers:** Bearer Token
  - **Respuesta:** 200 OK

### 2. Usuarios (`/api/usuarios`)
- `GET /api/usuarios` - Listar usuarios y personal.
- `POST /api/usuarios` - Crear nuevo usuario y personal asociado.
- `PUT /api/usuarios/{id}` - Actualizar datos de usuario.
- `DELETE /api/usuarios/{id}` - Desactivar o eliminar usuario.

### 3. Entidades (`/api/entidades`)
- `GET /api/entidades` - Listar entidades y unidades ejecutoras.
- `POST /api/entidades` - Registrar entidad.
- `PUT /api/entidades/{id}` - Modificar entidad.
- `DELETE /api/entidades/{id}` - Eliminar entidad.

### 4. Proveedores (`/api/proveedores`)
- `GET /api/proveedores` - Listar proveedores.
- `POST /api/proveedores` - Registrar proveedor.
- `PUT /api/proveedores/{id}` - Actualizar proveedor.
- `DELETE /api/proveedores/{id}` - Eliminar proveedor.

### 5. Órdenes de Compra (`/api/ordenes-compra`)
- `GET /api/ordenes-compra` - Listar órdenes de compra.
- `POST /api/ordenes-compra` - Registrar orden de compra.
- `PUT /api/ordenes-compra/{id}` - Modificar orden de compra.
- `DELETE /api/ordenes-compra/{id}` - Eliminar orden de compra.

### 6. Reportes y PDF (`/api/reportes`)
- `GET /api/reportes` - Listar reportes de cobranza.
- `POST /api/reportes/generar` - Generar reporte y retornar PDF (o URL del PDF generado mediante DomPDF / librería equivalente en el nuevo stack).
