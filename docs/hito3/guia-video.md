# Guía y Guion de Grabación del Video de Demostración - Hito 3 (70%)

**Curso:** Lenguaje de Programación 3 (LP3)  
**Docente:** Mg. Omar Sulca Correa (`omar.sulca@udh.edu.pe`)  
**Proyecto:** ReservaSpace - Sistema Web de Reserva de Espacios  
**Alumno:** Kael Alexander Fabian Isidro (Código: 2023110559)  
**Duración recomendada:** 3:30 a 4:30 minutos  
**Resolución recomendada:** 1080p pantalla completa  

---

## 1. Cuentas de Prueba Preconfiguradas en Base de Datos

| Rol | Correo Electrónico | Contraseña | Finalidad en el Video |
| :--- | :--- | :--- | :--- |
| **Cliente** | `cliente@reservaspace.com` | `password` | Catálogo de canchas/salas, solicitud de reserva real, comprobante y cancelación. |
| **Proveedor** | `proveedor@reservaspace.com` | `password` | Métricas de ingresos, creación de sede comercial, publicación de espacio y conmutación de estado. |
| **Administrador** | `admin@reservaspace.com` | `password` | Métricas globales de la plataforma, filtrado de usuarios por rol, creación y suspensión de cuentas. |

---

## 2. Estructura Cronometrada del Video

```
[00:00 - 00:30]  1. Introducción y Arquitectura General
[00:30 - 01:45]  2. Flujo Completo del Rol Cliente
[01:45 - 03:00]  3. Flujo Completo del Rol Proveedor
[03:00 - 04:00]  4. Flujo Completo del Rol Administrador
[04:00 - 04:30]  5. Evidencia Técnica en Código y Pruebas Automatizadas
```

---

## 3. Guion Detallado Paso a Paso

### Minuto 0:00 – 0:30 | Introducción del Alumno y Proyecto
- **Qué mostrar en pantalla:** Portada del sistema en `http://127.0.0.1:8000`.
- **Qué decir (Locución sugerida):**
  > *"Buenas tardes Mg. Omar Sulca. Mi nombre es Kael Fabian con código 2023110559. En esta oportunidad presento la sustentación práctica del Hito 3 de ReservaSpace con más del 70% de funcionalidad operativa e integración completa con la base de datos relacional mediante migraciones, seeders y factories de Laravel 13."*

---

### Minuto 0:30 – 01:45 | Demostración del Módulo Cliente
- **Paso 1:** Iniciar sesión con `cliente@reservaspace.com` y clave `password`.
- **Paso 2 (Dashboard):** Mostrar las tarjetas resumen: reservas activas, horas acumuladas e historial.
- **Paso 3 (Catálogo):**
  - Ir a **Catálogo**.
  - Filtrar por categoría (ej. "Deportivo" o "Coworking") y realizar una búsqueda por texto ("Cancha").
  - Explicar que los datos provienen de la tabla `espacios` relacionados con la tabla `sedes`.
- **Paso 4 (Solicitar Reserva):**
  - Hacer clic en "Reservar".
  - Seleccionar fecha, hora de inicio, cantidad de horas (ej. 2 horas a S/ 50/h = S/ 100.00) y método de pago (Yape).
  - Presionar **"Confirmar y Registrar Reserva"**.
- **Paso 5 (Mis Reservas y Comprobante):**
  - Mostrar la alerta verde de éxito con el ID generado en BD.
  - Hacer clic en **"Comprobante"** para mostrar el ticket digital con código `#RS-00XX` y hash de verificación.
  - Volver a la lista y probar el botón **"Cancelar"** en una reserva activa, demostrando el cambio de badge a "Cancelada".
- **Qué decir:**
  > *"Aquí podemos observar el módulo del cliente completamente conectado a la base de datos. El cliente filtra espacios por categoría, genera una reserva real que calcula el importe total en servidor, visualiza su ticket digital imprimible y tiene la capacidad de cancelar reservas activas."*

---

### Minuto 01:45 – 03:00 | Demostración del Módulo Proveedor
- **Paso 1:** Cerrar sesión de cliente e ingresar con `proveedor@reservaspace.com` y clave `password`.
- **Paso 2 (Dashboard Proveedor):**
  - Mostrar las 4 tarjetas con métricas reales: Sedes registradas, Espacios totales, Reservas del mes e Ingresos acumulados en soles (`S/ XXX.XX`).
