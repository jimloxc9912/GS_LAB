# API Client – Sistema de Gestión de Estudiantes

### Aplicación cliente que consume una API RESTful utilizando Laravel, GuzzleHTTP, TailwindCSS y SweetAlert2.

---

## Descripción General

Este proyecto es un cliente web desarrollado con Laravel, cuyo propósito es consumir una API RESTful externa creada previamente.  
El sistema ofrece una interfaz moderna y totalmente funcional para gestionar estudiantes mediante:

-   **GET** – Consultar estudiantes
-   **POST** – Crear estudiante
-   **PUT** – Actualizar completamente
-   **PATCH** – Actualizar parcialmente
-   **DELETE** – Eliminar registros

El cliente usa **GuzzleHTTP**, **TailwindCSS**, **SweetAlert2** y **Blade** para ofrecer una experiencia moderna y fluida.

---

# Arquitectura del Proyecto

```
api-client/
│
├── app/
│ ├── Http/
│ │ ├── Controllers/
│ │ │ └── StudentsController.php
│
├── resources/
│ ├── views/
│ │ ├── layouts/app.blade.php
│ │ ├── students/index.blade.php
│ │ ├── students/create.blade.php
│ │ ├── students/edit.blade.php
│
├── routes/
│ ├── web.php
│
├── public/
└── README.md
```

# Tecnologías Utilizadas

| Tecnología  | Descripción                       |
| ----------- | --------------------------------- |
| Laravel 10  | Framework principal               |
| GuzzleHTTP  | Cliente HTTP para consumir la API |
| TailwindCSS | Framework CSS moderno             |
| SweetAlert2 | Alertas y confirmaciones visuales |
| Blade       | Motor de plantillas               |
| PHP 8+      | Lenguaje principal                |

---

# Instalación y Configuración

## 1. Clonar el repositorio

```bash
git clone https://github.com/usuario/api-client.git
cd api-client
```

## 2. Instalar dependencias

```bash
composer install
```

## 3. Configurar archivo .env

```bash
API_BASE_URL=http://localhost:8001/api
```

## 4. Generar clave

```bash
php artisan key:generate
```

## 5. Ejecutar servidor

```bash
php artisan key:generate
```

# Rutas del Cliente

Estas son las rutas implementadas en la aplicación **cliente** que consume la API RESTful:

| Método | Ruta                | Descripción                   |
| ------ | ------------------- | ----------------------------- |
| GET    | /students           | Lista de estudiantes          |
| GET    | /students/create    | Formulario para crear         |
| POST   | /students           | Guarda un nuevo estudiante    |
| GET    | /students/{id}/edit | Formulario para editar        |
| PUT    | /students/{id}      | Actualiza un estudiante       |
| PATCH  | /students/{id}      | Actualización parcial (PATCH) |
| DELETE | /students/{id}      | Elimina un estudiante         |

---

# Consumo de API con Guzzle

La aplicación cliente utiliza **GuzzleHTTP** para conectarse y consumir la API externa construida previamente.

Ejemplo de consulta GET implementada en `StudentsController.php`:

```php
use GuzzleHttp\Client;

$client = new Client();

$response = $client->request('GET', env('API_URL') . '/students');

$students = json_decode($response->getBody(), true);
```

## Autor

Lisbeth Jiménez

## Licencia

Este proyecto está bajo la licencia MIT.
