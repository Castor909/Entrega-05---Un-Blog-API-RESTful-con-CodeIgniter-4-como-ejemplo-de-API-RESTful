# Blog API RESTful con CodeIgniter 4

API RESTful completa para gestionar posts de un blog, construida con CodeIgniter 4 y SQLite.

## 🚀 Características

- ✅ CRUD completo para posts (Create, Read, Update, Delete)
- ✅ Búsqueda de posts por término
- ✅ Validación de datos del lado del servidor
- ✅ Respuestas JSON estructuradas
- ✅ Códigos de estado HTTP apropiados
- ✅ Base de datos SQLite (sin necesidad de servidor)
- ✅ Timestamps automáticos
- ✅ Soporte para tags en formato JSON

## 📋 Requisitos

- PHP 8.1 o superior
- Composer
- SQLite3
- Extensiones PHP: intl, mbstring, json

## 🔧 Instalación

### 1. Clonar el repositorio
```bash
git clone <repository-url>
cd Entrega-05---Un-Blog-API-RESTful-con-CodeIgniter-4-como-ejemplo-de-API-RESTful
```

### 2. Instalar dependencias
```bash
composer install
```

### 3. Configurar el entorno
```bash
cp env .env
```

Editar el archivo `.env` con tu configuración:
```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = /ruta/absoluta/writable/database/blog.db
database.default.DBDriver = SQLite3
```

### 4. Ejecutar migraciones
```bash
php spark migrate
```

### 5. Iniciar el servidor
```bash
php spark serve
```

El servidor estará disponible en: **http://localhost:8080**

## 📚 Documentación de la API

### Endpoints Disponibles

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/posts` | Obtener todos los posts |
| GET | `/posts/{id}` | Obtener un post específico |
| POST | `/posts` | Crear un nuevo post |
| PUT | `/posts/{id}` | Actualizar un post |
| DELETE | `/posts/{id}` | Eliminar un post |
| GET | `/posts/search?term={palabra}` | Buscar posts |

Para ejemplos detallados y testing, consultar: [API_TESTING.md](API_TESTING.md)

## 🧪 Ejemplo Rápido

### Crear un post
```bash
curl -X POST http://localhost:8080/posts \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Mi Primer Post",
    "content": "Este es el contenido de mi primer post.",
    "category": "Desarrollo",
    "tags": ["php", "codeigniter", "api"]
  }'
```

### Obtener todos los posts
```bash
curl http://localhost:8080/posts
```

### Buscar posts
```bash
curl "http://localhost:8080/posts/search?term=codeigniter"
```

## 📂 Estructura del Proyecto

```
.
├── app/
│   ├── Config/
│   │   └── Routes.php          # Configuración de rutas
│   ├── Controllers/
│   │   └── Posts.php           # Controlador de la API
│   ├── Database/
│   │   └── Migrations/         # Migraciones de BD
│   └── Models/
│       └── PostModel.php       # Modelo de datos
├── writable/
│   └── database/
│       └── blog.db            # Base de datos SQLite
├── .env                        # Configuración del entorno
├── API_TESTING.md             # Guía de testing
└── DOCUMENTACION_PROYECTO.md  # Documentación completa
```

## 🛠️ Stack Tecnológico

- **Framework**: CodeIgniter 4 (v4.7.0)
- **Base de Datos**: SQLite 3
- **Lenguaje**: PHP 8.x
- **Gestor de Dependencias**: Composer

## 📖 Documentación Adicional

- [DOCUMENTACION_PROYECTO.md](DOCUMENTACION_PROYECTO.md) - Documentación completa del proyecto con explicaciones detalladas
- [API_TESTING.md](API_TESTING.md) - Guía completa de testing de la API

## 🔐 Seguridad

- Validación de datos en el servidor
- Protección contra Mass Assignment con `$allowedFields`
- Sanitización automática de entradas
- Respuestas de error apropiadas

## 🤝 Contribuir

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📝 Licencia

Este proyecto es un ejemplo educativo para aprender CodeIgniter 4 y desarrollo de APIs RESTful.

## ✨ Próximas Mejoras

- [ ] Autenticación con JWT
- [ ] Paginación de resultados
- [ ] Filtros avanzados
- [ ] Documentación con Swagger
- [ ] Tests automatizados
- [ ] Rate limiting
- [ ] Versionado de API

## 📧 Contacto

Para preguntas o sugerencias, por favor abre un issue en el repositorio.

---

**Desarrollado con ❤️ usando CodeIgniter 4**
