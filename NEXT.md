# Recomendaciones para continuar

## Funcionalidad
- [ ] Validación de datos (título requerido, longitud máxima)
- [ ] Paginación para listar tareas
- [ ] Filtros (completadas/pendientes)
- [ ] Búsqueda por título
- [ ] Soft delete (eliminación lógica)
- [ ] Timestamps: created_at, updated_at

## Seguridad
- [ ] Autenticación (JWT, tokens)
- [ ] Autorización (solo el dueño puede modificar)
- [ ] Rate limiting (límite de peticiones)
- [ ] Validación de input (sanitización)
- [ ] CORS configurado
- [ ] Headers de seguridad

## Organización
- [ ] Separar lógica en Services
- [ ] Middleware para autenticación, logs, errores
- [ ] DTOs/Form Requests para validación
- [ ] Exception handler personalizado
- [ ] Logs de errores

## Testing
- [ ] PHPUnit tests
- [ ] Tests de integración
- [ ] Colección Bruno completa con más casos

## Producción
- [ ] Migrar a Laravel/Framework
- [ ] Configurar .env para producción
- [ ] HTTPS
- [ ] Optimizar respuestas (caching)
- [ ] Índices en base de datos

## Extras
- [ ] Migrar a PostgreSQL
- [ ] API versionada (/api/v1/tasks)
- [ ] Documentación OpenAPI/Swagger
- [ ] Docker
