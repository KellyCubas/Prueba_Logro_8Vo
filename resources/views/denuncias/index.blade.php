<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Denuncias</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2c5aa0;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 70px;
            --transition-speed: 0.3s;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fb;
            overflow-x: hidden;
        }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            transition: all var(--transition-speed);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        #sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        #sidebar.collapsed .text-label {
            display: none;
        }

        #sidebar .nav-link {
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.2s;
            padding: 12px 15px;
        }

        #sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        #sidebar .nav-link.active {
            background-color: var(--primary-color);
        }

        /* Main Content */
        main {
            transition: all var(--transition-speed);
            width: calc(100% - var(--sidebar-width));
        }

        #sidebar.collapsed ~ main {
            width: calc(100% - var(--sidebar-collapsed-width));
        }

        /* Header */
        header {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            z-index: 999;
        }

        /* Table */
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .table th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            border: none;
            padding: 15px 12px;
        }

        .table td {
            padding: 12px;
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(44, 90, 160, 0.05);
        }

        /* Badges */
        .badge-pendiente {
            background-color: #ffc107;
            color: #000;
        }

        .badge-procesando {
            background-color: #0d6efd;
            color: #fff;
        }

        .badge-resuelto {
            background-color: #198754;
            color: #fff;
        }

        /* Buttons */
        .btn {
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-group .btn {
            border-radius: 4px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        /* Pagination */
        .pagination .page-link {
            border-radius: 6px;
            margin: 0 3px;
            color: var(--primary-color);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        /* Modal */
        .modal-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            padding: 20px 25px 15px;
        }

        .modal-body {
            padding: 25px;
        }

        .modal-footer {
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            padding: 15px 25px 20px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #495057;
        }

        .form-control, .form-select {
            border-radius: 6px;
            padding: 10px 12px;
            border: 1px solid #ced4da;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(44, 90, 160, 0.25);
        }

        /* Footer */
        footer {
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            #sidebar {
                position: fixed;
                height: 100%;
                transform: translateX(-100%);
            }

            #sidebar.show {
                transform: translateX(0);
            }

            main {
                width: 100% !important;
            }

            .table-responsive {
                font-size: 0.875rem;
            }

            .btn-sm {
                padding: 0.25rem 0.5rem;
            }
        }

        /* Card-like elements */
        .card-custom {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }

        .card-custom:hover {
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        /* Search box */
        .search-box {
            position: relative;
        }

        .search-box .form-control {
            padding-left: 40px;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 5;
        }

        /* Status indicator */
        .status-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 5px;
        }

        .status-pendiente {
            background-color: #ffc107;
        }

        .status-procesando {
            background-color: #0d6efd;
        }

        .status-resuelto {
            background-color: #198754;
        }
    </style>
</head>

<body class="bg-light d-flex flex-column min-vh-100">

