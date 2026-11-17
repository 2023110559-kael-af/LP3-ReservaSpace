# Anexo C. Registro de Errores Corregidos - Hito 3

**Proyecto:** ReservaSpace - Plataforma de Alquiler y Reserva de Espacios  
**Docente:** Mg. Omar Sulca Correa  
**Estudiante:** Marco Antonio Acosta Falcón  

---

| N.º | Error Encontrado | Cómo se Detectó | Causa y Solución | Commit que lo Corrige |
| :---: | :--- | :--- | :--- | :---: |
| **1** | **Advertencias de tipado estático en Intelephense para métodos de Eloquent y relaciones** | Al abrir el archivo `ClienteController.php` y `routes/web.php` en el editor, el analizador marcaba 8 problemas (*Undefined method 'reservas'*, *'with'*, *'isAdmin'*). | **Causa:** `auth()->user()` retorna la interfaz base `Authenticatable` de Laravel, la cual no conoce los métodos personalizados creados en el modelo `User`. Del mismo modo, los métodos estáticos mágicos del generador de consultas de Eloquent no estaban documentados para el IDE.<br>**Solución:** Se agregó la anotación `/** @var User $user */` en los controladores y se documentaron los modelos con `@mixin \Illuminate\Database\Eloquent\Builder` y `@method ... reservas()`. | `81b2c3e` |
| **2** | **Falta de relación bidireccional entre `User` y `Proveedor` en el modelo** | Al conectar el `ProveedorController` a la base de datos, el método `auth()->user()->proveedor` devolvía `null` impidiendo listar las sedes y espacios del usuario autenticado. | **Causa:** El modelo `Proveedor` tenía la relación `belongsTo(User::class)`, pero el modelo `User` no había declarado la contraparte `hasOne(Proveedor::class)`.<br>**Solución:** Se incorporó el método `proveedor()` en `app/Models/User.php` y se agregó una función auxiliar `getProveedor()` que vincula o inicializa automáticamente el perfil comercial del usuario proveedor. | `cddb592` |
| **3** | **Dependencia de un script SQL estático contra la convención de Migraciones y Seeders** | Se detectó un commit que incluía un archivo plano `database/script.sql`, contradiciendo el material de clase del docente donde toda la base de datos se crea y versiona mediante código con migraciones y seeders con Faker. | **Causa:** Inclusión errónea de un script SQL plano generado manualmente fuera del ciclo de vida de Laravel.<br>**Solución:** Se revirtió el commit que introdujo el script SQL y en su lugar se crearon los factories oficiales con Faker (`EspacioFactory`, `SedeFactory`, `ReservaFactory`, `ProveedorFactory`) siguiendo las diapositivas de clase de Seeders y Factories. | `0556b92` |
