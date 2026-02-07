# Sistema de Gestión de Pacientes - Prueba Técnica

Este proyecto es una solución robusta para la gestión de pacientes, implementada con una arquitectura moderna basada en contenedores y microservicios simulados a través de Docker.

## 🚀 Acceso a la Aplicación

**URL Frontend:** http://localhost:8080

### Credenciales de Acceso

- **Email:** admin@salud.com
- **Contraseña:** 1234567890

---

## 🏛️ Decisiones de Arquitectura

Para garantizar escalabilidad, mantenibilidad y robustez, se han tomado las siguientes decisiones técnicas:

### 1. Orquestación con Docker Compose

Se utiliza **Docker Compose** para orquestar los servicios de la aplicación (App + Database). Esto garantiza un entorno de desarrollo reproducible e idéntico al de producción, eliminando los problemas de "en mi máquina funciona".

- **Contenedor App:** PHP 8.4 + Apache.
- **Contenedor DB:** MySQL 8.0.

### 2. Backend Robusto con Laravel

El núcleo del sistema está construido sobre **Laravel** (compatible con v11/12), aprovechando su potente contenedor de inyección de dependencias, sistema de enrutamiento y middleware de seguridad.

### 3. Patrón Repositorio y PDO Nativo

Cumpliendo estrictamente con el requerimiento técnico, se ha implementado una capa de acceso a datos híbrida:

- **Eloquent ORM:** Para operaciones estándar y aprovechar las relaciones de Laravel.
- **PDO Nativo:** Se ha implementado un patrón de repositorio específico para consultas de alto rendimiento y reportes, desacoplando la persistencia y demostrando dominio de SQL puro.

---

## �️ Guía de Puesta en Marcha

Sigue estos pasos para desplegar la aplicación desde cero:

### 1. Construir y Levantar Contenedores

```bash
docker-compose build
docker-compose up -d
```

### 2. Instalar Dependencias

```bash
docker-compose exec app composer install
```

### 3. Configurar Permisos (CRÍTICO)

Es fundamental otorgar permisos de escritura a las carpetas de almacenamiento y caché:

```bash
docker-compose exec app chmod -R 777 storage bootstrap/cache
```

### 4. Ejecutar Migraciones y Seeders

Este comando creará las tablas y poblará la base de datos con usuarios, departamentos, municipios y pacientes de prueba.

```bash
docker-compose exec app php artisan migrate:fresh --seed
```

### 5. Verificar Instalación

Accede a http://localhost:8080 e inicia sesión con las credenciales proporcionadas.

---

## 📡 Contrato de la API

La API RESTful expone los siguientes endpoints para la gestión de recursos de pacientes:

| Método     | Endpoint              | Descripción                    | Parámetros / Body                                        |
| :--------- | :-------------------- | :----------------------------- | :------------------------------------------------------- |
| **GET**    | `/api/pacientes`      | Listado paginado y filtrado    | `page` (int), `per_page` (5/10/25/50), `search` (string) |
| **GET**    | `/api/pacientes/{id}` | Obtener un paciente específico | ID del paciente                                          |
| **POST**   | `/api/pacientes`      | Registrar nuevo paciente       | JSON con datos del paciente (validados)                  |
| **PATCH**  | `/api/pacientes/{id}` | Actualización parcial          | JSON con campos a modificar                              |
| **DELETE** | `/api/pacientes/{id}` | Eliminación de registro        | ID del paciente                                          |

---

## 🔄 Diagrama de Flujo Arquitectónico

El siguiente diagrama ilustra el recorrido de una petición desde el cliente hasta la persistencia de datos:

```mermaid
graph TD
    A["Cliente (Frontend JS)"] -->|"Fetch API (JSON)"| B("Route /api/pacientes")
    B -->|"Middleware"| C{"Sanctum Auth"}
    C -->|"Token Inválido"| D["401 Unauthorized"]
    C -->|"Token Válido"| E["PatientController"]
    E -->|"Validación"| F{"¿Request Valido?"}
    F -->|"No"| G["422 Unprocessable Entity"]
    F -->|"Si"| H["Repositorio / Eloquent"]
    H -->|"Query/Command"| I[("MySQL Database")]
    I -->|"Result"| H
    H -->|"Model/Collection"| E
    E -->|"JSON Response"| A
```

---

## ✨ Funcionalidades Avanzadas

### 🔍 Búsqueda en Tiempo Real

El sistema incluye un buscador inteligente que filtra por **nombre, apellido o correo electrónico**. La búsqueda mantiene el estado incluso al navegar entre páginas.

### � Paginación Dinámica

El usuario tiene control total sobre la cantidad de información visible, pudiendo seleccionar entre **5, 10, 25 o 50 registros por página**. La paginación es asíncrona y no recarga el sitio completo.

### 🛡️ Validaciones de Integridad

- **Frontend Security:**
    - Bloqueo de números y símbolos en campos de nombre.
    - Bloqueo de letras en campos numéricos.
    - **Validación Temporal:** Imposibilidad de seleccionar o enviar una fecha de nacimiento futura.
- **Backend Security:** Validaciones robustas en servidor (Unique, Exists, Required) con mensajes en español.

---

## 📊 Estructura de la Base de Datos

- `users`: Usuarios del sistema (Autenticación).
- `pacientes`: Información central con claves foráneas.
- `departamentos`: Catálogo geográfico (Padre).
- `municipios`: Catálogo geográfico (Hijo - Dependiente).
- `tipos_documento`: Catálogo de documentos.
- `genero`: Catálogo de géneros.

## 🧪 Ejecutar Tests

El proyecto incluye una suite de pruebas automatizadas con PHPUnit configurado para usar SQLite en memoria.

```bash
docker-compose exec app php artisan test
```

## � Comandos Útiles Adicionales

**Reiniciar base de datos:**

```bash
docker-compose exec app php artisan migrate:fresh --seed
```

**Limpiar caché de configuración:**

```bash
docker-compose exec app php artisan config:clear
```

---

**Desarrollado para prueba técnica - Sistema de Gestión de Pacientes**