<div class="d-flex flex-grow-1">

    {{-- Sidebar --}}
    <aside id="sidebar" class="bg-dark text-white p-3">
        <div class="d-flex align-items-center mb-4">
            <i class="bi bi-shield-check fs-4 me-2"></i>
            <span class="fs-5 fw-bold text-label">Sistema Denuncias</span>
        </div>

        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item mb-2">
                <a href="#" class="nav-link text-white d-flex align-items-center">
                    <i class="bi bi-house-door me-2"></i>
                    <span class="text-label">Escritorio</span>
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('denuncias.index') }}" class="nav-link text-white d-flex align-items-center active">
                    <i class="bi bi-flag me-2"></i>
                    <span class="text-label">Denuncias</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link text-white d-flex align-items-center">
                    <i class="bi bi-info-circle me-2"></i>
                    <span class="text-label">Acerca de</span>
                </a>
            </li>
        </ul>
    </aside>

    {{-- Main Content --}}
    <main class="flex-grow-1 d-flex flex-column">

        {{-- Header --}}
        <header class="bg-white shadow-sm px-3 py-2 d-flex align-items-center">

            {{-- Menu toggle --}}
            <button id="btn-toggle" class="btn btn-sm btn-outline-secondary me-3">
                <i class="bi bi-list"></i>
            </button>

            {{-- Breadcrumb --}}
            <div class="d-flex align-items-center">
                <i class="bi bi-house-door me-1"></i>
                <span class="me-3">Escritorio</span>

                <i class="bi bi-chevron-right mx-1"></i>

                <i class="bi bi-flag me-1"></i>
                <span>Denuncias</span>
            </div>

            {{-- Right side --}}
            <div class="ms-auto d-flex align-items-center">
                <span class="me-3 fw-semibold">PNL - Ing. Sistemas</span>

                <i class="bi bi-bell fs-5 me-3"></i>
                <i class="bi bi-arrows-fullscreen fs-5 me-3"></i>
                <i class="bi bi-grid-3x3-gap fs-5"></i>
            </div>

        </header>

        {{-- Content --}}
        <div class="container-fluid py-4">
            {{-- Encabezado --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="m-0 fw-bold text-primary">GESTIÓN DE DENUNCIAS</h4>
                    <p class="text-muted mb-0">Administra y realiza seguimiento a las denuncias registradas</p>
                </div>

                <button class="btn btn-primary d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#createModal">
                    <i class="bi bi-plus-circle me-2"></i> 
                    <span class="d-none d-sm-inline">Nueva Denuncia</span>
                    <span class="d-sm-none">Nueva</span>
                </button>
            </div>

            {{-- Stats Cards --}}
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card-custom bg-white p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Denuncias</h6>
                                <h3 class="mb-0">{{ $denuncias->total() }}</h3>
                            </div>
                            <div class="bg-primary rounded-circle p-3">
                                <i class="bi bi-flag text-white fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card-custom bg-white p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Pendientes</h6>
                                <h3 class="mb-0">{{ $denuncias->where('estado', 'pendiente')->count() }}</h3>
                            </div>
                            <div class="bg-warning rounded-circle p-3">
                                <i class="bi bi-clock text-dark fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card-custom bg-white p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">En Proceso</h6>
                                <h3 class="mb-0">{{ $denuncias->where('estado', 'en proceso')->count() }}</h3>
                            </div>
                            <div class="bg-info rounded-circle p-3">
                                <i class="bi bi-gear text-white fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card-custom bg-white p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Resueltas</h6>
                                <h3 class="mb-0">{{ $denuncias->where('estado', 'resuelto')->count() }}</h3>
                            </div>
                            <div class="bg-success rounded-circle p-3">
                                <i class="bi bi-check-circle text-white fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Búsqueda y Filtros --}}
            <div class="card-custom bg-white p-3 mb-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <form class="d-flex search-box" method="GET">
                            <i class="bi bi-search"></i>
                            <input type="text" class="form-control me-2" name="search" placeholder="Buscar denuncia por título, ubicación o ciudadano..." value="{{ request('search') }}">
                            <button class="btn btn-primary">
                                <span class="d-none d-sm-inline">Buscar</span>
                                <i class="bi bi-search d-sm-none"></i>
                            </button>
                        </form>
                    </div>
                    <div class="col-md-4 text-md-end mt-2 mt-md-0">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-funnel me-1"></i> Filtrar
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['estado' => '']) }}">Todos</a></li>
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['estado' => 'pendiente']) }}">Pendientes</a></li>
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['estado' => 'en proceso']) }}">En Proceso</a></li>
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['estado' => 'resuelto']) }}">Resueltos</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabla --}}
            <div class="card-custom bg-white">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 120px;">Acciones</th>
                                <th>ID</th>
                                <th>Título</th>
                                <th class="d-none d-md-table-cell">Descripción</th>
                                <th class="d-none d-lg-table-cell">Ubicación</th>
                                <th class="d-none d-lg-table-cell">Ciudadano</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($denuncias as $item)
                                <tr>
                                    <td>
                                        <div class="btn-group" role="group">
                                            {{-- Edit --}}
                                            <button class="btn btn-outline-warning btn-sm me-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editModal{{ $item->id }}"
                                                    title="Editar">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            {{-- Delete --}}
                                            <form action="{{ route('denuncias.destroy', $item->id) }}"
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm"
                                                    onclick="return confirm('¿Está seguro de eliminar esta denuncia?')"
                                                    title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                    <td><span class="badge bg-secondary">#{{ $item->id }}</span></td>
                                    <td class="fw-semibold">{{ $item->titulo }}</td>
                                    <td class="d-none d-md-table-cell">{{ Str::limit($item->descripcion, 50) }}</td>
                                    <td class="d-none d-lg-table-cell">{{ $item->ubicacion }}</td>
                                    <td class="d-none d-lg-table-cell">{{ $item->ciudadano }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->fecha_registro)->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @php
                                            $estadoClass = 'badge-pendiente';
                                            $statusIndicator = 'status-pendiente';
                                            if($item->estado == 'en proceso') {
                                                $estadoClass = 'badge-procesando';
                                                $statusIndicator = 'status-procesando';
                                            }
                                            if($item->estado == 'resuelto') {
                                                $estadoClass = 'badge-resuelto';
                                                $statusIndicator = 'status-resuelto';
                                            }
                                        @endphp
                                        <span class="badge {{ $estadoClass }} d-flex align-items-center">
                                            <span class="status-indicator {{ $statusIndicator }}"></span>
                                            {{ ucfirst($item->estado) }}
                                        </span>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="bi bi-inbox"></i>
                                            <h5>No hay denuncias registradas</h5>
                                            <p>Comienza agregando una nueva denuncia</p>
                                            <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#createModal">
                                                <i class="bi bi-plus-circle me-1"></i> Crear Denuncia
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Paginación --}}
            @if($denuncias->hasPages())
            <div class="mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="mb-3 mb-md-0">
                    <span class="text-muted">
                        Mostrando {{ $denuncias->firstItem() ?? 0 }} a {{ $denuncias->lastItem() ?? 0 }} de {{ $denuncias->total() }} resultados
                    </span>
                </div>
                
                <nav aria-label="Paginación de denuncias">
                    <ul class="pagination mb-0">
                        {{-- Previous Page Link --}}
                        @if($denuncias->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">
                                    <i class="bi bi-chevron-left"></i> 
                                    <span class="d-none d-sm-inline">Anterior</span>
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $denuncias->previousPageUrl() }}" rel="prev">
                                    <i class="bi bi-chevron-left"></i> 
                                    <span class="d-none d-sm-inline">Anterior</span>
                                </a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach($denuncias->getUrlRange(1, $denuncias->lastPage()) as $page => $url)
                            @if($page == $denuncias->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if($denuncias->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $denuncias->nextPageUrl() }}" rel="next">
                                    <span class="d-none d-sm-inline">Siguiente</span>
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">
                                    <span class="d-none d-sm-inline">Siguiente</span>
                                    <i class="bi bi-chevron-right"></i>
                                </span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
            @endif

        </div>
    </main>
