const API_URL = "http://localhost:8080/api";
let token = null;
let catalogos = {
    departamentos: [],
    municipios: [],
    tiposDocumento: [],
    generos: [],
};

let currentPage = 1;
let perPage = 5;
let searchTerm = "";

/**
 * Manejo de Inicio de Sesión
 */
document.getElementById("loginForm").addEventListener("submit", async (e) => {
    e.preventDefault();

    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;

    try {
        const response = await fetch(`${API_URL}/login`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
            },
            body: JSON.stringify({ email, password }),
        });

        let data;
        try {
            data = await response.json();
        } catch (parseError) {
            console.error("Error parseando JSON:", parseError);
            throw new Error("Respuesta inválida del servidor");
        }

        if (response.ok) {
            if (!data.token && !data.access_token) {
                throw new Error("No se recibió el token de autenticación");
            }

            token = data.token || data.access_token;
            document.getElementById("userName").textContent = data.user.name;

            document.getElementById("loginSection").style.display = "none";
            document.getElementById("dashboardSection").style.display = "block";

            await cargarCatalogos();
            await listarPacientes();

            Swal.fire({
                icon: "success",
                title: "¡Bienvenido!",
                text: `Sesión iniciada como ${data.user.name}`,
                timer: 2000,
                showConfirmButton: false,
            });
        } else {
            let errorMessage = "Error al iniciar sesión";

            if (data.message) {
                errorMessage = data.message;
            } else if (data.errors) {
                const errores = Object.values(data.errors).flat();
                errorMessage = errores.join("\n");
            } else if (data.error) {
                errorMessage = data.error;
            }

            Swal.fire({
                icon: "error",
                title: "Error de autenticación",
                text: errorMessage,
                confirmButtonColor: "#667eea",
            });
        }
    } catch (error) {
        console.error("Error en login:", error);
        Swal.fire({
            icon: "error",
            title: "Error de conexión",
            text: error.message || "No se pudo conectar con el servidor.",
            confirmButtonColor: "#667eea",
        });
    }
});

// Cierre de sesión
function logout() {
    Swal.fire({
        title: "¿Cerrar sesión?",
        text: "¿Estás seguro de que deseas salir?",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#667eea",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, salir",
        cancelButtonText: "Cancelar",
    }).then((result) => {
        if (result.isConfirmed) {
            token = null;
            document.getElementById("loginSection").style.display = "flex";
            document.getElementById("dashboardSection").style.display = "none";
            document.getElementById("loginForm").reset();
            limpiarFormulario();
        }
    });
}

/**
 * Recupera y almacena los catálogos para los selectores.
 */
async function cargarCatalogos() {
    try {
        const headers = {
            Authorization: `Bearer ${token}`,
            Accept: "application/json",
        };

        const [deptosRes, municRes, tiposRes, generosRes] = await Promise.all([
            fetch(`${API_URL}/departamentos`, { headers }),
            fetch(`${API_URL}/municipios`, { headers }),
            fetch(`${API_URL}/tipos-documento`, { headers }),
            fetch(`${API_URL}/generos`, { headers })
        ]);

        const deptosData = await deptosRes.json();
        const municData = await municRes.json();
        const tiposData = await tiposRes.json();
        const generosData = await generosRes.json();

        catalogos.departamentos = deptosData.data || [];
        catalogos.municipios = municData.data || [];
        catalogos.tiposDocumento = tiposData.data || [];
        catalogos.generos = generosData.data || [];

        llenarSelectores();
    } catch (error) {
        console.error("Error cargando catálogos:", error);
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "No se pudieron cargar los catálogos",
        });
    }
}

function llenarSelectores() {
    const selectDepartamento = document.getElementById("departamento_id");
    const selectTipoDoc = document.getElementById("tipo_documento_id");
    const selectGenero = document.getElementById("genero_id");

    const populateSelect = (select, items) => {
        select.innerHTML = '<option value="">Seleccione...</option>';
        items.forEach((item) => {
            const option = document.createElement("option");
            option.value = item.id;
            option.textContent = item.nombre;
            select.appendChild(option);
        });
    };

    populateSelect(selectDepartamento, catalogos.departamentos);
    populateSelect(selectTipoDoc, catalogos.tiposDocumento);
    populateSelect(selectGenero, catalogos.generos);
}

