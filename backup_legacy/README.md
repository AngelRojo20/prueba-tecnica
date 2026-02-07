# Prueba Técnica - CRUD Pacientes

## Instrucciones de Instalación y Ejecución

Este proyecto utiliza Docker para garantizar un entorno reproducible.

### Prerrequisitos

- Docker Desktop instalado y en ejecución.

### Pasos para iniciar el entorno

1.  **Construir y levantar los contenedores**:
    Ejecute el siguiente comando en la raíz del proyecto:

    ```bash
    docker-compose up -d --build
    ```

2.  **Verificar la instalación**:
    - Frontend: Abra su navegador en [http://localhost:8080/public/index.html](http://localhost:8080/public/index.html).
    - Backend API: Verifique la conexión a base de datos en [http://localhost:8080/api/index.php](http://localhost:8080/api/index.php).
    - Base de Datos: El servicio MySQL está expuesto en el puerto `3306`.
      - Usuario: `user`
      - Contraseña: `password`
      - Base de Datos: `salud_db`
      - Root Password: `root`

### Estructura del Proyecto

- `/api`: Contiene la lógica del Backend (Controladores, Modelos, Configuración).
- `/public`: Contiene el Frontend (HTML, CSS, JS).
- `/docker`: Archivos de configuración de Docker (Dockerfile, init.sql).
- `docker-compose.yml`: Orquestación de servicios.

### Notas de Desarrollo

- La base de datos se inicializa automáticamente con datos de prueba (seeders) al levantar el contenedor por primera vez.
- El usuario administrador inicial es: `admin` / `1234567890`.

---

Autor: Candidato
Fecha: 07/02/2026
