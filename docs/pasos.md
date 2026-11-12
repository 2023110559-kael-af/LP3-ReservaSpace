# Pasos de Instalación y Clonación

```bash
# 1. Clonar el repositorio
git clone https://github.com/2023110559-kael-af/LP3-ReservaSpace.git
cd LP3-ReservaSpace

# 2. Instalar dependencias de PHP
composer install

# 3. Configurar entorno y generar llave
cp .env.example .env
php artisan key:generate

# 4. Crear base de datos y poblar datos de prueba
touch database/database.sqlite
php artisan migrate:fresh --seed

# 5. Instalar dependencias y compilar estilos frontend
npm install
npm run build

# 6. Iniciar servidor
php artisan serve
```

### Usuarios de prueba:
- **Admin:** `admin@reservaspace.com` | `password123`
- **Proveedor:** `proveedor@reservaspace.com` | `password123`
- **Cliente:** `cliente@reservaspace.com` | `password123`
