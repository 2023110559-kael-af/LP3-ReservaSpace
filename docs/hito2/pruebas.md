# Anexo B. Casos de Prueba Manuales - Módulo del Cliente (Hito 2)

**Proyecto:** ReservaSpace  
**Docente:** Mg. Omar Sulca Correa  
**Fecha de Ejecución:** 10/11/2026  

---

| N.º | Caso de Prueba | Pasos | Resultado Esperado | Resultado Obtenido | Estado |
| :---: | :--- | :--- | :--- | :--- | :---: |
| **1** | Registrar reserva con campos vacíos | 1. Iniciar sesión como `cliente@reservaspace.com`.<br>2. Ir a *Nueva Reserva* (`/cliente/reservas/solicitar`).<br>3. Dejar vacíos los campos obligatorios y presionar "Confirmar y Solicitar Reserva". | El sistema detiene el envío, muestra la alerta roja con los mensajes de error por cada campo requerido y resalta los inputs. | Se visualizó el mensaje de error de validación en rojo indicando los campos faltantes sin guardar registros en la BD. | **Aprobado** |
| **2** | Carga de espacios activos en el Formulario de Solicitud | 1. Iniciar sesión como `cliente@reservaspace.com`.<br>2. Navegar a `/cliente/reservas/solicitar`.<br>3. Desplegar el campo "Espacio deseado". | El desplegable debe consultar y mostrar los espacios registrados en la base de datos con sus tarifas por hora y sede correspondiente. | Se listaron correctamente las opciones de espacios reales extraídas mediante el modelo `Espacio` desde la base de datos. | **Aprobado** |
| **3** | Preselección de espacio desde el Catálogo hacia el Formulario | 1. En el catálogo, hacer clic en "Reservar Ahora" en el espacio "Auditorio Los Incas".<br>2. Observar la pantalla del formulario de solicitud. | El formulario debe abrirse con el espacio "Auditorio Los Incas" preseleccionado en el desplegable (`espacio_id=3`). | El dropdown de selección cargó con el valor seleccionado correspondiente al parámetro URL. | **Aprobado** |
| **4** | Registro exitoso de reserva y cálculo de importe total | 1. Seleccionar "Cancha Sintética El Gol" (S/ 50.00/h).<br>2. Elegir fecha de mañana, 18:00 hrs y duración de 2 horas.<br>3. Seleccionar método de pago "Yape / Plin" y enviar el formulario. | El sistema debe calcular el total (2 * 50 = S/ 100.00), insertar el registro en la tabla `reservas` y redirigir a `/cliente/reservas` con mensaje verde de éxito. | Se guardó el registro en la base de datos con total S/ 100.00 y se mostró el mensaje flash verde con el código generado. | **Aprobado** |
| **5** | Consulta y actualización de "Mis Reservas" y Dashboard | 1. Acceder a `/cliente/reservas` tras registrar una nueva reserva.<br>2. Luego ingresar al panel principal `/cliente/dashboard`. | La tabla de Mis Reservas debe reflejar la nueva reserva con su código, estado "Confirmada", fecha y monto. El Dashboard debe sumar las reservas activas y horas acumuladas. | La nueva reserva aparece inmediatamente en la primera fila de la tabla y las tarjetas métricas del Dashboard se actualizaron con el conteo real. | **Aprobado** |
| **6** | Restricción de acceso para usuarios con rol Proveedor o Admin | 1. Iniciar sesión como `proveedor@reservaspace.com`.<br>2. Intentar ingresar manualmente por la URL a `/cliente/catalogo` o `/cliente/reservas`. | El middleware `CheckRole` debe interceptar la petición y devolver error HTTP 403 Prohibido. | El sistema respondió con la página de error 403 Forbidden impidiendo el acceso a rutas no autorizadas. | **Aprobado** |

