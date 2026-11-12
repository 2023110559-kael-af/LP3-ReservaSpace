# Anexo A. Tabla de Avance del Módulo Principal del Cliente - Hito 2

**Proyecto:** ReservaSpace - Plataforma de Alquiler y Reserva de Espacios  
**Docente:** Mg. Omar Sulca Correa  
**Estudiante:** Marco Antonio Acosta Falcón  
**Módulo:** Cliente (Usuario Final)  
**Fecha de Entrega:** 12 de noviembre de 2026 (Entrega Hito 2 - 100% Funcional)  

---

| Funcionalidad del Módulo | Estado | Commit o Pull Request | Observaciones |
| :--- | :---: | :---: | :--- |
| **Población de datos de prueba (Seeder & Migraciones)** | Completada | `feature/modulo-cliente` | Sedes, espacios y reservas de demostración con datos reales de Huánuco en SQLite/MySQL. |
| **Relaciones Eloquent y Modelos (`User`, `Espacio`, `Reserva`, `Sede`, `Proveedor`)** | Completada | `feature/modulo-cliente` | Configuración de relaciones `hasMany` / `belongsTo` y atributos protegidos en la capa de modelos (MVC). |
| **Solicitud y Registro Real de Reservas (End-to-End)** | Completada | `feature/modulo-cliente` | Formulario con validación en servidor, cálculo dinámico de costo total y persistencia en tabla `reservas`. |
| **Gestión y Consulta de "Mis Reservas" con Datos Reales** | Completada | `feature/modulo-cliente` | Listado dinámico del historial de reservas del cliente autenticado con estados en tiempo real (badges). |
| **Dashboard y Resumen de Métricas del Cliente** | Completada | `feature/modulo-cliente` | Tarjetas con métricas reales: reservas activas, completadas y sumatoria de horas consultadas con Eloquent. |
| **Catálogo Dinámico con Búsqueda y Filtros por Tipo** | Completada | `feature/modulo-cliente` | Consulta de espacios disponibles en BD filtrables por tipo (Deportivo, Empresarial, Eventos, Coworking) y buscador. |
| **Cancelación de Reservas Activas con Reversión de Estado** | Completada | `feature/modulo-cliente` | Botón de acción con confirmación para cancelar reservas activas cambiando su estado a "cancelada". |
| **Generación y Visualización de Comprobante / Ticket Digital** | Completada | `feature/modulo-cliente` | Vista de comprobante con código único (#RS-000X), desglose de tarifa, datos del cliente y hash de seguridad. |
| **Pruebas Automatizadas del Módulo (PHPUnit / Pest)** | Completada | `feature/modulo-cliente` | 12 pruebas unitarias y de integración pasando al 100% en `ClienteModuleTest.php`. |
