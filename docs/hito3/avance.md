# Anexo A. Tabla de Avance del Proyecto (70%) - Hito 3

**Proyecto:** ReservaSpace - Plataforma de Alquiler y Reserva de Espacios  
**Docente:** Mg. Omar Sulca Correa  
**Estudiante:** Marco Antonio Acosta Falcón  
**Fecha de Avance:** 17 de noviembre de 2026  
**Avance Total Calculado:** **75.0%** (Supera el mínimo del 70% requerido)

---

### Cálculo de Porcentaje de Avance

$$\text{Avance Total} = \sum (\text{Peso} \times \text{Cumplimiento}) = 75.0\%$$

| N.º | Funcionalidad del Módulo | Peso (%) | Cumplimiento (%) | Aporte Ponderado (%) | Commit o PR | Observaciones y Justificación |
| :---: | :--- | :---: | :---: | :---: | :---: | :--- |
| **1** | **Autenticación, Seguridad y Roles (Fortify & Middleware)** | 15% | 100% | **15.0%** | `1376123` / `c93681a` | Funciona de extremo a extremo: registro, inicio de sesión, roles (Admin, Proveedor, Cliente) y protección de rutas con error 403. |
| **2** | **Catálogo de Espacios con Filtros y Búsqueda en Tiempo Real** | 15% | 100% | **15.0%** | `278fe7d` / `0556b92` | Búsqueda por texto y filtros por tipo (Deportivo, Empresarial, Eventos, Coworking) y sedes consultados dinámicamente desde la BD. |
| **3** | **Solicitud, Validación y Registro Persistente de Reservas** | 15% | 100% | **15.0%** | `a8b23c1` / `037b1e4` | Formulario con validación en servidor (`after_or_equal:today`, horas), cálculo de importe total y almacenamiento en la tabla `reservas`. |
| **4** | **Gestión de Mis Reservas, Cancelación y Comprobante Digital** | 15% | 100% | **15.0%** | `037b1e4` / `81b2c3e` | Historial con badges de estado, acción de cancelación de reservas activas y vista de comprobante/ticket con código único y hash seguro. |
| **5** | **Módulo Proveedor: Métricas, Espacios Propios y Publicación en BD** | 20% | 75% | **15.0%** | `cddb592` | Dashboard con métricas de sedes, espacios e ingresos reales. Listado y publicación de nuevos espacios con persistencia en `espacios`. Queda pendiente edición de espacios. |
| **6** | **Módulo Administrador: Métricas Globales y Gestión de Usuarios** | 10% | 50% | **5.0%** | `cb94c9a` | Dashboard con conteo total de entidades de la BD, listado de usuarios y registro de nuevas cuentas con hash seguro. Pendiente edición de roles. |
| **7** | **Módulo de Calificaciones, Reseñas y Reportes PDF** | 10% | 0% | **0.0%** | Pendiente | Programado para el 30% restante (Hito 4 / Final): reseñas de clientes, calificación de sedes y exportación de reportes PDF. |
| **TOTAL** | **Consolidado General del Sistema** | **100%** | - | **75.0%** | - | **Avance real, verificable y comprobable en el repositorio.** |
