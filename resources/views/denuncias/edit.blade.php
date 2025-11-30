{{-- Modal Edit --}}
@foreach($denuncias as $denuncia)
<div class="modal fade" id="editModal{{ $denuncia->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i> Editar Denuncia #{{ $denuncia->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('denuncias.update', $denuncia->id) }}" id="editForm{{ $denuncia->id }}">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ID</label>
                            <input type="text" class="form-control" value="{{ $denuncia->id }}" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de Registro</label>
                            <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($denuncia->fecha_registro)->format('d/m/Y H:i') }}" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Título <span class="text-danger">*</span></label>
                            <input type="text" name="titulo" class="form-control"
                                   value="{{ $denuncia->titulo }}" required maxlength="100">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estado <span class="text-danger">*</span></label>
                            <select name="estado" class="form-select" required>
                                <option value="pendiente" {{ $denuncia->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="en proceso" {{ $denuncia->estado == 'en proceso' ? 'selected' : '' }}>En proceso</option>
                                <option value="resuelto" {{ $denuncia->estado == 'resuelto' ? 'selected' : '' }}>Resuelto</option>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Descripción <span class="text-danger">*</span></label>
                            <textarea name="descripcion" class="form-control" maxlength="255" required rows="3">{{ $denuncia->descripcion }}</textarea>
                            <div class="form-text text-end"><span id="desc-counter-{{ $denuncia->id }}">{{ strlen($denuncia->descripcion) }}</span>/255 caracteres</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ubicación <span class="text-danger">*</span></label>
                            <input type="text" name="ubicacion" class="form-control"
                                   value="{{ $denuncia->ubicacion }}" required maxlength="150">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ciudadano <span class="text-danger">*</span></label>
                            <input type="text" name="ciudadano" class="form-control"
                                   value="{{ $denuncia->ciudadano }}" required maxlength="100">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="telefono_ciudadano" 
                                   class="form-control telefono-edit"
                                   id="telefonoEdit{{ $denuncia->id }}"
                                   value="{{ $denuncia->telefono_ciudadano }}"
                                   required 
                                   maxlength="9"
                                   minlength="9"
                                   pattern="^9[0-9]{8}$"
                                   placeholder="9XXXXXXXX"
                                   oninput="validarTelefono(this)">
                            <div class="form-text">
                                Debe tener 9 dígitos y comenzar con 9
                                <span id="telefonoErrorEdit{{ $denuncia->id }}" class="text-danger d-none"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning" id="submitEdit{{ $denuncia->id }}">Actualizar Denuncia</button>
                </div>

            </form>

        </div>
    </div>
</div>
@endforeach