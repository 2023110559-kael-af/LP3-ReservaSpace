# ReservaSpace - Sistema de Reserva de Espacios

Proyecto desarrollado para la asignatura de **Lenguaje de Programación III**  
**Docente:** Mg. Omar Sulca Correa (`omar.sulca@udh.edu.pe`)  
**Universidad:** Universidad de Huánuco (UDH)  
**Estudiante:** Marco Antonio Acosta Falcón (`2023110559@udh.edu.pe`)  
**Repositorio Privado:** [https://github.com/2023110559-kael-af/LP3-ReservaSpace](https://github.com/2023110559-kael-af/LP3-ReservaSpace)  

---

## 1. Descripción del Proyecto

**ReservaSpace** es una plataforma web para la reserva, gestión y alquiler de espacios en la ciudad de Huánuco (canchas deportivas de césped sintético, salas de conferencias ejecutivas, auditorios y zonas de coworking). Permite conectar a proveedores de espacios con clientes locales, simplificando la disponibilidad de horarios y cotizaciones.

---

## 2. Alcance Implementado - Hito 1

El presente repositorio contiene la entrega completa correspondiente al **Hito 1**:

- **Sistema de Autenticación Incorporado:** Implementado mediante el *Laravel Livewire Starter Kit* con soporte para Fortify, login, registro, recordatorio y verificación.
- **Vistas Sin Consultas a Base de Datos (Rúbrica 3.2):** Todas las tablas y formularios de cada rol operan exclusivamente con arreglos estáticos de datos de ejemplo definidos en sus respectivos controladores en memoria (`AdminController`, `ProveedorController`, `ClienteController`), sin realizar consultas `DB::` ni `Eloquent`.
- **Navegación Diferenciada y Rutas Protegidas:**
  - Tres roles diferenciados: **Administrador**, **Proveedor** y **Cliente**, además de la vista de invitado.
  - Menús adaptativos en barra lateral (`sidebar.blade.php`) y barra superior (`header.blade.php`) según la sesión activa.
  - Middleware de control de acceso `CheckRole` (`role:admin`, `role:proveedor`, `role:cliente`). Cualquier intento de acceso directo por URL a un módulo ajeno devuelve un error **HTTP 403 Forbidden**.
- **Propuesta de Branding (Solo Colores):** Paleta de colores primario (`#4F46E5`), primario hover (`#4338CA`), secundario (`#0F172A`), acento (`#06B6D4`), fondo (`#F8FAFC`) y texto (`#1E293B`) aplicada sobre la interfaz y documentada en `docs/branding.md`.
- **Trabajo con Ramas e Historial Git:** Más de 10 commits con mensajes descriptivos espaciados en el tiempo, rama de trabajo `feature/vistas-roles` integrada a `main` mediante Pull Request (#1).

---

## 3. Credenciales de Prueba (Seeder)

El sistema cuenta con un seeder configurado con un usuario de prueba para cada tipo de rol:

| Rol | Correo Electrónico | Contraseña | Acceso Inicial |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@reservaspace.com` | `password123` | `/admin/dashboard` |
| **Proveedor** | `proveedor@reservaspace.com` | `password123` | `/proveedor/dashboard` |
| **Cliente** | `cliente@reservaspace.com` | `password123` | `/cliente/dashboard` |

> *Nota: Al iniciar sesión por `/login`, el sistema redirige automáticamente al usuario a su panel correspondiente según su rol.*

---

## 4. Estructura de Documentación y Evidencias

- 🎨 **Paleta de Branding:** [`docs/branding.md`](docs/branding.md) (Anexo B)
- 🗺️ **Matriz de Navegación:** [`docs/matriz-navegacion.md`](docs/matriz-navegacion.md) (Anexo A)
- 📝 **Bitácora de Desarrollo:** [`docs/bitacora.md`](docs/bitacora.md) y [`docs/bitacora.docx`](docs/bitacora.docx) (Anexo C)
- 📸 **Capturas de Pantalla:** [`docs/evidencias/`](docs/evidencias/)

---

## 5. Instrucciones de Ejecución Local

Para ejecutar el proyecto localmente en Laragon / Windows:

1. Clonar el repositorio privado:
   ```bash
   git clone https://github.com/2023110559-kael-af/LP3-ReservaSpace.git
   cd LP3-ReservaSpace
   ```

2. Instalar dependencias de backend:
   ```bash
   composer install
   ```

3. Configurar el archivo de entorno `.env`:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. Ejecutar las migraciones y poblar los usuarios de prueba:
   ```bash
   php artisan migrate --seed
   ```

5. Compilar los assets de frontend:
   ```bash
   npm install
   npm run build
   ```

6. Iniciar el servidor local:
   ```bash
   php artisan serve
   ```
   Abrir en el navegador: `http://127.0.0.1:8000`
