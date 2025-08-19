# API de Licencias de Conducir

API REST desarrollada con Slim Framework 4 para gestionar información sobre licencias de conducir y preguntas de examen.

## Características

- **Framework**: Slim 4
- **Base de datos**: Archivos JSON (para simplicidad)
- **CORS**: Habilitado para todas las rutas
- **Endpoints**: RESTful API

## Instalación

### Opción 1: Con Docker (Recomendado)

#### Prerrequisitos
- Docker
- Docker Compose

#### Pasos de instalación con Docker

1. **Construir la imagen:**
   ```bash
   ./docker.sh build
   ```

2. **Iniciar los contenedores:**
   ```bash
   ./docker.sh up
   ```

3. **Acceder a la API:**
   La API estará disponible en: `http://localhost:8080`

4. **Probar la API:**
   ```bash
   ./docker.sh test
   ```

#### Comandos útiles de Docker

```bash
./docker.sh up       # Iniciar contenedores
./docker.sh down     # Detener contenedores
./docker.sh logs     # Ver logs en tiempo real
./docker.sh restart  # Reiniciar contenedores
./docker.sh status   # Ver estado de contenedores
./docker.sh shell    # Acceder al shell del contenedor
./docker.sh clean    # Limpiar contenedores e imágenes
```

### Opción 2: Instalación Local

#### Prerrequisitos
- PHP 7.4 o superior
- Composer

#### Pasos de instalación

1. **Instalar dependencias con Composer:**
   ```bash
   composer install
   ```

2. **Iniciar el servidor de desarrollo:**
   ```bash
   composer start
   ```
   O manualmente:
   ```bash
   php -S localhost:8000 -t public
   ```

3. **Acceder a la API:**
   La API estará disponible en: `http://localhost:8000`

## Endpoints Disponibles

### 1. Información de la API
```
GET /api/info
```
Devuelve información general sobre la API y sus endpoints disponibles.

**Ejemplo de respuesta:**
```json
{
    "api": "Licencias API",
    "version": "1.0.0",
    "endpoints": {
        "GET /api/info": "Información de la API",
        "GET /api/categorias": "Obtener todas las categorías de licencias",
        "GET /api/preguntas": "Obtener 40 preguntas aleatorias"
    }
}
```

### 2. Categorías de Licencias
```
GET /api/categorias
```
Devuelve todas las categorías de licencias de conducir disponibles.

**Ejemplo de respuesta:**
```json
{
    "status": "success",
    "data": [
        {
            "id": 1,
            "categoria": "A1",
            "descripcion": "Motocicletas hasta 125cc y 11kW",
            "edad_minima": 16,
            "vigencia_años": 5
        },
        {
            "id": 2,
            "categoria": "A2",
            "descripcion": "Motocicletas hasta 35kW",
            "edad_minima": 18,
            "vigencia_años": 5
        }
    ],
    "total": 13
}
```

### 3. Preguntas Aleatorias
```
GET /api/preguntas
```
Devuelve 40 preguntas aleatorias para el examen de conducir.

**Ejemplo de respuesta:**
```json
{
    "status": "success",
    "data": [
        {
            "id": 15,
            "pregunta": "¿Qué significa un semáforo en amarillo?",
            "opciones": ["Acelerar", "Prepararse para parar", "Girar a la derecha", "Continuar"],
            "respuesta_correcta": 1,
            "categoria": "B",
            "dificultad": "facil"
        }
    ],
    "total": 40,
    "total_available": 60
}
```

## Estructura del Proyecto

```
licencias_api/
├── composer.json           # Configuración de dependencias
├── Dockerfile             # Configuración de Docker
├── docker-compose.yml     # Orquestación de contenedores
├── docker.sh              # Script de utilidades Docker
├── .dockerignore          # Archivos ignorados por Docker
├── public/
│   └── index.php          # Punto de entrada de la API
├── data/
│   ├── categorias.json    # Datos de categorías de licencias
│   └── preguntas.json     # Banco de preguntas
└── README.md              # Este archivo
```

## Datos Incluidos

### Categorías de Licencias
El archivo `data/categorias.json` contiene 13 categorías de licencias:
- A1, A2, A (Motocicletas)
- B, BE (Automóviles)
- C, C1, CE, C1E (Vehículos de carga)
- D, D1, DE, D1E (Vehículos de pasajeros)

### Preguntas de Examen
El archivo `data/preguntas.json` contiene 60 preguntas con:
- Pregunta y opciones múltiples
- Respuesta correcta
- Categoría de licencia
- Nivel de dificultad

## Configuración CORS

La API incluye middleware CORS que permite:
- Origen: `*` (cualquier dominio)
- Métodos: `GET, POST, PUT, DELETE, PATCH, OPTIONS`
- Headers: `X-Requested-With, Content-Type, Accept, Origin, Authorization`

## Manejo de Errores

La API incluye manejo de errores para:
- Archivos JSON no encontrados
- Datos insuficientes
- Errores del servidor

## Desarrollo

### Con Docker
1. Modificar archivos de código
2. Los cambios se reflejan automáticamente (volúmenes montados)
3. Para cambios en dependencias: `./docker.sh build` y `./docker.sh up`

### Local
Para modificar los datos:
1. Edita los archivos en la carpeta `data/`
2. Los cambios se reflejan inmediatamente (no requiere reinicio)

## Docker

### Servicios incluidos
- **licencias-api**: API principal con PHP 8.1 y Apache
- **mysql**: Base de datos MySQL (comentado, para futuras mejoras)
- **phpmyadmin**: Interfaz web para MySQL (comentado)

### Configuración
- **Puerto API**: 8080 (http://localhost:8080)
- **Puerto MySQL**: 3306 (si se habilita)
- **Puerto phpMyAdmin**: 8081 (si se habilita)

### Volúmenes
- `./data` → `/var/www/html/data` (datos JSON)
- `./public` → `/var/www/html/public` (código PHP)

## Monitoreo y Logs

### Ver logs en tiempo real
```bash
./docker.sh logs
```

### Acceder al contenedor
```bash
./docker.sh shell
```

### Verificar estado
```bash
./docker.sh status
```

## Extensiones Futuras

Esta API puede extenderse fácilmente para incluir:
- Base de datos real (MySQL, PostgreSQL)
- Autenticación JWT
- Más endpoints (filtros, búsquedas)
- Validación de datos
- Logging
- Tests unitarios
