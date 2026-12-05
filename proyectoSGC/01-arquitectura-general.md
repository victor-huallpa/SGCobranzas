# 01. Arquitectura General del Proyecto SGCobranzas

## Descripción del Proyecto
**SGCobranzas** es un sistema web diseñado originalmente para gestionar procesos de cobranza y control de órdenes de compra (para la empresa Purusis / Senati). El monolito actual está construido en PHP nativo utilizando Programación Orientada a Objetos (POO), patrones de diseño propios (arquitectura MVC casera con clases de controladoras y modelos), PDO para la persistencia de datos y DomPDF para la generación de reportes en PDF.

---

## Estructura Actual del Repositorio
- `config/`: Archivos de configuración de base de datos (`dataBase.php`).
- `src/controller/`: Controladores encargados de la lógica de negocio y redireccionamientos (`Clogin.php`, `Cprincipal.php`, `CordenesC.php`, etc.).
- `src/model/`: Modelos de acceso a datos utilizando PDO (`Mlogin.php`, `Mprincipal.php`, etc.).
- `src/views/`: Vistas PHP y layouts de la interfaz (`principal.php`, `login.php`, `ordenesC.php`, etc.).
- `proyecto/`: Documentación original, diagramas UML, esquemas ERD (`.drawio`, `.sql`).
- `vistashtml/`: Prototipos HTML estáticos iniciales.

---

## Diagnóstico y Limitaciones del Monolito
1. **Acoplamiento Fuerte:** Las vistas mezclan lógica de presentación, HTML y llamadas directas a sesiones o controladores sin un enrutador robusto centralizado.
2. **Gestión de Sesiones:** Uso de `session_start()` con nombres personalizados (`session_name('inicio_sesion')`) dispersos en los controladores.
3. **Mantenibilidad:** La estructura dificulta el testing unitario, la escalabilidad y el despliegue independiente del frontend y el backend.

---

## Propuesta de Migración (Separación Backend / Frontend)
Para modernizar el sistema y permitir que otro equipo o agente continúe el desarrollo con frameworks modernos manteniendo la base de datos existente:
- **Backend:** Desarrollar una API RESTful (ej. Laravel, Node.js con Express/NestJS, o Spring Boot) que exponga endpoints JSON autenticados por JWT o sesiones seguras.
- **Frontend:** Construir una aplicación SPA (Single Page Application) o SSR utilizando React, Vue.js, Next.js o Angular que consuma la API RESTful.
- **Base de Datos:** Mantener intacta la estructura relacional actual de MySQL (tablas `Personal`, `Usuarios`, `Entidades`, `JefesAlmacen`, `Proveedores`, `OrdenesCompra`, `OCregistrada`, `ReportOC`).
