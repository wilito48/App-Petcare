# 🏥 Petcare - Sistema de Gestión Veterinaria

Sistema completo de gestión para clínicas veterinarias con características avanzadas de Machine Learning, CRM y Analytics.

## 🚀 Características Principales

### Gestión Clínica
- 📅 **Agenda de Citas** - Sistema completo con estados (Pendiente, Confirmada, En Consulta, Completada)
- 🐾 **Historia Clínica** - Registro de consultas, diagnósticos y tratamientos
- 💉 **Control de Vacunas** - Seguimiento de vacunación y recordatorios
- 📊 **Seguimiento de Peso** - Historial de peso de mascotas
- 🏥 **Gestión de Mascotas** - Registro completo con microchip, alergias, condiciones crónicas

### Módulo Comercial
- 💊 **Inventario Inteligente** - Control de stock con alertas de stock mínimo
- 💰 **Punto de Venta** - Ventas en mostrador con múltiples métodos de pago
- 🛒 **Tienda Online** - Pedidos online con aprobación manual
- 📦 **Gestión de Proveedores** - Control de proveedores y lead times
- 📈 **Reportes de Ventas** - Analytics de ventas por producto, canal y período

### Características Avanzadas
- 🤖 **Machine Learning**
  - Predicción de No-Shows en citas
  - Recomendación de productos
  - Análisis RFM de clientes
- 📞 **CRM Integrado** - Registro de interacciones con clientes
- 🐕 **Sistema de Adopciones** - Gestión de mascotas en adopción
- 📧 **Notificaciones** - Sistema de notificaciones y recordatorios
- 🔍 **Integración RENIEC** - Validación de DNI (Perú)

## 🛠️ Stack Tecnológico

- **Backend:** Laravel 9.x
- **Frontend:** Blade Templates, Bootstrap 4, jQuery
- **Base de Datos:** MySQL 8.x
- **Autenticación:** Laravel Fortify
- **Roles y Permisos:** Spatie Laravel Permission
- **Machine Learning:** Python (scikit-learn)
- **Charts:** Chart.js

## 📦 Requisitos

- PHP >= 8.0
- Composer
- MySQL >= 8.0
- Node.js >= 14.x
- NPM o Yarn

## 🚀 Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/TU_USUARIO/petcare-veterinaria.git
cd petcare-veterinaria
```

### 2. Instalar dependencias

```bash
# Dependencias de PHP
composer install

# Dependencias de JavaScript
npm install
```

### 3. Configurar entorno

```bash
# Copiar archivo de configuración
cp .env.example .env

# Generar key de aplicación
php artisan key:generate
```

### 4. Configurar base de datos

Edita el archivo `.env` con tus credenciales:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petcare
DB_USERNAME=root
DB_PASSWORD=tu_password
```

### 5. Importar base de datos

**Opción A: Desde línea de comandos**

```bash
# Crear la base de datos
mysql -u root -p -e "CREATE DATABASE petcare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Importar el archivo SQL
mysql -u root -p petcare < database/petcare.sql
```

**Opción B: Desde phpMyAdmin**

1. Abre phpMyAdmin
2. Crea una nueva base de datos llamada `petcare`
3. Selecciona la base de datos
4. Ve a la pestaña "Importar"
5. Selecciona el archivo `database/petcare.sql`
6. Click en "Continuar"

### 6. Crear storage links

```bash
php artisan storage:link
```

### 7. Compilar assets

```bash
# Desarrollo
npm run dev

# Producción
npm run build
```

### 8. Iniciar servidor

```bash
php artisan serve
```

Visita: `http://localhost:8000`

## 👥 Roles del Sistema

### Admin
- Gestión completa del sistema
- Configuración de empresa
- Gestión de usuarios y roles
- Aprobación de pedidos online
- Reportes y analytics

### Veterinario
- Gestión de citas
- Registro de consultas
- Historia clínica
- Gestión de tratamientos
- Ventas en mostrador

### Cliente
- Registro de mascotas
- Agendamiento de citas
- Historial de consultas
- Pedidos online
- Solicitud de adopciones

## 📁 Estructura del Proyecto

```
petcare-veterinaria/
├── app/
│   ├── Console/Commands/      # Comandos Artisan
│   ├── Http/
│   │   ├── Controllers/       # Controladores
│   │   ├── Middleware/        # Middleware
│   │   └── Requests/          # Form Requests
│   ├── Models/                # Modelos Eloquent
│   ├── Policies/              # Políticas de autorización
│   ├── Repositories/          # Patrón Repository
│   └── Services/              # Lógica de negocio
├── database/
│   ├── migrations/            # Migraciones
│   ├── seeders/               # Seeders
│   └── factories/             # Factories
├── public/
│   ├── css/                   # Estilos compilados
│   ├── js/                    # JavaScript compilado
│   └── uploads/               # Archivos subidos
├── resources/
│   ├── views/                 # Vistas Blade
│   └── js/                    # JavaScript fuente
└── routes/
    ├── web.php                # Rutas web
    ├── admin.php              # Rutas de admin
    ├── vet.php                # Rutas de veterinario
    └── client.php             # Rutas de cliente
```

## 🔐 Seguridad

- Autenticación con Laravel Fortify
- Verificación de email obligatoria
- Control de acceso basado en roles (RBAC)
- Protección CSRF
- Validación de datos en servidor
- Sanitización de inputs

## 📊 Base de Datos

### Tablas Principales

- `users` - Usuarios del sistema
- `owners` - Dueños de mascotas
- `pets` - Mascotas
- `appointments` - Citas
- `treatments` - Tratamientos
- `products` - Productos
- `sales` - Ventas
- `orders` - Pedidos online
- `adoptions` - Adopciones

### Vistas Materializadas

- `vw_customer_rfm` - Análisis RFM de clientes
- `vw_no_show_features` - Features para ML de no-shows
- `vw_product_recommendations_features` - Features para recomendaciones

## 🧪 Testing

```bash
# Ejecutar tests
php artisan test

# Con coverage
php artisan test --coverage
```

## 📝 Comandos Artisan Útiles

```bash
# Exportar datos de RENIEC
php artisan export:reniec

# Exportar en chunks
php artisan reniec:export-chunked --per-file=1000000

# Limpiar cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 🤝 Contribución

Este es un proyecto privado. Para contribuir:

1. Crea un branch para tu feature (`git checkout -b feature/AmazingFeature`)
2. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
3. Push al branch (`git push origin feature/AmazingFeature`)
4. Abre un Pull Request

## 📄 Licencia

Proyecto privado - Todos los derechos reservados © 2025

## 👨‍💻 Autor

Desarrollado con ❤️ para mejorar la gestión de clínicas veterinarias

---

**Nota:** Este README es una plantilla. Actualiza las secciones según tus necesidades específicas.
