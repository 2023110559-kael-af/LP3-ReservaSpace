# Anexo A. Tabla de Avance del Módulo Principal del Cliente - Hito 2

**Proyecto:** ReservaSpace - Plataforma de Alquiler y Reserva de Espacios  
**Docente:** Mg. Omar Sulca Correa  
**Estudiante:** Marco Antonio Acosta Falcón  
**Módulo:** Cliente (Usuario Final)  
**Fecha de Avance:** 10 de noviembre de 2026 (Avance ~50%)  

---

| Funcionalidad del Módulo | Estado | Commit o Pull Request | Observaciones |
| :--- | :---: | :---: | :--- |
| **Población de datos de prueba (Seeder & Migraciones)** | Completada | `feature/modulo-cliente` | Se crearon las sedes, espacios y reservas de demostración con datos reales de Huánuco en SQLite/MySQL. |
| **Relaciones Eloquent y Modelos (`User`, `Espacio`, `Reserva`, `Sede`)** | Completada | `feature/modulo-cliente` | Configuración de `$fillable` y relaciones `hasMany` / `belongsTo` respetando la arquitectura MVC. |
| **Solicitud y Registro Real de Reservas (End-to-End)** | Completada | `feature/modulo-cliente` | Formulario con validación en servidor, cálculo automático de importe total y persistencia en la tabla `reservas`. |
| **Gestión y Consulta de "Mis Reservas" con Datos Reales** | Completada | `feature/modulo-cliente` | Tabla dinámica que lista el historial y próximas reservas del cliente autenticado desde la BD con badges de estado. |
| **Dashboard y Resumen de Métricas del Cliente** | Completada | `feature/modulo-cliente` | Tarjetas con conteo real de reservas activas, completadas y sumatoria de horas reservadas calculadas desde el modelo. |
| **Conexión de Base de Datos y Filtros en `ClienteController::catalogo`** | Pendiente | Por realizar en la U | Tarea para desarrollar en la universidad: consultar espacios activos desde la BD con filtro por tipo. |
| **Cancelación de Reservas y Vista de Ticket Detallado** | Pendiente | Por realizar en la U | Tarea para desarrollar en la universidad: endpoint para cancelar reservas y visualización de ticket. |
| **Generación de Evidencias Visuales (Capturas y Video)** | Pendiente | Por realizar | Capturas de pantallas y grabación del flujo demostrativo del módulo en ejecución. |