// Carga dinámica de municipios según el departamento seleccionado
document
    .getElementById("departamento_id")
    .addEventListener("change", function () {
        const departamentoId = parseInt(this.value);
        const selectMunicipio = document.getElementById("municipio_id");

        if (departamentoId) {
            const municipiosFiltrados = catalogos.municipios.filter(
                (m) => m.departamento_id === departamentoId,
            );

            selectMunicipio.innerHTML =
                '<option value="">Seleccione...</option>';
            municipiosFiltrados.forEach((mun) => {
                const option = document.createElement("option");
                option.value = mun.id;
                option.textContent = mun.nombre;
                selectMunicipio.appendChild(option);
            });

            selectMunicipio.disabled = false;
        } else {
            selectMunicipio.innerHTML =
                '<option value="">Seleccione departamento primero</option>';
            selectMunicipio.disabled = true;
        }
    });

// ==================== GESTIÓN DE PACIENTES ====================

/**
 * Lista los pacientes con soporte para paginación y búsqueda.
 */
async function listarPacientes(page = 1) {
    try {
        currentPage = page;
        
        let url = `${API_URL}/pacientes?page=${currentPage}&per_page=${perPage}`;
        
        if (searchTerm && searchTerm.trim() !== "") {
            url += `&search=${encodeURIComponent(searchTerm.trim())}`;
        }
        
        const response = await fetch(url, {
            headers: {
                Authorization: `Bearer ${token}`,
                Accept: "application/json",
            },
        });

        const data = await response.json();

        if (response.ok) {
            const tbody = document.getElementById("tablaPacientes");
            tbody.innerHTML = "";

            if (data.data && data.data.length > 0) {
                data.data.forEach((paciente) => {
                    const nombreCompleto =
                        `${paciente.nombre1} ${paciente.nombre2 || ""} ${paciente.apellido1} ${paciente.apellido2 || ""}`.trim();
                    const departamento = catalogos.departamentos.find(
                        (d) => d.id === paciente.departamento_id,
                    );
                    const municipio = catalogos.municipios.find(
                        (m) => m.id === paciente.municipio_id,
                    );

                    const tr = document.createElement("tr");
                    tr.innerHTML = `
                        <td><strong>${nombreCompleto}</strong></td>
                        <td>${paciente.numero_documento}</td>
                        <td><small>${paciente.correo}</small></td>
                        <td>
                            <small>
                                <i class="bi bi-geo-alt"></i> ${departamento?.nombre || "N/A"}<br>
                                ${municipio?.nombre || "N/A"}
                            </small>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1" onclick="editarPaciente(${paciente.id})" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="eliminarPaciente(${paciente.id})" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
                
                if (data.pagination) {
                    actualizarPaginacion(data.pagination);
                }
            } else {
                const mensaje = searchTerm && searchTerm.trim() !== ""
                    ? `No se encontraron pacientes que coincidan con la búsqueda: "<strong>${searchTerm}</strong>"`
                    : "No hay pacientes registrados";
                
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            <i class="bi bi-inbox fs-1"></i><br>
                            ${mensaje}
                        </td>
                    </tr>
                `;
                
                document.getElementById("paginationControls").innerHTML = "";
                document.getElementById("showingFrom").textContent = "0";
                document.getElementById("showingTo").textContent = "0";
                document.getElementById("totalRecords").textContent = "0";
            }
        }
    } catch (error) {
        console.error("Error listando pacientes:", error);
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "No se pudo cargar la lista de pacientes",
        });
    }
}

