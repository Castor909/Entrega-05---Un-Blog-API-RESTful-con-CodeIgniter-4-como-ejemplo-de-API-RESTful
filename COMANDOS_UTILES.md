# Guía Rápida de Comandos - Blog API

## 🚀 Comandos Iniciales

### Iniciar el servidor
```bash
php spark serve
```

### Ver rutas disponibles
```bash
php spark routes
```

### Ejecutar migraciones
```bash
php spark migrate
```

### Revertir última migración
```bash
php spark migrate:rollback
```

---

## 📡 Comandos cURL - Testing API

### 1. Obtener todos los posts
```bash
curl http://localhost:8080/posts
```

### 2. Obtener un post específico
```bash
curl http://localhost:8080/posts/1
```

### 3. Crear un nuevo post
```bash
curl -X POST http://localhost:8080/posts \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Mi Nuevo Post",
    "content": "Este es el contenido de mi post.",
    "category": "Tutorial",
    "tags": ["php", "api", "rest"]
  }'
```

### 4. Actualizar un post
```bash
curl -X PUT http://localhost:8080/posts/1 \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Título Actualizado"
  }'
```

### 5. Eliminar un post
```bash
curl -X DELETE http://localhost:8080/posts/1
```

### 6. Buscar posts
```bash
curl "http://localhost:8080/posts/search?term=CodeIgniter"
```

---

## 🗄️ Comandos SQLite

### Abrir la base de datos
```bash
sqlite3 writable/database/blog.db
```

### Comandos dentro de SQLite
```sql
-- Ver todas las tablas
.tables

-- Ver estructura de la tabla posts
.schema posts

-- Ver todos los posts
SELECT * FROM posts;

-- Ver posts de una categoría específica
SELECT * FROM posts WHERE category = 'Development';

-- Contar posts
SELECT COUNT(*) FROM posts;

-- Ver posts ordenados por fecha
SELECT id, title, created_at FROM posts ORDER BY created_at DESC;

-- Buscar posts por título
SELECT * FROM posts WHERE title LIKE '%CodeIgniter%';

-- Eliminar todos los posts (cuidado!)
DELETE FROM posts;

-- Resetear el autoincrement
DELETE FROM sqlite_sequence WHERE name='posts';

-- Salir
.quit
```

---

## 🔧 Comandos CodeIgniter Spark

### Crear nuevo controlador
```bash
php spark make:controller NombreControlador
php spark make:controller NombreControlador --restful
```

### Crear nuevo modelo
```bash
php spark make:model NombreModelo
php spark make:model NombreModelo --suffix
```

### Crear nueva migración
```bash
php spark make:migration NombreMigracion
```

### Ver estado de migraciones
```bash
php spark migrate:status
```

### Crear seeder
```bash
php spark make:seeder NombreSeeder
```

### Ejecutar seeder
```bash
php spark db:seed NombreSeeder
```

### Limpiar caché
```bash
php spark cache:clear
```

---

## 🐛 Debugging

### Ver logs de errores
```bash
tail -f writable/logs/log-*.log
```

### Ver última línea del log
```bash
tail -n 50 writable/logs/log-*.log
```

### Modo debug en .env
```ini
CI_ENVIRONMENT = development
```

---

## 📦 Comandos Composer

### Instalar dependencias
```bash
composer install
```

### Actualizar dependencias
```bash
composer update
```

### Ver dependencias instaladas
```bash
composer show
```

---

## 🧪 Testing con JSON Pretty Print

### Con jq (si está instalado)
```bash
curl http://localhost:8080/posts | jq
```

### Con Python (alternativa)
```bash
curl http://localhost:8080/posts | python -m json.tool
```

---

## 💡 Tips Útiles

### Verificar que el servidor está corriendo
```bash
curl http://localhost:8080
```

### Ver versión de PHP
```bash
php -v
```

### Ver versión de CodeIgniter
```bash
php spark --version
```

### Verificar extensiones PHP
```bash
php -m | grep -i sqlite
php -m | grep -i intl
php -m | grep -i mbstring
```

### Cambiar puerto del servidor
```bash
php spark serve --port=8081
```

---

## 🎯 Secuencia Completa de Testing

```bash
# 1. Iniciar servidor (en una terminal)
php spark serve

# 2. En otra terminal, crear posts
curl -X POST http://localhost:8080/posts \
  -H "Content-Type: application/json" \
  -d '{"title":"Post 1","content":"Contenido del post 1","category":"Tech","tags":["php"]}'

curl -X POST http://localhost:8080/posts \
  -H "Content-Type: application/json" \
  -d '{"title":"Post 2","content":"Contenido del post 2","category":"Tutorial","tags":["api"]}'

# 3. Ver todos los posts
curl http://localhost:8080/posts

# 4. Actualizar el primero
curl -X PUT http://localhost:8080/posts/1 \
  -H "Content-Type: application/json" \
  -d '{"title":"Post 1 Actualizado"}'

# 5. Buscar
curl "http://localhost:8080/posts/search?term=Tutorial"

# 6. Eliminar el segundo
curl -X DELETE http://localhost:8080/posts/2

# 7. Verificar
curl http://localhost:8080/posts
```

---

## 📚 Recursos Adicionales

- Documentación CodeIgniter 4: https://codeigniter.com/user_guide/
- API Testing con Postman: https://www.postman.com/
- SQLite Documentation: https://www.sqlite.org/docs.html

---

**Nota**: Todos estos comandos deben ejecutarse desde el directorio raíz del proyecto.