</div>

<!-- Footer Fijo -->
<footer class="bg-dark text-white py-3 mt-auto">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="mb-0 small">
                    <i class="bi bi-shield-check me-2"></i>
                    <strong>Sistema de Gestión de Denuncias</strong> 
                    &copy; 2024 PNL - Ing. Sistemas
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                <span class="text-white-50 small">Versión 1.0.0</span>
            </div>
        </div>
    </div>
</footer>

{{-- Incluir Modales --}}
@include('denuncias.create')
@include('denuncias.edit')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.getElementById("btn-toggle").addEventListener("click", function() {
        document.getElementById("sidebar").classList.toggle("collapsed");
    });

    // Contador de caracteres para descripción
    document.addEventListener('DOMContentLoaded', function() {
        // Para el modal de crear
        const descTextarea = document.querySelector('#createModal textarea[name="descripcion"]');
        if (descTextarea) {
            const counter = document.getElementById('desc-counter-create');
            if (counter) {
                counter.textContent = descTextarea.value.length;
                
                descTextarea.addEventListener('input', function() {
                    counter.textContent = this.value.length;
                });
            }
        }
        
        // Para los modales de editar
        const editTextareas = document.querySelectorAll('.modal textarea[name="descripcion"]');
        editTextareas.forEach(textarea => {
            const modalId = textarea.closest('.modal').id;
            if (modalId.startsWith('editModal')) {
                const id = modalId.replace('editModal', '');
                const counter = document.getElementById('desc-counter-' + id);
                if (counter) {
                    counter.textContent = textarea.value.length;
                    
                    textarea.addEventListener('input', function() {
                        counter.textContent = this.value.length;
                    });
                }
            }
        });

        // Validación de teléfono en tiempo real
        const telefonoInputs = document.querySelectorAll('input[name="telefono_ciudadano"]');
        telefonoInputs.forEach(input => {
            input.addEventListener('input', function() {
                validarTelefono(this);
            });
        });
    });

    // Función para validar teléfono
    function validarTelefono(input) {
        const value = input.value;
        const modalId = input.closest('.modal').id;
        const isEditModal = modalId.startsWith('editModal');
        const id = isEditModal ? modalId.replace('editModal', '') : 'Create';
        const errorSpan = document.getElementById(`telefonoError${isEditModal ? 'Edit' : ''}${id}`);
        const submitBtn = document.getElementById(`submit${isEditModal ? 'Edit' : ''}${id}`);
        
        // Permitir solo números
        input.value = value.replace(/[^0-9]/g, '');
        
        // Validar formato
        const telefonoRegex = /^9[0-9]{0,8}$/;
        
        if (input.value === '') {
            errorSpan.classList.add('d-none');
            errorSpan.textContent = '';
            if (submitBtn) submitBtn.disabled = false;
            return;
        }
        
        if (!telefonoRegex.test(input.value)) {
            errorSpan.classList.remove('d-none');
            errorSpan.textContent = 'El teléfono debe comenzar con 9';
            if (submitBtn) submitBtn.disabled = true;
        } else if (input.value.length < 9) {
            errorSpan.classList.remove('d-none');
            errorSpan.textContent = `Faltan ${9 - input.value.length} dígitos`;
            if (submitBtn) submitBtn.disabled = true;
        } else if (input.value.length === 9) {
            errorSpan.classList.add('d-none');
            errorSpan.textContent = '';
            if (submitBtn) submitBtn.disabled = false;
        }
    }

    // Validación antes de enviar el formulario
    document.addEventListener('DOMContentLoaded', function() {
        // Para el formulario de crear
        const createForm = document.getElementById('createForm');
        if (createForm) {
            createForm.addEventListener('submit', function(e) {
                const telefonoInput = document.getElementById('telefonoCreate');
                if (!validarTelefonoCompleto(telefonoInput.value)) {
                    e.preventDefault();
                    alert('El teléfono debe tener 9 dígitos y comenzar con 9');
                    telefonoInput.focus();
                }
            });
        }

        // Para los formularios de editar
        const editForms = document.querySelectorAll('form[id^="editForm"]');
        editForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const id = form.id.replace('editForm', '');
                const telefonoInput = document.getElementById('telefonoEdit' + id);
                if (!validarTelefonoCompleto(telefonoInput.value)) {
                    e.preventDefault();
                    alert('El teléfono debe tener 9 dígitos y comenzar con 9');
                    telefonoInput.focus();
                }
            });
        });
    });

    function validarTelefonoCompleto(telefono) {
        const telefonoRegex = /^9[0-9]{8}$/;
        return telefonoRegex.test(telefono);
    }
</script>

</body>
</html>