// Actualizar controles de paginación
function actualizarPaginacion(pagination) {
    document.getElementById("showingFrom").textContent = pagination.from || 0;
    document.getElementById("showingTo").textContent = pagination.to || 0;
    document.getElementById("totalRecords").textContent = pagination.total || 0;
    
    const paginationControls = document.getElementById("paginationControls");
    paginationControls.innerHTML = "";
    
    const prevLi = document.createElement("li");
    prevLi.className = `page-item ${pagination.current_page === 1 ? "disabled" : ""}`;
    prevLi.innerHTML = `
        <a class="page-link" href="#" onclick="listarPacientes(${pagination.current_page - 1}); return false;">
            <i class="bi bi-chevron-left"></i>
        </a>
    `;
    paginationControls.appendChild(prevLi);
    
    // Botones de páginas
    for (let i = 1; i <= pagination.last_page; i++) {
        if (
            i === 1 || 
            i === pagination.last_page || 
            (i >= pagination.current_page - 2 && i <= pagination.current_page + 2)
        ) {
            const pageLi = document.createElement("li");
            pageLi.className = `page-item ${i === pagination.current_page ? "active" : ""}`;
            pageLi.innerHTML = `
                <a class="page-link" href="#" onclick="listarPacientes(${i}); return false;">${i}</a>
            `;
            paginationControls.appendChild(pageLi);
        } else if (
            i === pagination.current_page - 3 || 
            i === pagination.current_page + 3
        ) {
            const dotsLi = document.createElement("li");
            dotsLi.className = "page-item disabled";
            dotsLi.innerHTML = `<span class="page-link">...</span>`;
            paginationControls.appendChild(dotsLi);
        }
    }
    
    const nextLi = document.createElement("li");
    nextLi.className = `page-item ${pagination.current_page === pagination.last_page ? "disabled" : ""}`;
    nextLi.innerHTML = `
        <a class="page-link" href="#" onclick="listarPacientes(${pagination.current_page + 1}); return false;">
            <i class="bi bi-chevron-right"></i>
        </a>
    `;
    paginationControls.appendChild(nextLi);
}

// Editar paciente
async function editarPaciente(id) {
    try {
        const response = await fetch(`${API_URL}/pacientes/${id}`, {
            headers: {
                Authorization: `Bearer ${token}`,
                Accept: "application/json",
            },
        });

        const data = await response.json();

        if (response.ok && data.data) {
            const paciente = data.data;

            document.getElementById("pacienteId").value = paciente.id;
            document.getElementById("nombre1").value = paciente.nombre1 || "";
            document.getElementById("nombre2").value = paciente.nombre2 || "";
            document.getElementById("apellido1").value = paciente.apellido1 || "";
            document.getElementById("apellido2").value = paciente.apellido2 || "";
            document.getElementById("tipo_documento_id").value = paciente.tipo_documento_id || "";
            document.getElementById("numero_documento").value = paciente.numero_documento || "";
            document.getElementById("genero_id").value = paciente.genero_id || "";
            document.getElementById("correo").value = paciente.correo || "";
            document.getElementById("fecha_nacimiento").value = paciente.fecha_nacimiento || "";
            document.getElementById("foto").value = paciente.foto || "";

            document.getElementById("departamento_id").value = paciente.departamento_id || "";

            const event = new Event("change");
            document.getElementById("departamento_id").dispatchEvent(event);

            setTimeout(() => {
                document.getElementById("municipio_id").value = paciente.municipio_id || "";
            }, 100);

            const submitButton = document.querySelector("#pacienteForm button[type='submit']");
            submitButton.innerHTML = '<i class="bi bi-save"></i> Actualizar Paciente';

            document.getElementById("pacienteForm").scrollIntoView({ behavior: "smooth", block: "start" });

            Swal.fire({
                icon: "info",
                title: "Modo edición",
                text: `Editando paciente: ${paciente.nombre1} ${paciente.apellido1}`,
                timer: 2000,
                showConfirmButton: false,
            });
        } else {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "No se pudo cargar el paciente para editar",
                confirmButtonColor: "#667eea",
            });
        }
    } catch (error) {
        console.error("Error cargando paciente:", error);
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "No se pudo cargar el paciente",
            confirmButtonColor: "#667eea",
        });
    }
}

