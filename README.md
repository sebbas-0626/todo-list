# Todo List API

API REST para gestión de tareas con PHP vanilla.

## Requisitos

- PHP 8.0+
- MySQL 5.7+
- Composer (opcional)

## Instalación

1. Clonar repositorio
2. Crear base de datos:
```sql
CREATE DATABASE todo_list;
```

3. Configurar `.env`:
```
DB_HOST=localhost
DB_NAME=todo_list
DB_USER=root
DB_PASS=tu_password
```

4. Ejecutar migraciones:
```bash
php database/migrate.php migrate
```

## Servidor local

```bash
php -S localhost:8000 -t public
```

## Endpoints API

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/api/tasks` | Listar todas las tareas |
| GET | `/api/tasks/{id}` | Ver una tarea |
| POST | `/api/tasks` | Crear tarea |
| PUT | `/api/tasks/{id}` | Actualizar tarea |
| DELETE | `/api/tasks/{id}` | Eliminar tarea |

### Crear tarea (POST)
```json
{
  "title": "Mi tarea",
  "description": "Descripción opcional"
}
```

### Actualizar tarea (PUT)
```json
{
  "title": "Tarea actualizada",
  "description": "Nueva descripción",
  "completed": true
}
```

## Migraciones

```bash
php database/migrate.php migrate    # Crear tablas
php database/migrate.php rollback   # Revertir cambios
```

## Estructura del proyecto

```
todo-list/
├── config/
│   └── database.php       # Conexión PDO
├── database/
│   ├── migrations/        # Archivos de migración
│   ├── Migrator.php       # Clase migrador
│   └── migrate.php       # CLI migrate
├── public/
│   └── index.php          # Entry point
├── src/
│   ├── Controllers/
│   │   └── TaskController.php
│   ├── Models/
│   │   └── Task.php
│   ├── Routes/
│   │   └── api.php
│   └── Router.php
├── api/
│   └── todo-api.json      # Colección Bruno
└── .env                   # Variables de entorno
```

## Herramientas para probar

- [Bruno](https://www.usebruno.com/) - Importar `api/todo-api.json`
- Postman
- cURL
