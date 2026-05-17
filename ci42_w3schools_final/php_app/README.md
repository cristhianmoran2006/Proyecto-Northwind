# Northstock · W3Schools E-Commerce (CodeIgniter 4)

Aplicación e-commerce completa: **CodeIgniter 4 + PHP 8.2 + MariaDB**.
Roles: **Admin / Empleado / Cliente**. Búsqueda en tiempo real, carrito, workflow de pedidos (`nuevo → facturado → enviado → entregado`), facturas, fotos de perfil y auditoría.

---

## 🚀 Requisitos

- **XAMPP** (PHP 8.1+) o LAMP/WAMP equivalente
- **MariaDB / MySQL 10+**
- Extensión **intl** habilitada en `php.ini` (incluida por defecto en XAMPP)

---

## 📦 Instalación en 4 pasos (XAMPP)

### 1. Copia el proyecto
Descomprime el ZIP dentro de `C:\xampp\htdocs\` (o `/Applications/XAMPP/htdocs/` en Mac).

### 2. Importa **UN ÚNICO** archivo de base de datos
1. Abre **phpMyAdmin** en `http://localhost/phpmyadmin`.
2. Ve a la pestaña **Importar** (no necesitas crear la BD a mano).
3. Selecciona el archivo **`database.sql`** que está en la raíz del proyecto.
4. Click en **Continuar** → listo. La BD `W3Schools` queda creada con esquema + datos + 102 usuarios.

### 3. Configura la conexión (solo si tu MySQL no es root sin password)
Edita `app/Config/Database.php`:
```php
'hostname' => '127.0.0.1',
'username' => 'root',
'password' => '',           // por defecto en XAMPP es vacío
'database' => 'W3Schools',
```

### 4. Inicia Apache desde XAMPP y abre:
> **http://localhost/php_app/public/**

### Permisos `writable/` (solo Linux/Mac)
```bash
chmod -R 775 writable/ public/uploads/
```

---

## 🔑 Credenciales (todas funcionando)

| Rol         | Usuario              | Contraseña    |
|-------------|----------------------|---------------|
| Admin       | `admin`              | `admin123`    |
| Empleados   | `empleado01` … `empleado10` | `123` |
| Clientes    | `cliente01` … `cliente91`   | `123` |

Cada uno está vinculado al empleado / cliente real correspondiente en la BD.

---

## 🎯 Características principales

**Admin**
- CRUD completo (productos, clientes, empleados, proveedores, categorías, envíos, pedidos)
- Editar / eliminar requiere **razón obligatoria** → queda en bitácora (`/reports/admin-log`)
- Reportes globales, gestión de usuarios

**Empleado**
- Solo puede avanzar el workflow `nuevo → facturado → enviado → entregado` (o cancelar, que devuelve stock)
- **No puede** crear/editar/eliminar pedidos
- Estadísticas propias en `/reports/mine`
- Foto de perfil

**Cliente**
- Catálogo con búsqueda AJAX en tiempo real, filtros por categoría/proveedor
- Marca **AGOTADO** y botón deshabilitado si Stock = 0
- Carrito con validación de stock
- Checkout: **asigna empleado aleatoriamente**, descuenta stock, deja pedido en estado `nuevo`
- Historial de pedidos + factura HTML imprimible
- Foto de perfil

---

## 📂 Estructura

```
php_app/
├── app/                          # CodeIgniter app
│   ├── Controllers/              # Auth, Catalog, CartController, Orders, OrderStatus, Invoice, Reports, Profile…
│   ├── Models/
│   ├── Views/
│   ├── Filters/AuthFilter.php
│   └── Libraries/Cart.php
├── public/                       # Document root (apuntar Apache aquí)
│   ├── css/styles.css
│   ├── uploads/                  # Fotos de perfil
│   └── index.php
├── writable/                     # cache, session, logs (con permisos de escritura)
└── database.sql                  ← ÚNICO archivo SQL a importar
```

---

## 🧪 Probar el workflow end-to-end

1. Entra como `cliente01` / `123` → `/catalogo` → agrega productos al carrito → **Confirmar pedido** → queda en estado **NUEVO** con empleado asignado al azar.
2. Cierra sesión, entra como `empleado03` / `123` → `/orders`:
   - **Facturar** → genera `INV-YYYYMMDD-#####`
   - **Enviar** → modal para elegir transportista
   - **Entregar** → marca como entregado
3. Entra como `admin` / `admin123` → intenta editar un producto → te pide **razón** que se registra en `/reports/admin-log`.
4. Sube tu foto de perfil en `/perfil`.

---

## 🛠️ Troubleshooting

- **Error 500 al cargar**: la carpeta `writable/` debe tener permisos de escritura.
- **"Database not found"**: importa `database.sql` siguiendo el paso 2.
- **Login no funciona**: verifica que la importación trajo los 102 usuarios → en phpMyAdmin ejecuta: `SELECT COUNT(*) FROM users;` (debe dar 102).
- **`intl` extension missing**: descomenta `extension=intl` en `php.ini` y reinicia Apache.

---

**Proyecto académico** · CodeIgniter 4 · Northstock · 2026
