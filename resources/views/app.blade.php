<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Pacientes</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 400px;
            width: 100%;
        }

        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .login-body {
            padding: 30px;
        }

        .dashboard-container {
            padding: 20px;
            display: none;
        }

        .dashboard-header {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .card-custom {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border: none;
            margin-bottom: 20px;
        }

        .card-custom .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 15px 20px;
            font-weight: 600;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            transition: transform 0.2s;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .table tbody tr {
            transition: background-color 0.2s;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .badge-custom {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 500;
        }
    </style>
</head>

<body>
    <!-- Login Section -->
    <div id="loginSection" class="login-container">
        <div class="login-card">
            <div class="login-header">
                <i class="bi bi-hospital fs-1 mb-3"></i>
                <h3 class="mb-0">Sistema de Salud</h3>
                <p class="mb-0 mt-2">Gestión de Pacientes</p>
            </div>
            <div class="login-body">
                <form id="loginForm">
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i> Correo Electrónico
                        </label>
                        <input type="email" class="form-control" id="email" placeholder="ejemplo@correo.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock"></i> Contraseña
                        </label>
                        <input type="password" class="form-control" id="password" placeholder="*******" required>
                    </div>
                    <button type="submit" class="btn btn-gradient w-100 py-2">
                        <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                    </button>
                </form>
                <div class="text-center mt-3">
                    <small class="text-muted">Esta es una prueba técnica. Si requiere las credenciales de acceso, por favor remitase a la documentación adjunta en el repositorio</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard Section -->
    <div id="dashboardSection" class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0"><i class="bi bi-hospital"></i> Sistema de Gestión de Pacientes</h2>
                    <p class="text-muted mb-0">Bienvenido, <span id="userName">Administrador</span></p>
                </div>
                <button class="btn btn-outline-danger" onclick="logout()">
                    <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                </button>
            </div>
        </div>

        <div class="row">
            <!-- Formulario de Registro -->
            <div class="col-lg-5">
                <div class="card card-custom">
                    <div class="card-header">
                        <i class="bi bi-person-plus"></i> Registro de Paciente
                    </div>
                    <div class="card-body">
                        <form id="pacienteForm">
                            <input type="hidden" id="pacienteId">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombre1" class="form-label">Primer Nombre *</label>
                                    <input type="text" class="form-control" id="nombre1" required>
                                    <div class="invalid-feedback">Por favor ingrese un nombre válido (solo letras).</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nombre2" class="form-label">Segundo Nombre</label>
                                    <input type="text" class="form-control" id="nombre2">
                                    <div class="invalid-feedback">Solo se permiten letras.</div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="apellido1" class="form-label">Primer Apellido *</label>
                                    <input type="text" class="form-control" id="apellido1" required>
                                    <div class="invalid-feedback">Por favor ingrese un apellido válido (solo letras).</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="apellido2" class="form-label">Segundo Apellido</label>
                                    <input type="text" class="form-control" id="apellido2">
                                    <div class="invalid-feedback">Solo se permiten letras.</div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="tipo_documento_id" class="form-label">Tipo Documento *</label>
                                    <select class="form-select" id="tipo_documento_id" required>
                                        <option value="">Seleccione...</option>
                                    </select>
                                    <div class="invalid-feedback">Seleccione un tipo de documento.</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="numero_documento" class="form-label">Número Documento *</label>
                                    <input type="text" class="form-control" id="numero_documento" required inputmode="numeric" pattern="[0-9]*">
                                    <div class="invalid-feedback">Ingrese un número de documento válido (solo dígitos).</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="genero_id" class="form-label">Género *</label>
                                <select class="form-select" id="genero_id" required>
                                    <option value="">Seleccione...</option>
                                </select>
                                <div class="invalid-feedback">Seleccione un género.</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="departamento_id" class="form-label">Departamento *</label>
                                    <select class="form-select" id="departamento_id" required>
                                        <option value="">Seleccione...</option>
                                    </select>
                                    <div class="invalid-feedback">Seleccione un departamento.</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="municipio_id" class="form-label">Municipio *</label>
                                    <select class="form-select" id="municipio_id" required disabled>
                                        <option value="">Seleccione departamento primero</option>
                                    </select>
                                    <div class="invalid-feedback">Seleccione un municipio.</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="correo" class="form-label">Correo Electrónico *</label>
                                <input type="email" class="form-control" id="correo" required>
                                <div class="invalid-feedback">Ingrese un correo electrónico válido.</div>
                            </div>

                            <div class="mb-3">
                                <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                                <input type="date" class="form-control" id="fecha_nacimiento">
                                <div class="invalid-feedback">La fecha de nacimiento no puede ser mayor a la fecha actual.</div>
                            </div>

                            <div class="mb-3">
                                <label for="foto" class="form-label">URL Foto</label>
                                <input type="url" class="form-control" id="foto"
                                    placeholder="https://ejemplo.com/foto.jpg">
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-gradient">
                                    <i class="bi bi-save"></i> Guardar Paciente
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="limpiarFormulario()">
                                    <i class="bi bi-x-circle"></i> Limpiar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabla de Pacientes -->
            <div class="col-lg-7">
                <div class="card card-custom">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-table"></i> Lista de Pacientes</span>
                        <button class="btn btn-light btn-sm" onclick="listarPacientes()">
                            <i class="bi bi-arrow-clockwise"></i> Actualizar
                        </button>
                    </div>
                    <div class="card-body">
                        <!-- Campo de búsqueda -->
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="search" 
                                       class="form-control" 
                                       id="searchInput" 
                                       placeholder="Buscar por nombre o correo...">
                                <button class="btn btn-outline-secondary" type="button" onclick="limpiarBusqueda()">
                                    <i class="bi bi-x-circle"></i> Limpiar
                                </button>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nombre Completo</th>
                                        <th>Documento</th>
                                        <th>Correo</th>
                                        <th>Ubicación</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaPacientes">
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Cargando...</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Controles de paginación -->
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="d-flex align-items-center">
                                <label for="perPageSelect" class="me-2 mb-0 text-muted">
                                    <small>Registros por página:</small>
                                </label>
                                <select id="perPageSelect" class="form-select form-select-sm" style="width: auto;">
                                    <option value="5" selected>5</option>
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                </select>
                            </div>
                            
                            <div id="paginationInfo" class="text-muted">
                                <small>Mostrando <span id="showingFrom">0</span> a <span id="showingTo">0</span> de <span id="totalRecords">0</span> registros</small>
                            </div>
                            
                            <nav aria-label="Paginación de pacientes">
                                <ul class="pagination pagination-sm mb-0" id="paginationControls">
                                    <!-- Los botones de paginación se generarán dinámicamente -->
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- App JS -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>