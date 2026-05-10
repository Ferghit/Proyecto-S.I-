# 🎮 Nexus Gaming — Laravel 10

Tienda de videojuegos convertida de HTML/CSS/JS a Laravel 10 con autenticación, CRUD y base de datos MySQL.

---

## ⚡ Instalación rápida

### 1. Copiar el proyecto y configurar entorno
```bash
cd nexusgaming
cp .env.example .env
```

### 2. Instalar dependencias PHP
```bash
composer install
```

### 3. Generar clave de aplicación
```bash
php artisan key:generate
```

### 4. Instalar dependencias JS
```bash
npm install
```

### 5. Compilar assets
```bash
npm run dev
# o para producción:
npm run build
```

### 6. Crear la base de datos
En MySQL, ejecuta:
```sql
CREATE DATABASE VideoJuegos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 7. Ejecutar migraciones y seeders
```bash
php artisan migrate --seed
```

### 8. Crear enlace de storage (opcional para imágenes futuras)
```bash
php artisan storage:link
```

### 9. Iniciar el servidor
```bash
php artisan serve
```

Visita: **http://127.0.0.1:8000**

---

## 📁 Estructura del proyecto

```
nexusgaming/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php         ← Página principal + suscripción
│   │   │   ├── VideojuegoController.php   ← CRUD de videojuegos
│   │   │   ├── PagoController.php         ← Formulario y proceso de pago
│   │   │   └── Auth/                      ← Login, registro, password reset
│   │   ├── Middleware/
│   │   └── Requests/Auth/LoginRequest.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Videojuego.php
│   │   ├── Pedido.php
│   │   └── Suscriptor.php
│   └── Providers/
├── database/
│   ├── migrations/
│   │   ├── ..._create_users_table.php
│   │   ├── ..._create_videojuegos_table.php
│   │   ├── ..._create_suscriptores_table.php
│   │   └── ..._create_pedidos_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── VideojuegoSeeder.php           ← Carga los 12 juegos iniciales
├── public/
│   ├── css/styles.css                     ← CSS original del frontend
│   ├── js/scritp.js                       ← JS original (dark mode, etc.)
│   └── imagenes/                          ← Todas las imágenes originales
├── resources/
│   └── views/
│       ├── layouts/app.blade.php          ← Layout con navbar y footer
│       ├── home.blade.php                 ← Página principal
│       ├── pagos.blade.php                ← Formulario de pago
│       ├── pagos_exito.blade.php          ← Confirmación de compra
│       ├── auth/
│       │   ├── login.blade.php
│       │   ├── register.blade.php
│       │   ├── forgot-password.blade.php
│       │   └── reset-password.blade.php
│       └── admin/videojuegos/
│           ├── index.blade.php            ← Lista con tabla
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── _form.blade.php
└── routes/
    ├── web.php                            ← Rutas principales
    └── auth.php                           ← Rutas de autenticación
```

---

## 🔐 Rutas principales

| Ruta | Descripción | Auth |
|------|-------------|------|
| `/` | Página principal | No |
| `/login` | Iniciar sesión | No |
| `/registro` | Crear cuenta | No |
| `/pagos/{id?}` | Formulario de pago | **Sí** |
| `/admin/videojuegos` | Gestión CRUD | **Sí** |
| `/admin/videojuegos/crear` | Agregar juego | **Sí** |

---

## 🛠️ Funcionalidades implementadas

- ✅ Navbar responsivo con dark mode
- ✅ Hero header con imagen de fondo
- ✅ Carrusel de juegos destacados (dinámico desde DB)
- ✅ Catálogo de videojuegos con buscador
- ✅ Formulario de pago con validación
- ✅ Confirmación de compra
- ✅ Suscripción por correo
- ✅ Login y Registro (Laravel Breeze)
- ✅ CRUD completo de videojuegos (admin)
- ✅ Subida de imágenes para juegos
- ✅ Dark mode JS funcional
- ✅ Footer con redes sociales

---

## 🗄️ Base de datos

- **users** — Usuarios registrados
- **videojuegos** — Catálogo de juegos
- **pedidos** — Historial de compras
- **suscriptores** — Emails del blog
- **password_reset_tokens** — Reset de contraseña
- **sessions** — Sesiones de usuario

---

## ⚙️ Requisitos

- PHP >= 8.1
- Composer
- Node.js >= 16
- MySQL >= 5.7
- Extensiones PHP: PDO, mbstring, tokenizer, xml, ctype, json, bcmath
