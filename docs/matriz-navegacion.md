# Matriz de Navegación por Tipo de Usuario - ReservaSpace

Documento de especificación de rutas, control de acceso y redirecciones implementadas para el **Hito 1** (Lenguaje de Programación III · Mg. Omar Sulca Correa · UDH).

---

## 1. Matriz de Control de Acceso

| Módulo / Ruta | URL | Método | Middleware | Invitado | Cliente | Proveedor | Admin | Comportamiento sin permiso |
| :--- | :--- | :---: | :--- | :---: | :---: | :---: | :---: | :--- |
| **Inicio Público** | `/` | `GET` | Web | ✅ Sí | ✅ Sí | ✅ Sí | ✅ Sí | Página pública de bienvenida |
| **Login** | `/login` | `GET` | Guest | ✅ Sí | 🔄 Redirige | 🔄 Redirige | 🔄 Redirige | Redirige al `/dashboard` si ya inició sesión |
| **Registro** | `/register` | `GET` | Guest | ✅ Sí | 🔄 Redirige | 🔄 Redirige | 🔄 Redirige | Redirige al `/dashboard` si ya inició sesión |
| **Dispatcher Dashboard** | `/dashboard` | `GET` | `auth` | ❌ Redirige | 🔄 `/cliente/dashboard` | 🔄 `/proveedor/dashboard` | 🔄 `/admin/dashboard` | Invitado enviado a `/login` |
| **Panel Admin** | `/admin/dashboard` | `GET` | `auth, role:admin` | ❌ Redirige | ⛔ 403 Forbidden | ⛔ 403 Forbidden | ✅ Sí | Aborta con código HTTP 403 |
| **Gestión Usuarios** | `/admin/usuarios` | `GET` | `auth, role:admin` | ❌ Redirige | ⛔ 403 Forbidden | ⛔ 403 Forbidden | ✅ Sí | Aborta con código HTTP 403 |
| **Formulario Usuario** | `/admin/usuarios/crear` | `GET` | `auth, role:admin` | ❌ Redirige | ⛔ 403 Forbidden | ⛔ 403 Forbidden | ✅ Sí | Aborta con código HTTP 403 |
| **Panel Proveedor** | `/proveedor/dashboard` | `GET` | `auth, role:proveedor` | ❌ Redirige | ⛔ 403 Forbidden | ✅ Sí | ⛔ 403 Forbidden | Aborta con código HTTP 403 |
| **Mis Espacios** | `/proveedor/espacios` | `GET` | `auth, role:proveedor` | ❌ Redirige | ⛔ 403 Forbidden | ✅ Sí | ⛔ 403 Forbidden | Aborta con código HTTP 403 |
| **Publicar Espacio** | `/proveedor/espacios/crear` | `GET` | `auth, role:proveedor` | ❌ Redirige | ⛔ 403 Forbidden | ✅ Sí | ⛔ 403 Forbidden | Aborta con código HTTP 403 |
| **Panel Cliente** | `/cliente/dashboard` | `GET` | `auth, role:cliente` | ❌ Redirige | ✅ Sí | ⛔ 403 Forbidden | ⛔ 403 Forbidden | Aborta con código HTTP 403 |
| **Catálogo de Espacios** | `/cliente/catalogo` | `GET` | `auth, role:cliente` | ❌ Redirige | ✅ Sí | ⛔ 403 Forbidden | ⛔ 403 Forbidden | Aborta con código HTTP 403 |
| **Mis Reservas** | `/cliente/reservas` | `GET` | `auth, role:cliente` | ❌ Redirige | ✅ Sí | ⛔ 403 Forbidden | ⛔ 403 Forbidden | Aborta con código HTTP 403 |
| **Solicitar Reserva** | `/cliente/reservas/solicitar`| `GET` | `auth, role:cliente` | ❌ Redirige | ✅ Sí | ⛔ 403 Forbidden | ⛔ 403 Forbidden | Aborta con código HTTP 403 |

---

## 2. Reglas de Protección Implementadas

1. **Protección de Sesión (`auth`):**
   Cualquier petición no autenticada hacia rutas privadas redirige de inmediato a la ruta de inicio de sesión (`/login`).
2. **Protección de Rol (`CheckRole` Middleware):**
   Escribir directamente la URL de otro rol (por ejemplo, un `cliente` intentando ingresar a `/admin/usuarios`) es interceptado por el middleware en el servidor, devolviendo una respuesta de error **HTTP 403 Forbidden** (*"No tienes permisos para acceder a esta sección."*), cumpliendo con el principio de que ocultar un enlace en la barra de navegación no sustituye la seguridad a nivel de ruta.
3. **Navegación Visual Adaptativa:**
   El componente de menú lateral (`sidebar.blade.php`) y superior (`header.blade.php`) detecta el rol del usuario conectado mediante los métodos del modelo `User` (`isAdmin()`, `isProveedor()`, `isCliente()`), mostrando exclusivamente las opciones correspondientes a su perfil.
