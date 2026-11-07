# Paleta de Colores y Branding - ReservaSpace

Documentación de la propuesta visual y paleta de colores para el sistema ReservaSpace, desarrollada para el **Hito 1** de Lenguaje de Programación III (Mg. Omar Sulca Correa - UDH).

---

## 1. Paleta de Colores Oficial

| Función | Nombre | Código HEX | Tailwind Class | Uso en la Interfaz |
| :--- | :--- | :--- | :--- | :--- |
| **Primario** | Indigo 600 | `#4F46E5` | `bg-indigo-600`, `text-indigo-600` | Botones principales, enlaces activos, totales monetarios y elementos de llamada a la acción (CTA). |
| **Primario Hover** | Indigo 700 | `#4338CA` | `hover:bg-indigo-500` / `hover:bg-indigo-700` | Interacciones hover en botones primarios y tabs seleccionados. |
| **Secundario** | Slate 900 | `#0F172A` | `bg-slate-900`, `text-slate-900` | Encabezados principales, barra de navegación y títulos de sección. |
| **Acento** | Cyan 500 | `#06B6D4` | `text-cyan-500`, `border-cyan-500` | Badges de estados, etiquetas de tipo de espacio y detalles destacados. |
| **Fondo Base** | Slate 50 / Zinc 900 | `#F8FAFC` / `#18181B` | `bg-white dark:bg-zinc-900` | Fondo general de tarjetas, contenedores y páginas del dashboard. |
| **Texto Principal** | Slate 800 / Zinc 100 | `#1E293B` / `#F4F4F5` | `text-slate-800 dark:text-slate-100` | Textos de contenido, datos de tablas y etiquetas de formularios. |

---

## 2. Colores Semánticos de Estado

| Estado | Código HEX | Tailwind Class | Aplicación |
| :--- | :--- | :--- | :--- |
| **Éxito / Disponible / Activo** | `#10B981` | `text-emerald-600 bg-emerald-100` | Espacios disponibles, usuarios activos y reservas confirmadas. |
| **Advertencia / Pendiente** | `#F59E0B` | `text-amber-600 bg-amber-100` | Reservas pendientes de pago y mantenimiento de sedes. |
| **Error / Peligro / Suspendido** | `#EF4444` | `text-rose-600 bg-rose-100` | Mensajes de error de validación y usuarios suspendidos. |

---

## 3. Criterio de Accesibilidad y Contraste (WCAG 2.1 AA)

- Sobre fondo claro (`#F8FAFC`), los textos primarios (`#0F172A`) y botones primarios (`#4F46E5` con texto `#FFFFFF`) superan una relación de contraste mínima de **4.5:1**, garantizando legibilidad en aulas y dispositivos móviles.
- En modo oscuro (`#18181B`), los textos usan tonos de alto contraste (`#F4F4F5` y `#94A3B8`) para prevenir fatiga visual.
