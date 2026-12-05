# 03. Módulos y Funcionalidades del Sistema

El sistema cuenta con los siguientes módulos funcionales identificados en la arquitectura actual y prototipos:

## 1. Módulo de Autenticación (Login)
- **Controlador:** `src/controller/Clogin.php`
- **Modelo:** `src/model/Mlogin.php`
- **Vista:** `src/views/view/login.php`
- **Funcionalidad:** Validación de usuario y contraseña contra la tabla `Usuarios` y `Personal`. Maneja privilegios (`MASTER`, inactivos, etc.) y variables de sesión.

## 2. Módulo de Usuarios y Personal
- **Controladores:** `src/controller/Cusuarios.php`, `src/controller/Csession.php`
- **Modelos:** `src/model/Musuarios.php`
- **Vistas:** `src/views/view/usuarios.php`, `src/views/view/registrar_u.php`, `src/views/view/datos_u.php`
- **Funcionalidad:** CRUD de usuarios y personal, asignación de privilegios y datos de perfil.

## 3. Módulo de Entidades
- **Controlador:** `src/controller/Centidades.php`, `src/controller/Cregsitrar_entidad.php`
- **Modelo:** `src/model/Mentidades.php`, `src/model/registrarEModel.php`
- **Vistas:** `src/views/view/entidades.php`
- **Funcionalidad:** Gestión de entidades públicas, unidades ejecutoras y jefes de almacén asociados.

## 4. Módulo de Proveedores
- **Controlador:** `src/controller/Cproveedores.php`
- **Modelo:** `src/model/Mproveedores.php`
- **Vistas:** `src/views/view/proveedores.php`
- **Funcionalidad:** Registro y administración de empresas proveedoras y datos de contacto.

## 5. Módulo de Órdenes de Compra (OC)
- **Controlador:** `src/controller/CordenesC.php`, `src/controller/Cregistrar_oc.php`, `src/controller/Cmodificar.php`
- **Modelo:** `src/model/Mregistrar_oc.php`, `src/model/Mmodificar.php`
- **Vistas:** `src/views/view/ordenesC.php`, `src/views/view/modificar.php`
- **Funcionalidad:** Registro, modificación, listado y eliminación de órdenes de compra.

## 6. Módulo de Reportes y PDF
- **Controlador:** `src/controller/Cgenerar_r.php`, `src/controller/Cpdf.php`, `src/controller/generar_pdf.php`
- **Modelo:** `src/model/Mgenerar_r.php`
- **Vistas:** `src/views/view/generarR.php`, `src/views/view/reportes_general.php`
- **Librería:** DomPDF (`src/dompdf/`)
- **Funcionalidad:** Generación de reportes de cobranza y exportación a formato PDF.
