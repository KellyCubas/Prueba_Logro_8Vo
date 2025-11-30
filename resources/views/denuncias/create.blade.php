{{-- Modal Crear --}}
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i> Nueva Denuncia</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('denuncias.store') }}" method="POST" id="createForm">
                @csrf

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Título <span class="text-danger">*</span></label>
                            <input type="text" name="titulo" class="form-control" required maxlength="100" placeholder="Ingrese el título de la denuncia">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estado <span class="text-danger">*</span></label>
                            <select name="estado" class="form-select" required>
                                <option value="pendiente">Pendiente</option>
                                <option value="en proceso">En proceso</option>
                                <option value="resuelto">Resuelto</option>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Descripción <span class="text-danger">*</span></label>
                            <textarea name="descripcion" class="form-control" maxlength="255" required rows="3" placeholder="Describa los detalles de la denuncia"></textarea>
                            <div class="form-text text-end"><span id="desc-counter-create">0</span>/255 caracteres</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ubicación <span class="text-danger">*</span></label>
                            <input type="text" name="ubicacion" class="form-control" required maxlength="150" placeholder="Ingrese la ubicación">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de Registro</label>
                            <input type="date" name="fecha_registro" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ciudadano <span class="text-danger">*</span></label>
                            <input type="text" name="ciudadano" class="form-control" required maxlength="100" placeholder="Nombre del ciudadano">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="telefono_ciudadano" 
                                   class="form-control" 
                                   id="telefonoCreate"
                                   required 
                                   maxlength="9"
                                   minlength="9"
                                   pattern="^9[0-9]{8}$"
                                   placeholder="9XXXXXXXX"
                                   oninput="validarTelefono(this)">
                            <div class="form-text">
                                Debe tener 9 dígitos y comenzar con 9
                                <span id="telefonoErrorCreate" class="text-danger d-none"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="submitCreate">Guardar Denuncia</button>
                </div>

            </form>
        </div>
    </div>
</div>