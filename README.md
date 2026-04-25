[![Review Assignment Due Date](https://classroom.github.com/assets/deadline-readme-button-22041afd0340ce965d47ae6ef1cefeee28c7c493a6346c4f15d667ab976d596c.svg)](https://classroom.github.com/a/12oeVzO2)

# Twitch Analytics API

Este proyecto consiste en el desarrollo de una API propia desarrollada en PHP (Lumen) que actúa como un proxy entre el cliente final y la API oficial de Twitch (Helix).

---

## URL de Despliegue

La API está desplegada y es accesible públicamente en:
**[https://twitchanalytics2526.alwaysdata.net/](https://twitchanalytics2526.alwaysdata.net/)**

---

## Arquitectura del Sistema

Se ha implementado una Arquitectura Hexagonal para separar la lógica de negocio con los servicios externos. El código se organiza en las siguientes capas:

### 1. Dominio
Contiene las entidades del negocio y las interfaces de los repositorios. Es el núcleo de la aplicación y no depende de ningún framework ni librería externa.

### 2. Aplicación
Implementa los Casos de Uso a través de servicios. Aquí reside la lógica para transformar los datos de Twitch y realizar cálculos como las medias de espectadores, detección de top streamers, etc.

### 3. Infraestructura
Incluye las implementaciones técnicas concretas:
* **Persistencia de datos:** Uso de migraciones y la base de datos para el almacenamiento de usuarios.
* **Comunicación Externa:** `TwitchRepositoryAPI` utiliza el cliente HTTP de Laravel para consumir los servicios de Twitch.
* **Entrada HTTP:** Controladores de Lumen que gestionan las peticiones y validadores que aseguran la integridad de los datos de entrada manejando excepciones personalizadas.

---

## Seguridad y Autenticación

* **Registro:** Los usuarios obtienen una `api_key` única al registrarse de forma segura.
* **Autenticación JWT:** Se utiliza un sistema de JSON Web Tokens (JWT) válidos por 3 días para acceder a los endpoints protegidos.
* **Middleware:** Todas las rutas de analítica están protegidas por un `JwtMiddleware` que valida el token `Bearer` en la cabecera `Authorization`.

---

## Endpoints Disponibles

*Todas las respuestas utilizan el header `Content-Type: application/json`.*

### 1. Registro de Usuario
* **Ruta:** `POST /register`
* **Propósito:** Crea un nuevo usuario y devuelve su `api_key`.
* **Cuerpo (JSON):**
  ```json
  {
    "email": "usuario@ejemplo.com"
  }
  ```
* **Respuestas:**
    * `201 Created`: Usuario registrado con éxito. Devuelve el `email` y la `api_key`.
    * `400 Bad Request`: El parámetro `email` no es válido o está ausente.
    * `409 Conflict`: El email ya existe en el sistema.
    * `500 Internal Server Error`: Error de infraestructura.

### 2. Obtención de Token de Acceso
* **Ruta:** `POST /token`
* **Propósito:** Login mediante `email` y `api_key` para obtener un JWT.
* **Cuerpo (JSON):**
  ```json
  {
    "email": "usuario@ejemplo.com",
    "api_key": "api_key_usuario"
  }
  ```
* **Respuestas:**
    * `200 OK`: Devuelve el `token` y su tiempo de vida (`expires_in`).
    * `400 Bad Request`: Faltan parámetros obligatorios.
    * `401 Unauthorized`: Credenciales incorrectas.

### 3. Buscador de Categorías
* **Ruta:** `GET /analytics/search?query={nombre}`
* **Cabecera Obligatoria:** `Authorization: Bearer {jwt_token}`
* **Lógica:** Busca juegos en Twitch y formatea dinámicamente las URLs de las imágenes a un tamaño fijo de **285x380**.
* **Respuestas:**
    * `200 OK`: Búsqueda realizada con éxito (devuelve `[]` si no hay resultados).
    * `400 Bad Request`: Parámetro `query` ausente o inválido.
    * `401 Unauthorized`: Token de acceso ausente, caducado o inválido.

### 4. Top Juegos con Estadísticas
* **Ruta:** `GET /analytics/games?limit={1-3}`
* **Cabecera Obligatoria:** `Authorization: Bearer {jwt_token}`
* **Lógica Avanzada:** Obtiene los juegos más populares y realiza cálculos sobre los streams activos para obtener:
    * `total_streams`: Cantidad de transmisiones en vivo.
    * `total_viewers`: Suma total de espectadores.
    * `average_viewers`: Media de espectadores por stream.
    * `top_streamer`: Información del streamer con más audiencia.
* **Formato de Respuesta (Éxito):**
  ```json
  [
      {
          "id": "509658",
          "name": "Just Chatting",
          "box_art_url": "https://static-cdn.jtvnw.net/ttv-boxart/509658-285x380.jpg",
          "total_streams": 45,
          "total_viewers": 185000,
          "average_viewers": 4111,
          "top_streamer": {
              "user_id": "141981764",
              "user_name": "TwitchDev",
              "viewer_count": 45000
          }
      }
  ]
  ```

---

## Instalación y Configuración Local

1. **Clonar el repositorio:**
   ```bash
   git clone [URL-del-repo]
   ```
2. **Instalar dependencias:**
   ```bash
   composer install
   ```
3. **Configurar el entorno:**
    * Copia el archivo `.env.example` y renómbralo a `.env`.
    * Configura tu conexión a la base de datos (`DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
    * Define una `JWT_SECRET` segura para la firma de tokens.
    * Añade tus credenciales de Twitch (`TWITCH_CLIENT_ID`, `TWITCH_CLIENT_SECRET`).
4. **Ejecutar migraciones:**
   ```bash
   php artisan migrate
   ```
5. **Levantar servidor:**
   ```bash
   php -S localhost:8000 -t public
   ```

---

## Docker y Testing automatizado

El proyecto incluye soporte para Docker y una suite de pruebas End-to-End en Postman (`tests/postman/`), así como tests unitarios/integración en PHPUnit.

```bash
# Construir la imagen
docker build -t twitch-analytics-720 .

# Ejecutar contenedor (Linux)
docker run -it -v "$(pwd)":/app twitch-analytics-720 bash

# Ejecutar contenedor (Windows)
docker run -it -v "${PWD}:/app" twitch-analytics-720 bash

# Ejecutar tests (PHPUnit) dentro del contenedor
vendor/bin/phpunit
```

### Cobertura de tests
Se utiliza una extensión para comprobar la cobertura de los tests dentro del contenedor Docker.

```bash
# Instalar la extensión para el PHP de la imagen oficial
pecl install pcov

# Activarla en el PHP del contenedor
echo "extension=pcov.so" > /usr/local/etc/php/conf.d/pcov.ini

# Crear report en carpeta coverage-report
php -d pcov.enabled=1 -d pcov.directory=. vendor/bin/phpunit --coverage-html coverage-report

# Abrir coverage-report/index.html
```
