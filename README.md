# API Final - Sistema Multi-Tenant

API desarrollada con Laravel que implementa arquitectura multi-tenant con bases de datos separadas por tenant.

## 📋 Tabla de Contenidos

- [Arquitectura Multi-Tenant](#arquitectura-multi-tenant)
- [Configuración Inicial](#configuración-inicial)
- [Gestión de Tenants](#gestión-de-tenants)
- [Comandos Disponibles](#comandos-disponibles)
- [Uso en la API](#uso-en-la-api)

---

## 🏗️ Arquitectura Multi-Tenant

Este sistema utiliza una arquitectura multi-tenant con **bases de datos separadas**:

- **Base de datos Admin (`panel-admin`)**: Base de datos central independiente que solo contiene:
  - Tabla `tenants`: Registro de todos los tenants del sistema
  - Tabla `tenant_admin_users`: Usuarios administradores del panel central
  - Tabla `migrations`: Control de migraciones de estas tablas

- **Bases de datos de Tenants**: Cada tenant tiene su propia base de datos con:
  - Todas las tablas de la aplicación (users, companies, partners, documents, etc.)
  - Datos completamente aislados entre tenants

### Flujo de Identificación

Cada petición a la API identifica automáticamente el tenant mediante:
1. Header `X-Tenant-Identifier` (recomendado para clientes API)
2. Header `X-Frontend-Url`
3. Header `Origin` (en peticiones CORS)
4. Header `Referer`
5. Host de la petición (si está configurado)

Una vez identificado, todas las consultas a la base de datos se ejecutan automáticamente en la base de datos del tenant correspondiente.

---

## ⚙️ Configuración Inicial

### 1. Configurar Variables de Entorno

Asegúrate de tener configuradas las variables de la base de datos admin en tu archivo `.env`:

```env
# Base de datos principal (para desarrollo local, puede ser diferente)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=

# Base de datos del panel admin (multi-tenant)
DB_ADMIN_DATABASE=panel-admin
DB_ADMIN_HOST=127.0.0.1
DB_ADMIN_PORT=3306
DB_ADMIN_USERNAME=root
DB_ADMIN_PASSWORD=
```

> **Nota**: Si no especificas `DB_ADMIN_*`, se usarán los valores de `DB_*` por defecto.

### 2. Crear la Base de Datos Admin

Ejecuta el comando para crear la base de datos del panel admin con todas sus tablas:

```bash
# Crear con nombre por defecto "panel-admin"
php artisan tenants:create-admin-database

# O especificar un nombre personalizado
php artisan tenants:create-admin-database mi-panel-admin
```

Este comando:
- ✅ Crea la base de datos si no existe
- ✅ Ejecuta las migraciones de admin (`tenants` y `tenant_admin_users`)
- ✅ No incluye las migraciones de la aplicación (solo tablas de administración)

**Importante**: Después de ejecutar el comando, asegúrate de que tu `.env` tenga configurado `DB_ADMIN_DATABASE` con el nombre que usaste.

---

## 👥 Gestión de Tenants

### Registrar un Nuevo Tenant

Para registrar un nuevo tenant en el sistema:

```bash
php artisan tenant:register
```

El comando te pedirá interactivamente:
- **Nombre del tenant**: Nombre descriptivo (ej: "Cliente ABC")
- **Dominio del API**: Dominio que usará el tenant para la API (ej: `api.cliente.test`)
- **URL del frontend**: URL completa del frontend (ej: `https://cliente.miapp.com` o `http://localhost:3000`)
- **DB Host**: Host de la base de datos del tenant (por defecto: `127.0.0.1`)
- **DB Puerto**: Puerto de la base de datos (por defecto: `3306`)
- **Nombre de la base de datos**: Nombre de la BD que se creará/usará para este tenant
- **DB Usuario**: Usuario de la base de datos
- **DB Contraseña**: Contraseña (se guarda cifrada)

**Ejemplo de registro**:
```
Nombre del tenant: Cliente ABC
Dominio del API: api.cliente.test
URL del frontend: https://cliente.miapp.com
DB Host: 127.0.0.1
DB Puerto: 3306
Nombre de la base de datos: cliente_abc_db
DB Usuario: root
DB Contraseña: ********
```

> **Seguridad**: La contraseña se almacena cifrada en la base de datos admin usando el cifrado de Laravel.

---

## 🗄️ Gestión de Bases de Datos de Tenants

Una vez registrado un tenant, necesitas crear su base de datos y ejecutar las migraciones y seeders.

### Comando Principal: `tenant:db`

Este comando permite gestionar completamente las bases de datos de los tenants:

```bash
php artisan tenant:db [opciones]
```

### Opciones de Alcance

Debes especificar **uno** de estos:

- `--tenant=<url|dominio>`: Aplicar a un solo tenant por su frontend URL o dominio
- `--all`: Aplicar a todos los tenants registrados

### Opciones de Acción

Debes especificar **al menos una**:

- `--create`: Crear la base de datos si no existe (solo crear, sin migrar)
- `--migrate`: Ejecutar migraciones (crea la BD si no existe automáticamente)
- `--fresh`: Ejecutar `migrate:fresh` (⚠️ borra todas las tablas y vuelve a migrar)

### Opciones de Seeders

- `--seed`: Ejecutar todos los seeders después de migrar
- `--seeder=<Clase>`: Ejecutar solo un seeder específico (ej: `RoleSeeder`, `DatabaseSeeder`)

### Opciones Adicionales

- `--force`: No pedir confirmación cuando uses `--fresh` (útil en scripts)

---

## 📚 Ejemplos de Uso

### Ejemplo 1: Configuración Inicial de un Tenant

Después de registrar un tenant, crear su BD, migrar y sembrar datos iniciales:

```bash
# Por URL del frontend
php artisan tenant:db --tenant=https://cliente.miapp.com --migrate --seed

# O por dominio
php artisan tenant:db --tenant=cliente.miapp.com --migrate --seed
```

Esto:
1. ✅ Crea la base de datos si no existe
2. ✅ Ejecuta todas las migraciones de la aplicación
3. ✅ Ejecuta todos los seeders (DatabaseSeeder)

### Ejemplo 2: Solo Crear la Base de Datos

Si solo quieres crear la BD sin migrar:

```bash
php artisan tenant:db --tenant=cliente.miapp.com --create
```

### Ejemplo 3: Resetear Completamente un Tenant

⚠️ **Cuidado**: Esto borra todos los datos del tenant:

```bash
# Con confirmación
php artisan tenant:db --tenant=cliente.miapp.com --fresh --seed

# Sin confirmación (útil en scripts)
php artisan tenant:db --tenant=cliente.miapp.com --fresh --seed --force
```

### Ejemplo 4: Ejecutar Solo un Seeder Específico

Si necesitas ejecutar solo un seeder en un tenant:

```bash
php artisan tenant:db --tenant=cliente.miapp.com --seeder=RoleSeeder
```

Esto ejecuta solo `RoleSeeder` sin ejecutar las migraciones.

### Ejemplo 5: Migrar Todos los Tenants

Para aplicar migraciones a todos los tenants registrados:

```bash
php artisan tenant:db --all --migrate
```

Esto procesa cada tenant secuencialmente:
- Tenant 1: crear BD → migrar
- Tenant 2: crear BD → migrar
- ...

### Ejemplo 6: Fresh + Seed en Todos los Tenants

⚠️ **Muy peligroso**: Borra datos de todos los tenants:

```bash
php artisan tenant:db --all --fresh --seed --force
```

---

## 🔌 Uso en la API

### Identificación Automática

El middleware `IdentifyTenant` se ejecuta automáticamente en todas las peticiones API. Identifica el tenant y establece la conexión por defecto.

### En los Controladores

Una vez identificado el tenant, puedes acceder al modelo Tenant desde el request:

```php
use Illuminate\Http\Request;

public function index(Request $request)
{
    $tenant = $request->tenant(); // App\Models\Admin\Tenant
    
    // Todas las consultas Eloquent usan automáticamente la BD del tenant
    $users = User::all(); // Consulta en la BD del tenant actual
    
    return response()->json($users);
}
```

### Headers Requeridos en las Peticiones

El cliente debe enviar uno de estos headers:

```http
# Opción 1: Header explícito (recomendado para APIs)
X-Tenant-Identifier: https://cliente.miapp.com

# Opción 2: URL del frontend
X-Frontend-Url: https://cliente.miapp.com

# Opción 3: Origin (automático en peticiones CORS desde navegador)
Origin: https://cliente.miapp.com
```

### Respuestas de Error

Si no se puede identificar el tenant:

```json
{
  "message": "No se pudo determinar el tenant. Envía el header X-Tenant-Identifier o X-Frontend-Url (o usa el host correspondiente)."
}
```

Status: `400 Bad Request`

Si el tenant no existe:

```json
{
  "message": "Tenant no encontrado o configuración inválida. Tenant no encontrado para el identificador \"...\"."
}
```

Status: `403 Forbidden`

---

## 📝 Resumen de Comandos

| Comando | Descripción |
|---------|-------------|
| `php artisan tenants:create-admin-database [nombre]` | Crea la BD admin con tablas de tenants |
| `php artisan tenant:register` | Registra un nuevo tenant (interactivo) |
| `php artisan tenant:db --tenant=<url> --migrate --seed` | Crea BD, migra y siembra un tenant |
| `php artisan tenant:db --tenant=<url> --fresh --seed` | Resetea completamente un tenant |
| `php artisan tenant:db --all --migrate` | Migra todos los tenants |
| `php artisan tenant:db --tenant=<url> --seeder=RoleSeeder` | Ejecuta solo un seeder |

---

## 🔒 Seguridad

- Las contraseñas de las bases de datos de los tenants se almacenan **cifradas** en la tabla `tenants`
- Cada tenant tiene su propia base de datos completamente aislada
- El middleware valida que el tenant existe antes de procesar la petición
- Las rutas excluidas (configuradas en `config/tenants.php`) no requieren identificación de tenant

---

## 🛠️ Configuración Avanzada

### Excluir Rutas del Middleware

Edita `config/tenants.php` para excluir rutas que no requieren tenant:

```php
'exclude_patterns' => [
    'up',           // Health check
    'api/health',   // Ruta de salud personalizada
],
```

### Cambiar Orden de Headers

En `config/tenants.php` puedes cambiar la prioridad de los headers:

```php
'identifier_headers' => [
    'X-Tenant-Identifier',  // Primera prioridad
    'X-Frontend-Url',
    'Origin',
    'Referer',
],
```

---

## 📖 Más Información

- Los modelos de tenants están en `app/Models/Admin/`
- El servicio de resolución está en `app/Services/Admin/TenantResolverService.php`
- El middleware está en `app/Http/Middleware/IdentifyTenant.php`
- Las migraciones admin están en `database/migrations/admin/`
