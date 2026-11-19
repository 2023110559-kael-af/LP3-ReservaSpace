# Catálogo de Evidencias y Capturas para el Informe - Hito 3 (70%)

**Proyecto:** ReservaSpace - Sistema de Gestión y Reserva de Espacios  
**Docente:** Mg. Omar Sulca Correa (`omar.sulca@udh.edu.pe`)  
**Estudiante:** Marco Antonio Acosta Falcón (Código: 2023110559)  
**Curso:** Lenguaje de Programación III (LP3)  
**Fecha de Consolidación:** 19 de noviembre de 2026  

Este catálogo describe cada una de las capturas que deben anexarse en el informe académico (documento Word/PDF) para sustentar el avance del 75.0% alcanzado en el Hito 3.

---

## 1. Capturas Iniciales Registradas (Martes 17/11)

| N.º | Archivo de Captura | Módulo / Rol | URL / Ruta | Qué Demuestra |
| :---: | :--- | :--- | :--- | :--- |
| **01** | `01-proveedor-dashboard.png` | Proveedor | `http://127.0.0.1:8000/proveedor/dashboard` | Dashboard del proveedor con métricas reales consultadas con Eloquent: conteo de sedes, espacios activos, reservas del mes e ingresos acumulados en Soles (`S/`). |
| **02** | `02-proveedor-nuevo-espacio.png` | Proveedor | `http://127.0.0.1:8000/proveedor/espacios/crear` | Formulario de registro de nuevo espacio comercial vinculado a las sedes del proveedor con validación en servidor. |
| **03** | `03-proveedor-espacio-guardado.png` | Proveedor | `http://127.0.0.1:8000/proveedor/espacios` | Tabla de "Mis Espacios" mostrando el nuevo espacio registrado en la base de datos con tarifa por hora y badge de estado "Disponible". |
| **04** | `04-admin-dashboard.png` | Administrador | `http://127.0.0.1:8000/admin/dashboard` | Panel de control global con conteo real de las 4 entidades: Total Usuarios, Espacios Publicados, Sedes y Reservas Globales. |
| **05** | `05-admin-usuarios.png` | Administrador | `http://127.0.0.1:8000/admin/usuarios` | Tabla completa de usuarios del sistema con ID, nombre, correo, badge de rol (`Admin`, `Proveedor`, `Cliente`) y estado de cuenta. |
| **06** | `06-pruebas-automatizadas.png` | Técnico / Backend | Terminal VS Code (`php artisan test`) | Ejecución de la suite inicial de pruebas automatizadas pasando al 100% en verde. |
| **07** | `07-tabla-avance-75.png` | Gestión de Proyecto | Documento [avance.md](file:///c:/laragon/www/LP3-ReservaSpace/docs/hito3/avance.md) | Captura de la tabla de ponderación que justifica matemáticamente el 75.0% de funcionalidad operativa superando el 70% requerido. |

---

## 2. Capturas Complementarias para el Informe (Miércoles 18/11 y Jueves 19/11)

Estas son las capturas que debes tomar hoy para completar el informe con las funcionalidades añadidas:

| N.º | Archivo Sugerido | Módulo / Rol | URL / Ruta | Qué Tomar y Qué Demuestra |
| :---: | :--- | :--- | :--- | :--- |
| **08** | `08-proveedor-sedes.png` | Proveedor | `http://127.0.0.1:8000/proveedor/sedes` | **Nueva vista de sedes:** Formulario de registro de sede comercial y tabla de sedes en Huánuco con cantidad de espacios vinculados. |
| **09** | `09-proveedor-toggle-estado.png` | Proveedor | `http://127.0.0.1:8000/proveedor/espacios` | **Conmutación de disponibilidad:** Espacio con badge rojo "Mantenimiento" tras pulsar el botón "Poner Mantenimiento", y botón conmutado a "Habilitar". |
| **10** | `10-admin-filtros-roles.png` | Administrador | `http://127.0.0.1:8000/admin/usuarios?role=proveedor` | **Filtros por rol y búsqueda:** Selector de rol en "Proveedor" mostrando únicamente usuarios con rol proveedor, o búsqueda por texto. |
| **11** | `11-admin-suspender-usuario.png` | Administrador | `http://127.0.0.1:8000/admin/usuarios` | **Suspensión de cuenta:** Usuario con badge rojo "Suspendido" y botón "Reactivar". Muestra también que la cuenta del administrador no permite auto-suspensión. |
| **12** | `12-cliente-comprobante-ticket.png` | Cliente | `http://127.0.0.1:8000/cliente/reservas/{id}/ticket` | **Ticket / Comprobante digital:** Vista del comprobante con código único `#RS-00XX`, datos de la reserva, fecha, monto en soles y hash de validación. |
| **13** | `13-pruebas-finales-64.png` | Técnico / Backend | Terminal VS Code (`php artisan test`) | **Suite final de pruebas:** Terminal mostrando los **64 tests pasando en verde** con 165 aserciones sin fallos. |

---

## 3. Estructura Sugerida para el Informe Escrito (Word / PDF)

1. **Carátula:** Universidad de Huánuco, Facultad de Ingeniería, Escuela de Sistemas, LP3, Mg. Omar Sulca Correa, Estudiante Marco Antonio Acosta Falcón (2023110559).
2. **Introducción y Objetivos del Hito 3:** Alcance de integración con base de datos relacional mediante migraciones, seeders y factories de Laravel 13.
3. **Anexo A. Tabla de Avance Ponderado (75.0%):** Insertar la captura `07-tabla-avance-75.png` y el desglose de los 7 módulos.
4. **Anexo B. Casos de Prueba:** Copiar los 12 casos aprobados de `docs/hito3/pruebas.md`.
5. **Anexo C. Registro de Errores y Soluciones:** Resumen de bugs resueltos de `docs/hito3/errores.md`.
6. **Anexo D. Plan de Trabajo para el 30% Restante:** Actividades planificadas para el Hito 4 de `docs/hito3/plan.md`.
7. **Anexo E. Evidencias Gráficas:** Colocar en orden las 13 capturas con breve pie de imagen explicativo.
8. **Anexo F. Enlace al Repositorio y Video:**
   - Repositorio GitHub: `https://github.com/2023110559-kael-af/LP3-ReservaSpace`
   - Enlace al video de sustentación (YouTube / Google Drive / Loom).
