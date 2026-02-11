[![Review Assignment Due Date](https://classroom.github.com/assets/deadline-readme-button-22041afd0340ce965d47ae6ef1cefeee28c7c493a6346c4f15d667ab976d596c.svg)](https://classroom.github.com/a/12oeVzO2)

---
# Twitch Analytics API 
Este proyecto es una API desarrollada en php que permite la gestión de usuarios y la consulta de categorías de la plataforma Twitch.
Gestiona sus propios usuarios y conecta con la API oficial de Twitch.

## URL de Despliegue
La API está desplegada y es accesible públicamente en:
"https://twitchanalytics2526.alwaysdata.net/"

## Estructura del proyecto
|  Nombre |Descripcion|
| --------| ----------- |
|index.php | Programa principal. Gestiona las peticiones GET/POST y valida los parámetros. |
|db.php    | Realiza la conexión a la base de datos MySQL. |
| user_dao.php | Parte que se encarga de guardar a los usuarios y manejar su acceso (registro y token).|
|twitch_service.php|Gestiona la comunicación con la API de Twitch.|
|composer.json|Define las dependencias de extensiones de PHP.|


## Endpoints disponibles
+ Registro de usuario
  - **Ruta:** POST /register
  - **Tipo(JSON):** {"email": "usuario@ejemplo.com"}
  - **Descripción:** Crea un nuevo usuario y devuelve una api_key única.

+ Obtención de tocken de acceso
  - **Ruta:** POST /token
  - **Tipo(JSON):** {"email": "...", "api_key": "..."}
  - **Descripción** Valida las credenciales y genera un token de sesión válido por 3 días.

+ Buscador de categorias
  - **Ruta:** GET /analytics/search?query={nombre}
  - **Descripción:** Busca categorías en Twitch. Devuelve ID, Nombre y URL de imagen optimizada.

## Base de datos
El sistema requiere dos tablas principales:
1. **usuarios:** Almacena el email, la api_key y el token de sesión del usuario final.
2. **admin:** Almacena el token de acceso de la App de Twitch. Su función es optimizar el uso del token que proporciona Twitch. Al durar 4 horas, se usa el mayor número de veces hasta que caduque.

## Algunas Decisiones Técnicas
+ **Estilo de código:** Uso de camelCase para variables y funciones.
+ **Manejo de Errores:** Las respuestas siempre se devuelven en formato JSON con su código correspondiente (200, 201, 400, 401, 500).
+ **Guardar el token:** Se guarda el token de Twitch con su fecha de caducidad para no estar solicitándolo todo el tiempo.
+ **Seguridad:** Uso de mysqli_prepare y bind_param para prevenir Inyección SQL.
+ **Arquitectura** Se ha llevado a cabo el proyecto usando el Principio de Responsabilidad Única para mejorar el entendimiento y la estructura del código.

## Instalación y Uso
Para ejecutar este proyecto localmente:
1. **Clonar el repositorio:** "git clone [URL-del-repo]"
2. **Dependencias:** Ejecutar "composer install" para instalar los conectores de base de datos.
3. **Servidor:** Utilizar el comando "php -S localhost:8000" en la raíz del proyecto.
4. **Base de Datos:** Realizar de manera ordenada el **Endpoint 1** (register) y el **Endpoint 2** (token) para así poder acceder al resto de funcionalidades (**Endpoint 3** y **Endpoint 4**)


## Requisitos de Instalación
Para ejecutar este proyecto en un entorno local, hay que cumplir con lo siguiente:
1. **PHP:** Ejecutar en la raíz del proyecto el comando "php -S localhost:8000"