// Guardar paciente
document
    .getElementById("pacienteForm")
    .addEventListener("submit", async (e) => {
        e.preventDefault();

        const fechaNacimientoInput = document.getElementById("fecha_nacimiento");
        if (fechaNacimientoInput.value) {
            const fechaIngresada = fechaNacimientoInput.value;
            const fechaHoy = new Date().toISOString().split("T")[0]; 

            if (fechaIngresada > fechaHoy) {
                fechaNacimientoInput.classList.add("is-invalid");
                Swal.fire({
                    icon: "error",
                    title: "Error de validación",
                    text: "La fecha de nacimiento no puede ser mayor a la fecha actual",
                    confirmButtonColor: "#667eea",
                });
                return;
            }
        }

        const pacienteId = document.getElementById("pacienteId").value;
        const isUpdate = pacienteId && pacienteId !== "";

        const pacienteData = {
            nombre1: document.getElementById("nombre1").value,
            nombre2: document.getElementById("nombre2").value || null,
            apellido1: document.getElementById("apellido1").value,
            apellido2: document.getElementById("apellido2").value || null,
            tipo_documento_id: parseInt(
                document.getElementById("tipo_documento_id").value,
            ),
            numero_documento: document.getElementById("numero_documento").value,
            genero_id: parseInt(document.getElementById("genero_id").value),
            departamento_id: parseInt(
                document.getElementById("departamento_id").value,
            ),
            municipio_id: parseInt(
                document.getElementById("municipio_id").value,
            ),
            correo: document.getElementById("correo").value,
            fecha_nacimiento:
                document.getElementById("fecha_nacimiento").value || null,
            foto: document.getElementById("foto").value || null,
        };

        try {
            const url = isUpdate
                ? `${API_URL}/pacientes/${pacienteId}`
                : `${API_URL}/pacientes`;
            const method = isUpdate ? "PATCH" : "POST";

            const response = await fetch(url, {
                method: method,
                headers: {
                    Authorization: `Bearer ${token}`,
                    "Content-Type": "application/json",
                    Accept: "application/json",
                },
                body: JSON.stringify(pacienteData),
            });

            const data = await response.json();

            if (response.ok) {
                Swal.fire({
                    icon: "success",
                    title: "¡Éxito!",
                    text: isUpdate
                        ? "Paciente actualizado correctamente"
                        : "Paciente guardado correctamente",
                    timer: 2000,
                    showConfirmButton: false,
                });

                limpiarFormulario();
                await listarPacientes();
            } else {
                let errores = "";
                
                const inputs = document.querySelectorAll("#pacienteForm .form-control, #pacienteForm .form-select");
                inputs.forEach(input => input.classList.remove("is-invalid"));

                if (data.errors) {
                    for (const campo in data.errors) {
                        errores += `• ${data.errors[campo].join(", ")}\n`;
                        
                        const input = document.getElementById(campo);
                        if (input) {
                            input.classList.add("is-invalid");
                        }
                    }
                } else {
                    errores = data.message || "Error al guardar el paciente";
                }

                Swal.fire({
                    icon: "error",
                    title: "Error de validación",
                    text: errores,
                    confirmButtonColor: "#667eea",
                });
            }
        } catch (error) {
            console.error("Error guardando paciente:", error);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "No se pudo guardar el paciente",
                confirmButtonColor: "#667eea",
            });
        }
    });

