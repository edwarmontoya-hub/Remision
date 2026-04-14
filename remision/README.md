# Sistema de Remisiones - Municipio de Envigado

Sistema de gestión de remisiones médicas para la Secretaría de Salud del Municipio de Envigado.

## Requisitos

- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.4+
- Servidor web (Apache, Nginx, XAMPP)

## Instalación

1. **Clonar o descargar el proyecto**

2. **Configurar base de datos**
   ```bash
   mysql -u root -p < remision.sql
   ```

3. **Configurar variables de entorno**
   ```bash
   cp .env.example .env
   # Editar .env con las credenciales de BD
   ```

4. **Ejecutar migraciones**
   ```bash
   php migrations/run_migrations.php
   ```

5. **Limpiar fechas inválidas (opcional)**
   ```bash
   php migrations/cleanup_dates.php
   ```

## Estructura del Proyecto

```
Remisiones/
├── Core/              # Clases core (Database, Auth, Router)
├── Controllers/       # Controladores MVC
├── Models/            # Modelos de datos
├── Views/             # Vistas y plantillas
├── Utils/             # Utilidades (Security, Logger, Validator)
├── Config/            # Configuración
├── migrations/        # Scripts de migración de BD
├── scripts/           # Scripts de utilidad
├── Connections/       # Conexiones de BD
└── docs/              # Documentación
```

## Uso

### Inicio del sistema
1. Acceder a `index.php`
2. Seleccionar tipo de entidad
3. Ingresar credenciales

### Ejecutar Tests
```bash
php tests/TestRunner.php
```

### Realizar Backup
```bash
php scripts/backup.php
```

## Seguridad

- Contraseñas hasheadas con Argon2ID
- Prepared statements contra SQL Injection
- Protección XSS con htmlspecialchars
- Tokens CSRF en formularios
- Headers de seguridad

## Mantenimiento

### Logs
Los logs se almacenan en `logs/app_YYYY-MM.log`

### Migraciones
Para agregar cambios a la BD:
1. Editar `migrations/run_migrations.php`
2. Ejecutar `php migrations/run_migrations.php`

## Licencia

Propiedad del Municipio de Envigado - Secretaría de Salud
