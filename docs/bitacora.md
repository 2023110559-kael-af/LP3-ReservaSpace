# Bitácora de Desarrollo - ReservaSpace

Registro de sesiones, actividades, responsabilidades y soluciones aplicadas durante la construcción del proyecto para el **Hito 1** (Lenguaje de Programación III · Mg. Omar Sulca Correa · UDH).

---

## Registro de Sesiones de Trabajo

| Fecha | Actividad Realizada | Responsable | Dificultades y Solución |
| :---: | :--- | :--- | :--- |
| **05/11/2026** | Instalación del proyecto Laravel con el Starter Kit de Livewire y configuración inicial de base de datos MySQL. | Marco Antonio Acosta Falcón | **Dificultad:** Ajuste de extensiones de PHP en Laragon para Livewire.<br>**Solución:** Se habilitaron las extensiones necesarias en php.ini y se generó el app key. |
| **05/11/2026** | Creación de modelos (`Proveedor`, `Sede`, `Espacio`, `Reserva`, `User`) y definición de métodos de verificación de roles. | Marco Antonio Acosta Falcón | **Dificultad:** Desactivación de timestamps automáticos según requerimiento.<br>**Solución:** Se declaró `public $timestamps = false;` en cada modelo y se eliminó `$table->timestamps();` de las migraciones. |
| **05/11/2026** | Definición inicial de propuesta de colores y branding en `docs/branding.md`. | Marco Antonio Acosta Falcón | **Dificultad:** Selección de contrastes adecuados.<br>**Solución:** Se adoptó paleta basada en tonos Indigo y Slate con contraste validado. |
| **06/11/2026** | Corrección de migraciones sin timestamps y creación de `DatabaseSeeder` con los 3 usuarios de prueba. | Marco Antonio Acosta Falcón | **Dificultad:** Error tipográfico previo en llamada a Hash.<br>**Solución:** Se importó `Illuminate\Support\Facades\Hash` y se configuraron contraseñas homogéneas para pruebas. |
| **06/11/2026** | Implementación del middleware `CheckRole` y configuración de grupos de rutas protegidas con respuestas 403. | Marco Antonio Acosta Falcón | **Dificultad:** Proteger rutas de acceso directo por URL sin depender de ocultar enlaces visuales.<br>**Solución:** Se registró alias `'role'` en `bootstrap/app.php` y se usó `abort(403)`. |
| **06/11/2026** | Creación de rama de trabajo `feature/vistas-roles` y desarrollo del módulo de Administrador con tablas y formularios en memoria. | Marco Antonio Acosta Falcón | **Dificultad:** Restricción estricta de no consultar BD en vistas.<br>**Solución:** Se estructuraron arreglos asociativos en el controlador retornados directamente a Blade. |
| **06/11/2026** | Integración de la rama `feature/vistas-roles` a `main` mediante Pull Request en GitHub. | Marco Antonio Acosta Falcón | **Dificultad:** Gestión de ramas remotas.<br>**Solución:** Se creó y fusionó el PR #1 en GitHub satisfaciendo el criterio de ramas. |
| **06/11/2026** | Desarrollo del módulo de Proveedor (métricas de sedes, tabla de espacios propios y formulario para publicar). | Marco Antonio Acosta Falcón | **Dificultad:** Mantener consistencia visual con Flux UI.<br>**Solución:** Se reutilizó el layout base `<x-layouts::app>` con variables de Tailwind. |
| **06/11/2026** | Desarrollo del módulo de Cliente (catálogo de espacios, formulario de solicitud y tabla de historial de reservas). | Marco Antonio Acosta Falcón | **Dificultad:** Simulación de preselección de espacio desde catálogo.<br>**Solución:** Se envió parámetro por URL (`espacio_id`) para seleccionarlo en el formulario. |
| **06/11/2026** | Actualización de menú lateral y navbar para navegación diferenciada por tipo de usuario autenticado. | Marco Antonio Acosta Falcón | **Dificultad:** Sincronizar navegación móvil y de escritorio.<br>**Solución:** Se aplicaron directivas `@if(auth()->user()->isAdmin())` en ambos componentes. |
| **06/11/2026** | Cierre de documentación: paleta de colores final, matriz de navegación y credenciales de prueba en `README.md`. | Marco Antonio Acosta Falcón | **Dificultad:** Cumplimiento integral de todos los anexos del hito.<br>**Solución:** Se consolidaron `docs/branding.md`, `docs/matriz-navegacion.md` y `docs/bitacora.md`. |
| **06/11/2026** | Corrección del pipeline de GitHub Actions (`tests.yml`) y compatibilidad de PHP 8.4. | Marco Antonio Acosta Falcón | **Dificultad:** El runner de GitHub Actions ejecutaba PHP 8.3 por defecto, pero `composer.lock` requería paquetes de Symfony 8.1 compatibles con PHP 8.4+, generando fallo en los checks de CI (cruz roja).<br>**Solución:** Se actualizó `php-version: '8.4'` en el workflow de GitHub Actions, se sincronizó el test de redirección del dashboard según roles y se validó la ejecución limpia de las pruebas. |