// Eliminar paciente
async function eliminarPaciente(id) {
    const result = await Swal.fire({
        title: "¿Eliminar paciente?",
        text: "Esta acción no se puede deshacer",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#667eea",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
    });

    if (result.isConfirmed) {
        try {
            const response = await fetch(`${API_URL}/pacientes/${id}`, {
                method: "DELETE",
                headers: {
                    Authorization: `Bearer ${token}`,
                    Accept: "application/json",
                },
            });

            const data = await response.json();

            if (response.ok) {
                Swal.fire({
                    icon: "success",
                    title: "¡Eliminado!",
                    text: "Paciente eliminado correctamente",
                    timer: 2000,
                    showConfirmButton: false,
                });

                await listarPacientes();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.message || "No se pudo eliminar el paciente",
                });
            }
        } catch (error) {
            console.error("Error eliminando paciente:", error);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "No se pudo eliminar el paciente",
            });
        }
    }
}

// Limpiar formulario
function limpiarFormulario() {
    document.getElementById("pacienteForm").reset();
    document.getElementById("pacienteId").value = "";
    document.getElementById("municipio_id").disabled = true;
    document.getElementById("municipio_id").innerHTML =
        '<option value="">Seleccione departamento primero</option>';
    
    const submitButton = document.querySelector("#pacienteForm button[type='submit']");
    submitButton.innerHTML = '<i class="bi bi-save"></i> Guardar Paciente';
    
    const inputs = document.querySelectorAll("#pacienteForm .form-control, #pacienteForm .form-select");
    inputs.forEach(input => input.classList.remove("is-invalid"));
}

// ==================== EVENT LISTENERS ====================

// Listener para cambio de registros por página
document.addEventListener("DOMContentLoaded", function() {
    const perPageSelect = document.getElementById("perPageSelect");
    
    if (perPageSelect) {
        perPageSelect.addEventListener("change", function() {
            perPage = parseInt(this.value);
            currentPage = 1;
            listarPacientes(1);
        });
    }
    
    const searchInput = document.getElementById("searchInput");
    
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener("input", function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchTerm = this.value;
                currentPage = 1;
                listarPacientes(1);
            }, 500);
        });
        
        searchInput.addEventListener("keypress", function(e) {
            if (e.key === "Enter") {
                clearTimeout(searchTimeout);
                searchTerm = this.value;
                currentPage = 1;
                listarPacientes(1);
            }
        });
    }

    // ==================== VALIDACIONES EN TIEMPO REAL (SEGURIDAD FRONTEND) ====================
    
    const nameInputs = ["nombre1", "nombre2", "apellido1", "apellido2"];
    nameInputs.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener("input", function() {
                this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, "");
                
                if (this.classList.contains("is-invalid") && this.value.trim() !== "") {
                    this.classList.remove("is-invalid");
                }
            });
        }
    });

    const docInput = document.getElementById("numero_documento");
    if (docInput) {
        docInput.addEventListener("input", function() {
            this.value = this.value.replace(/[^0-9]/g, "");
            
            if (this.classList.contains("is-invalid") && this.value.trim() !== "") {
                this.classList.remove("is-invalid");
            }
        });
    }

    const otherInputs = ["tipo_documento_id", "genero_id", "departamento_id", "municipio_id", "correo"];
    otherInputs.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener("input", function() {
                if (this.classList.contains("is-invalid")) {
                    this.classList.remove("is-invalid");
                }
            });
            input.addEventListener("change", function() {
                if (this.classList.contains("is-invalid")) {
                    this.classList.remove("is-invalid");
                }
            });
        }
    });

    const fechaNacimientoInput = document.getElementById("fecha_nacimiento");
    if (fechaNacimientoInput) {
        const today = new Date().toISOString().split("T")[0];
        fechaNacimientoInput.setAttribute("max", today);
        
        fechaNacimientoInput.addEventListener("change", function() {
            if (this.classList.contains("is-invalid")) {
                const fechaIngresada = this.value;
                const fechaHoy = new Date().toISOString().split("T")[0];
                
                if (fechaIngresada <= fechaHoy) {
                    this.classList.remove("is-invalid");
                }
            }
        });
    }
});

// Función para limpiar búsqueda
function limpiarBusqueda() {
    const searchInput = document.getElementById("searchInput");
    if (searchInput) {
        searchInput.value = "";
        searchTerm = "";
        currentPage = 1;
        listarPacientes(1);
    }
}
