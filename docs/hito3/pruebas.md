# Anexo B. Casos de Prueba Manuales - Hito 3 (70%)

**Proyecto:** ReservaSpace - Plataforma de Alquiler y Reserva de Espacios  
**Docente:** Mg. Omar Sulca Correa  
**Fecha de Ejecución:** 17/11/2026  

---

| N.º | Caso de Prueba | Pasos | Resultado Esperado | Resultado Obtenido | Estado |
| :---: | :--- | :--- | :--- | :--- | :---: |
| **1** | Registro de usuario desde el formulario público y login directo | 1. Ir a `/register`.<br>2. Ingresar nombre, email nuevo, teléfono y contraseña.<br>3. Enviar formulario. | El usuario se inserta en la BD con rol `cliente` y se redirige automáticamente al Dashboard sin bloqueos. | Registro exitoso en tabla `users` e ingreso directo al panel del cliente. | **Aprobado** |
| **2** | Búsqueda y filtrado de espacios en el Catálogo | 1. Iniciar sesión como cliente.<br>2. Ir a `/cliente/catalogo`.<br>3. Seleccionar categoría "Deportivo" y escribir "Cancha". | El catálogo filtra en BD y muestra únicamente los espacios que coinciden con los criterios solicitados. | Se listaron únicamente canchas deportivas en Huánuco, ocultando las demás categorías. | **Aprobado** |
| **3** | Solicitud y registro de reserva con cálculo de costo total | 1. Seleccionar un espacio con costo S/ 50.00/h.<br>2. En `/cliente/reservas/solicitar`, elegir fecha futura, 2 horas y pago Yape.<br>3. Confirmar reserva. | El sistema calcula S/ 100.00, inserta la reserva en la BD con estado "confirmada" y muestra mensaje verde. | Reserva registrada con total S/ 100.00 y código generado en tabla `reservas`. | **Aprobado** |
| **4** | Cancelación de reserva activa por el cliente | 1. En `/cliente/reservas`, pulsar botón "Cancelar" en una reserva confirmada.<br>2. Confirmar en el diálogo emergente. | El campo `estado` se actualiza a "cancelada" en la BD y se actualiza el badge en la vista. | Estado actualizado a "Cancelada" con alerta de confirmación exitosa. | **Aprobado** |
| **5** | Visualización de comprobante / ticket digital de reserva | 1. En `/cliente/reservas`, pulsar "Comprobante".<br>2. Revisar la pantalla `/cliente/reservas/{id}/ticket`. | Se muestra el ticket estructurado con código `#RS-XXXX`, datos del espacio, sede, cliente y hash de validación. | Comprobante digital visualizado con opción de impresión directa por navegador. | **Aprobado** |
| **6** | Publicación de nuevo espacio por el proveedor | 1. Iniciar sesión como `proveedor@reservaspace.com`.<br>2. Ir a `/proveedor/espacios/crear`.<br>3. Llenar nombre, sede, tipo, capacidad y precio.<br>4. Guardar espacio. | Se inserta un nuevo registro en la tabla `espacios` vinculado a la sede del proveedor con estado "disponible". | Espacio guardado en la BD y listado inmediatamente en la tabla del proveedor y en el catálogo. | **Aprobado** |
| **7** | Dashboard del proveedor con métricas en tiempo real | 1. Acceder a `/proveedor/dashboard`.<br>2. Verificar tarjetas de Sedes, Espacios, Reservas e Ingresos Totales. | Los contadores reflejan exactamente la cantidad de sedes, espacios y suma de montos de reservas recibidas. | Métricas calculadas dinámicamente mediante relaciones Eloquent sin valores fijos. | **Aprobado** |
| **8** | Registro de nuevos usuarios desde el Panel de Administrador | 1. Iniciar sesión como `admin@reservaspace.com`.<br>2. Navegar a `/admin/usuarios/crear`.<br>3. Registrar un nuevo usuario con rol "proveedor" y contraseña confirmada. | El usuario se guarda con contraseña cifrada (`Hash::make`) y se crea automáticamente su perfil en `proveedores`. | Usuario creado en `users` y registro comercial inicializado en `proveedores`. | **Aprobado** |