- **Paso 3 (Mis Sedes):**
  - Ir a **"Mis Sedes"** en la barra lateral.
  - Mostrar las sedes comerciales en Huánuco y registrar una nueva sede rápida (ej. "Sede Amarilis Club", Dirección "Av. Los Laureles 320").
  - Confirmar que se lista de inmediato en la tabla con 0 espacios asignados.
- **Paso 4 (Mis Espacios y Cambio de Estado):**
  - Ir a **"Mis Espacios"**.
  - Mostrar el botón de conmutación: hacer clic en **"Poner Mantenimiento"** en un espacio disponible. El badge cambia en vivo a rojo y el botón a "Habilitar".
- **Paso 5 (Publicar Espacio):**
  - Ir a **"Publicar Espacio"**.
  - Asignar a la sede creada, colocar nombre, tipo, aforo y tarifa por hora. Guardar y verificar que aparece listado.
- **Qué decir:**
  > *"En el módulo del proveedor, las métricas financieras y de reservas se calculan dinámicamente mediante relaciones Eloquent con sus sedes. El proveedor puede gestionar sus sedes comerciales, publicar nuevos recintos y controlar la disponibilidad de sus espacios alternando entre disponible y mantenimiento con un solo clic."*

---

### Minuto 03:00 – 04:00 | Demostración del Módulo Administrador
- **Paso 1:** Ingresar con `admin@reservaspace.com` y clave `password`.
- **Paso 2 (Dashboard Administrador):**
  - Resaltar los contadores globales: Total de Usuarios, Espacios Publicados, Sedes y Reservas Globales en todo el sistema.
- **Paso 3 (Gestión de Usuarios):**
  - Ir a **"Gestión de Usuarios"**.
  - Filtrar por el rol **"Proveedor"** o **"Cliente"** mediante el selector superior.
  - Usar la barra de búsqueda para ubicar a un usuario por nombre o correo.
- **Paso 4 (Suspensión / Reactivación de Cuentas):**
  - Localizar un usuario de prueba (ej. `roberto@gmail.com`) y hacer clic en **"Suspender"**.
  - El badge cambia inmediatamente a **"Suspendido"** en rojo.
  - Hacer clic en **"Reactivar"** y comprobar que vuelve a **"Activo"** en verde.
  - Destacar que la fila del administrador no tiene botón de suspensión por regla de seguridad del sistema.
- **Paso 5 (Crear Usuario desde Admin):**
  - Abrir **"Nuevo Usuario"** y mostrar la creación de una cuenta con rol específico y clave cifrada.
- **Qué decir:**
  > *"El administrador cuenta con el control central de la plataforma: métricas consolidadas de todas las tablas, auditoría y filtrado de usuarios por rol, y la facultad de suspender o reactivar cuentas protegiendo siempre la cuenta del administrador para evitar bloqueos accidentales."*

---

### Minuto 04:00 – 04:30 | Evidencia Técnica en VS Code y Pruebas
- **Paso 1:** Abrir el editor VS Code / Antigravity IDE.
- **Paso 2 (Estructura de Migraciones y Factories):**
  - Mostrar brevemente la carpeta `database/migrations` (tablas `users`, `proveedores`, `sedes`, `espacios`, `reservas`).
  - Mostrar la carpeta `database/factories` con `EspacioFactory`, `ReservaFactory`, `SedeFactory`, `ProveedorFactory`.
  - Explicar: *"Siguiendo las pautas de las diapositivas de clase del docente Mg. Omar Sulca, no usamos scripts SQL manuales, sino migraciones estructuradas con llaves foráneas y factories con Faker para poblar la base de datos."*
- **Paso 3 (Ejecución de Pruebas Automatizadas):**
  - Abrir la terminal integrada y ejecutar:
    ```bash
    php artisan test
    ```
  - Mostrar en pantalla los **64 tests pasando en verde con 0 errores y 165 aserciones**, demostrando la robustez del código.
- **Qué decir:**
  > *"Para respaldar el cumplimiento del Hito 3 al 70%, contamos con una suite de 64 pruebas unitarias y de integración pasando al 100%, cubriendo autenticación, catálogo, reservas, paneles de proveedor y administrador. Con esto queda sustentado el avance solicitado."*

---

## 4. Checklist Rápido Antes de Iniciar la Grabación
- [ ] Base de datos migrada y sembrada (`php artisan migrate:fresh --seed`).
- [ ] Servidor de desarrollo encendido (`php artisan serve`).
- [ ] Activos Vite compilados (`npm run build`).
- [ ] Navegador limpio con pantalla maximizada en `http://127.0.0.1:8000`.
- [ ] Terminal de VS Code lista con el comando `php artisan test` para ejecutarlo al final.
