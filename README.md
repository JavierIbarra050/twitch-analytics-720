[![Review Assignment Due Date](https://classroom.github.com/assets/deadline-readme-button-22041afd0340ce965d47ae6ef1cefeee28c7c493a6346c4f15d667ab976d596c.svg)](https://classroom.github.com/a/12oeVzO2)

---
# Twitch Analytics API 
Este proyecto es una API desarrollada en php que permite la gestión de usuarios y la consulta de categorías de la plataforma Twitch.
Gestiona sus propios usuarios y conecta con la API oficial de Twitch.

---

## URL de Despliegue
La API está desplegada y es accesible públicamente en:
"https://twitchanalytics2526.alwaysdata.net/"

---

## Estructura del proyecto
|  Nombre |Descripcion|
| --------| ----------- |
|index.php | Programa principal. Gestiona las peticiones GET/POST y valida los parámetros. |
|db.php    | Realiza la conexión a la base de datos MySQL. |
| user_dao.php | Parte que se encarga de guardar a los usuarios y manejar su acceso (registro y token).|
|twitch_service.php|Gestiona la comunicación con la API de Twitch.|
|composer.json|Define las dependencias de extensiones de PHP.|

---

## Endpoints Disponibles

### 1. Registro de Usuario
* **Ruta:** `POST /register`
* **Cuerpo (JSON):**
    ```json
    {
      "email": "usuario@ejemplo.com"
    }
    ```
* **Descripción:** Válida el formato del email, genera una `api_key` única y registra al nuevo usuario en la base de datos.
* **Respuestas:**
    * `201 Created`: Usuario registrado con éxito. Devuelve el `email` y la `api_key`.
    * `400 Bad Request`: El parámetro `email` no es válido o está ausente.
    * `409 Conflict`: El email ya existe en el sistema.
    * `500 Internal Server Error`: Error de infraestructura.

---

### 2. Obtención de Token de Acceso
* **Ruta:** `POST /token`
* **Cuerpo (JSON):**
    ```json
    {
      "email": "usuario@ejemplo.com",
      "api_key": "tu_api_key_aqui"
    }
    ```
* **Descripción:** Autentica al usuario mediante sus credenciales. Si la validación es exitosa, genera un token de sesión con una validez de **3 días**.
* **Respuestas:**
    * `200 OK`: Devuelve el `access_token` y la fecha de expiración.
    * `401 Unauthorized`: Credenciales (email o api_key) incorrectas.
    * `400 Bad Request`: Faltan parámetros obligatorios en la petición.

---

### 3. Buscador de Categorías
* **Ruta:** `GET /analytics/search?query={nombre}`
* **Cabecera Obligatoria:** `Authorization: Bearer {access_token}`
* **Descripción:** Conecta con la API oficial de Twitch para buscar categorías. Filtra la respuesta para el cliente final.
* **Formato de Respuesta:**
    ```json
    [
      {
        "id": "12345",
        "name": "Nombre de la Categoría",
        "box_art_url": "[https://static-cdn.jtvnw.net/](https://static-cdn.jtvnw.net/)..."
      }
    ]
    ```
* **Respuestas:**
    * `200 OK`: Búsqueda realizada con éxito.
    * `401 Unauthorized`: Token de acceso ausente, caducado o inválido.
    * `404 Not Found`: No se encontraron resultados para la búsqueda.

---

### 4. Buscador de Juegos (Twitch API)
* **Ruta:** `GET /analytics/games?name={nombre_del_juego}`
* **Cabecera Obligatoria:** `Authorization: Bearer {access_token}`
* **Descripción:** Consulta la base de datos de Twitch para obtener información detallada de un juego específico. Este endpoint realiza una doble verificación: primero válida el token de sesión del usuario y luego actúa como puente con los servicios de Twitch.

#### Formato de Respuesta (Éxito)
```json
[
    {
        "id": "33214",
        "name": "Fortnite",
        "box_art_url": "[https://static-cdn.jtvnw.net/ttv-boxart/33214-144x192.jpg](https://static-cdn.jtvnw.net/ttv-boxart/33214-144x192.jpg)"
    }
]
```

---


## Base de datos
El sistema requiere dos tablas principales:
1. **usuarios:** Almacena el email, la api_key y el token de sesión del usuario final.
2. **admin:** Almacena el token de acceso de la App de Twitch para evitar que el usuario lo pida todo el rato.

---

## Algunas Decisiones Técnicas
+ **Estilo de código:** Uso de camelCase para variables y funciones.
+ **Manejo de Errores:** Las respuestas siempre se devuelven en formato JSON con su código correspondiente (200, 201, 400, 401, 500).
+ **Guardar el token:** Se guarda el token de Twitch con su fecha de caducidad para no estar solicitándolo todo el tiempo.
+ **Seguridad:** Uso de mysqli_prepare y bind_param para prevenir Inyección SQL.

---

## Instalación y Uso
Para ejecutar este proyecto localmente:
1. **Clonar el repositorio:** "git clone [URL-del-repo]"
2. **Dependencias:** Ejecutar "composer install" para instalar los conectores de base de datos.
3. **Servidor:** Utilizar XAMPP o el comando "php -S localhost:8000" en la raíz del proyecto.
4. **Base de Datos:** Configurar las credenciales en "db.php" y crear las tablas "usuarios" y "admin".

---

## Ejecución con docker
```bash
# Construir la imagen
docker build -t twitch-analytics-720 .

# Linux
docker run -it -v "$(pwd)":/app twitch-analytics-720 bash

# Windows
docker run -it -v "${PWD}:/app" twitch-analytics-720 bash


# Ejecutar los tests dentro del contenedor
vendor/bin/phpunit
```
## Cobertura de tests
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
