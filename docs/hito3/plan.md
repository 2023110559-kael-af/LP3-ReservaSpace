# Anexo D. Plan de Trabajo para el 30% Restante - Hito 3

**Proyecto:** ReservaSpace - Plataforma de Alquiler y Reserva de Espacios  
**Docente:** Mg. Omar Sulca Correa  
**Estudiante:** Marco Antonio Acosta Falcón  

---

### Funcionalidades Pendientes para la Entrega Final (Hito 4)

El 30% restante del proyecto abarcará las características complementarias y de cierre para la entrega final del sistema:

| N.º | Funcionalidad Pendiente | Peso Relativo (%) | Prioridad | Semana Estimada de Entrega |
| :---: | :--- | :---: | :---: | :---: |
| **1** | **Módulo de Calificaciones y Reseñas de Espacios:** Permitir que los clientes que hayan completado una reserva califiquen con estrellas (1 a 5) y dejen comentarios sobre el estado del espacio y la atención en la sede. | 10% | Alta | Semana 15 (24/11/2026) |
| **2** | **Simulador de Pagos y Comprobante PDF Descargable:** Generación de recibo oficial en formato PDF descargable mediante librería (`dompdf` o similar) con código QR verificable y simulación de pasarela de pago bancaria. | 10% | Alta | Semana 15 (26/11/2026) |
| **3** | **Panel de Analíticas y Reportes de Ocupación para Proveedores:** Gráficos estadísticos con Chart.js o librerías de Blade para visualizar horarios con mayor demanda, ingresos mensuales por sede y tasa de ocupación. | 5% | Media | Semana 16 (01/12/2026) |
| **4** | **Gestión Avanzada de Estados y Mantenimiento de Espacios:** Permitir al proveedor poner en mantenimiento un espacio por fechas determinadas para bloquear automáticamente la reserva en dicho rango. | 5% | Media | Semana 16 (03/12/2026) |
| **TOTAL** | **Consolidado del 30% Restante** | **30%** | - | **Cierre del Ciclo Académico** |

---

### Estrategia de Implementación
1. **Modelado y Migraciones:** Creación de las tablas `resenas` y `bloqueos_mantenimiento` respetando las convenciones de Laravel.
2. **Controladores y Vistas:** Integración en el panel del cliente y proveedor mediante componentes Blade y Flux UI.
3. **Pruebas Automatizadas:** Creación de suites de pruebas específicas para el cálculo de promedios de calificación y generación de comprobantes PDF.
