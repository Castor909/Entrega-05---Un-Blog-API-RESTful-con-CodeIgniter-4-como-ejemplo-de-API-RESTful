# API Testing Guide - Blog REST API

## Inicio del Servidor

Para iniciar el servidor de desarrollo:

```bash
php spark serve
```

El servidor estará disponible en: `http://localhost:8080`

---

## Endpoints Disponibles

### 1. Obtener todos los posts
**GET** `/posts`

```bash
curl http://localhost:8080/posts
```

**Respuesta exitosa (200 OK):**
```json
[
    {
        "id": 1,
        "title": "My First Post",
        "content": "This is the content...",
        "category": "Development",
        "tags": "[\"php\",\"api\"]",
        "created_at": "2026-03-05 00:58:29",
        "updated_at": "2026-03-05 00:58:29"
    }
]
```

---

### 2. Obtener un post específico
**GET** `/posts/{id}`

```bash
curl http://localhost:8080/posts/1
```

**Respuesta exitosa (200 OK):**
```json
{
    "id": 1,
    "title": "My First Post",
    "content": "This is the content...",
    "category": "Development",
    "tags": "[\"php\",\"api\"]",
    "created_at": "2026-03-05 00:58:29",
    "updated_at": "2026-03-05 00:58:29"
}
```

**Respuesta error (404 Not Found):**
```json
{
    "status": 404,
    "error": "Post not found"
}
```

---

### 3. Crear un nuevo post
**POST** `/posts`

```bash
curl -X POST http://localhost:8080/posts \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Mi Primer Post en CI4",
    "content": "Este es el contenido de mi primer post.",
    "category": "Desarrollo",
    "tags": ["php", "codeigniter", "api"]
  }'
```

**Campos requeridos:**
- `title` (string, min 5 caracteres)
- `content` (string, min 10 caracteres)
- `category` (string)
- `tags` (array, opcional)

**Respuesta exitosa (201 Created):**
```json
{
    "id": 2,
    "title": "Mi Primer Post en CI4",
    "content": "Este es el contenido de mi primer post.",
    "category": "Desarrollo",
    "tags": "[\"php\",\"codeigniter\",\"api\"]",
    "created_at": "2026-03-05 00:59:00",
    "updated_at": "2026-03-05 00:59:00"
}
```

**Respuesta error (400 Bad Request):**
```json
{
    "status": 400,
    "error": {
        "title": "The title field is required.",
        "content": "The content field must be at least 10 characters in length."
    }
}
```

---

### 4. Actualizar un post
**PUT** `/posts/{id}` o **PATCH** `/posts/{id}`

```bash
curl -X PUT http://localhost:8080/posts/1 \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Título Actualizado"
  }'
```

**Campos opcionales:**
- `title` (string, min 5 caracteres si está presente)
- `content` (string, min 10 caracteres si está presente)
- `category` (string)
- `tags` (array)

**Respuesta exitosa (200 OK):**
```json
{
    "id": 1,
    "title": "Título Actualizado",
    "content": "This is the content...",
    "category": "Development",
    "tags": "[\"php\",\"api\"]",
    "created_at": "2026-03-05 00:58:29",
    "updated_at": "2026-03-05 00:59:30"
}
```

---

### 5. Eliminar un post
**DELETE** `/posts/{id}`

```bash
curl -X DELETE http://localhost:8080/posts/1
```

**Respuesta exitosa (200 OK):**
```json
{
    "message": "Post deleted successfully"
}
```

**Respuesta error (404 Not Found):**
```json
{
    "status": 404,
    "error": "Post not found"
}
```

---

### 6. Buscar posts
**GET** `/posts/search?term={palabra}`

```bash
curl "http://localhost:8080/posts/search?term=CodeIgniter"
```

**Parámetros:**
- `term` (string, requerido): término de búsqueda

Busca en los campos: `title`, `content`, `category`

**Respuesta exitosa (200 OK):**
```json
[
    {
        "id": 1,
        "title": "Post about CodeIgniter",
        "content": "This is about CodeIgniter 4...",
        "category": "Development",
        "tags": "[\"php\",\"codeigniter\"]",
        "created_at": "2026-03-05 00:58:29",
        "updated_at": "2026-03-05 00:58:29"
    }
]
```

**Respuesta error (400 Bad Request):**
```json
{
    "status": 400,
    "error": "Search term is required"
}
```

---

## Códigos de Estado HTTP

| Código | Significado | Uso |
|--------|-------------|-----|
| 200 | OK | Solicitud exitosa (GET, PUT, DELETE) |
| 201 | Created | Recurso creado exitosamente (POST) |
| 400 | Bad Request | Datos de entrada inválidos |
| 404 | Not Found | Recurso no encontrado |

---

## Testing con Postman

1. Descargar Postman: https://www.postman.com/downloads/
2. Importar colección o crear requests manualmente
3. Configurar URL base: `http://localhost:8080`
4. Para POST/PUT, establecer Header: `Content-Type: application/json`

---

## Estructura de la Base de Datos

**Tabla:** `posts`

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT | Primary key, auto increment |
| title | VARCHAR(255) | Título del post |
| content | TEXT | Contenido del post |
| category | VARCHAR(100) | Categoría del post |
| tags | TEXT | Tags en formato JSON |
| created_at | DATETIME | Fecha de creación (automático) |
| updated_at | DATETIME | Fecha de actualización (automático) |

---

## Verificación de la Base de Datos

Para ver la base de datos SQLite:

```bash
sqlite3 writable/database/blog.db
```

Comandos útiles de SQLite:
```sql
-- Ver todas las tablas
.tables

-- Ver estructura de la tabla posts
.schema posts

-- Ver todos los posts
SELECT * FROM posts;

-- Salir
.quit
```

---

## Solución de Problemas

### Error de conexión a la base de datos
Verificar que el archivo `.env` tenga la configuración correcta:
```ini
database.default.database = /ruta/absoluta/writable/database/blog.db
database.default.DBDriver = SQLite3
```

### Puerto 8080 en uso
Iniciar el servidor en otro puerto:
```bash
php spark serve --port=8081
```

### Errores de validación
Asegurarse de enviar todos los campos requeridos con los tipos de datos correctos.

---

## Próximos Pasos

- 🔐 Implementar autenticación con JWT
- 📄 Añadir paginación a los resultados
- 🔍 Mejorar filtros de búsqueda
- 📝 Documentar con Swagger/OpenAPI
- ✅ Crear tests automatizados
- 🚀 Implementar rate limiting
