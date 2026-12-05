# 05. Guía de Migración del Frontend (SPA / SSR)

Para desacoplar completamente la interfaz de usuario del monolito PHP, se sugiere utilizar un framework moderno como **React**, **Vue.js (Nuxt)**, **Next.js** o **Angular**, consumiendo la API REST definida en la guía de backend.

---

## Estructura de Vistas Requeridas en el Nuevo Frontend

### 1. Vista de Login (`/login`)
- Formulario de acceso con campos de usuario y contraseña.
- Almacenamiento seguro del token JWT (localStorage / cookies seguras).
- Redirección al panel principal tras autenticación exitosa.

### 2. Panel Principal / Dashboard (`/dashboard` o `/principal`)
- Resumen de órdenes de compra, accesos directos y estadísticas generales.
- Menú de navegación lateral responsivo.

### 3. Módulo de Gestión de Usuarios (`/usuarios`)
- Tabla de listado de usuarios con opciones de búsqueda y paginación.
- Modal o vista de registro / edición de usuarios y roles (`MASTER`, etc.).

### 4. Módulo de Entidades (`/entidades`)
- Listado de entidades públicas y unidades ejecutoras.
- Formulario de alta y edición con validación de RUC.

### 5. Módulo de Proveedores (`/proveedores`)
- Listado, alta, modificación y baja de proveedores.

### 6. Módulo de Órdenes de Compra (`/ordenes-compra`)
- Tabla de órdenes de compra registradas.
- Formulario wizard o modal para registrar nueva OC y asociarla al personal.
- Opción para modificar o eliminar registros.

### 7. Módulo de Reportes (`/reportes`)
- Filtros por fecha, entidad o proveedor.
- Vista previa de reportes y botón de descarga de PDF generado por el backend.
