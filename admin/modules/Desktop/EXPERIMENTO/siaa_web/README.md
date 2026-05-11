# SIAA - Sistema de Asistencias Escolar (Versión Web)
## Guía de instalación paso a paso para XAMPP

---

## 📁 Estructura del proyecto

```
siaa_web/
└── admin/
    ├── index.php           ← Dashboard principal
    ├── login.php           ← Login
    ├── logout.php          ← Cerrar sesión
    ├── bd/
    │   └── siaa.sql        ← Base de datos (importar en phpMyAdmin)
    ├── class/
    │   └── Conexion.php    ← Conexión a MySQL
    ├── assets/
    │   ├── css/style.css
    │   └── template/
    │       ├── header.php
    │       └── footer.php
    └── modules/
        ├── grupos/
        ├── alumnos/
        ├── maestros/
        ├── asignaciones/
        └── asistencias/
```

---

## 🚀 Instalación

### Paso 1 — Copiar el proyecto
Copia la carpeta `siaa_web` dentro de:
```
C:\xampp\htdocs\siaa_web
```

### Paso 2 — Copia los assets del proyecto anterior
Copia estas carpetas del proyecto CECYBOT que ya tenías:
```
siaa_web/admin/assets/plugins/     ← Bootstrap, jQuery, FontAwesome, SweetAlert2
siaa_web/admin/assets/css/adminlte.min.css
siaa_web/admin/assets/js/adminlte.min.js
siaa_web/admin/assets/img/gears.png
```

### Paso 3 — Crear la base de datos
1. Abre XAMPP y arranca **Apache** y **MySQL**
2. Abre tu navegador y entra a: `http://localhost/phpmyadmin`
3. Haz clic en **"Nueva"** (panel izquierdo)
4. Escribe el nombre: `siaa` y haz clic en **Crear**
5. Ve a la pestaña **Importar**
6. Selecciona el archivo: `siaa_web/admin/bd/siaa.sql`
7. Haz clic en **Continuar / Importar**

### Paso 4 — Verificar la conexión
Abre el archivo `siaa_web/admin/class/Conexion.php` y verifica:
```php
private $host     = 'localhost';
private $db_name  = 'siaa';
private $user     = 'root';
private $pass     = '';   // Si tu XAMPP tiene contraseña, ponla aquí
```

### Paso 5 — Abrir el sistema
Entra a: `http://localhost/siaa_web/admin/login.php`

---

## 🔑 Usuario por defecto

El sistema viene con un admin creado. Para que funcione el login,
ejecuta este SQL en phpMyAdmin (pestaña SQL):

```sql
USE siaa;
UPDATE usuarios SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE username = 'admin';
```

Eso establece la contraseña como: `password`

**O** puedes crear tu propio admin con:
```sql
USE siaa;
INSERT INTO usuarios (username, password, role)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
```
Usuario: `admin` | Contraseña: `password`

---

## 👥 Roles del sistema

| Rol | Acceso |
|-----|--------|
| **admin** | Dashboard, Grupos, Alumnos, Maestros, Asignaciones, Historial completo |
| **maestro** | Dashboard, Pase de lista, Mi historial |

---

## 📋 Módulos disponibles

- **Grupos** → CRUD de grupos (nombre + semestre)
- **Alumnos** → CRUD de alumnos con asignación a grupo
- **Maestros** → CRUD de maestros (crea usuario de login automáticamente)
- **Asignaciones** → Asignar qué maestros dan clases en qué grupos
- **Pase de Lista** → El maestro inicia sesión, escanea/escribe números de control
- **Historial** → Ver todas las sesiones, detalle por alumno, justificar faltas

---

## ⚠️ Notas importantes

- Las contraseñas se guardan **encriptadas** (bcrypt), más seguro que el proyecto original
- El pase de lista se actualiza automáticamente cada 10 segundos
- Los maestros solo ven sus propios grupos y sesiones
- El admin ve TODO el historial general
