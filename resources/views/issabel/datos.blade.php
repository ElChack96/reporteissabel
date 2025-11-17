@extends('layouts.app')
@section('content')

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h4 class="card-title"> Datos Docente</h4>
                            <p class="subtitle mb-0">Complete su información</p>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="basic-list-group">
                            <div class="row">
                                <div class="col-lg-6 col-xl-2">
                                    <div class="list-group mb-4" id="list-tab" role="tablist">
                                        <a class="list-group-item list-group-item-action" id="list-datos-personales" data-toggle="list" href="#datos-personales" role="tab" aria-controls="datos-personales">Datos Personales</a>
                                        <a class="list-group-item list-group-item-action" id="list-formacion-academica" data-toggle="list" href="#formacion-academica" role="tab" aria-controls="formacion-academica">Formación Académica</a>
                                        <a class="list-group-item list-group-item-action" id="list-experiencia-laboral" data-toggle="list" href="#experiencia-laboral" role="tab" aria-controls="experiencia-laboral">Experiencia Laboral</a>
                                        <a class="list-group-item list-group-item-action active" id="list-disponibilidad-academica" data-toggle="list" href="#disponibilidad-academica" role="tab" aria-controls="disponibilidad-academica">Disponibilidad Académica</a>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-xl-10">
                                    <div class="tab-content" id="nav-tabContent">
                                        <div class="tab-pane fade" id="datos-personales" role="tabpanel" aria-labelledby="list-datos-personales">
                                            <h4 class="mb-4">Datos Personales</h4>                                            
                                            <form id="form-datos-personales">
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                <label for="nombre">Nombre</label>
                                                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ingrese su nombre" required>
                                                </div>
                                                <div class="form-group col-md-6">
                                                <label for="apellido">Apellido</label>
                                                <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Ingrese su apellido" required>
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                <label for="genero">Género</label>
                                                <select class="form-control" id="genero" name="genero" required>
                                                    <option value="">Seleccione...</option>
                                                    <option value="M">Masculino</option>
                                                    <option value="F">Femenino</option>
                                                </select>
                                                </div>
                                                <div class="form-group col-md-6">
                                                <label for="dni">DNI</label>
                                                <input type="text" class="form-control" id="dni" name="dni" placeholder="Ingrese su DNI" required>
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                <label for="telefono">Teléfono</label>
                                                <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="Ingrese su teléfono" required>
                                                </div>
                                                <div class="form-group col-md-6">
                                                <label for="pais">País</label>
                                                <input type="text" class="form-control" id="pais" name="pais" placeholder="Ingrese su país" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="direccion">Dirección</label>
                                                <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Ingrese su dirección" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="cv">Archivo CV</label>
                                                <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="cv" name="cv" required>
                                                <label class="custom-file-label" for="cv">Seleccione su CV</label>
                                                </div>
                                            </div>

                                            <button type="submit" class="btn btn-primary mt-3"> <i class="fa fa-save"></i> Guardar</button>
                                            </form>

                                        </div>
                                        <div class="tab-pane fade" id="formacion-academica" role="tabpanel" aria-labelledby="list-formacion-academica">
                                            <h4 class="mb-4">Formación Académica</h4>
                                            <p>Cupidatat quis ad sint excepteur laborum in esse qui...</p>
                                        </div>
                                        <div class="tab-pane fade" id="experiencia-laboral" role="tabpanel" aria-labelledby="list-experiencia-laboral">
                                            <h4 class="mb-4">Experiencia Laboral</h4>
                                            <p>Ut ut do pariatur aliquip aliqua aliquip exercitation do nostrud commodo reprehenderit...</p>
                                        </div>
                                        <div class="tab-pane fade show active" id="disponibilidad-academica" role="tabpanel" aria-labelledby="list-disponibilidad-academica">
                                            <h4 class="mb-4">Disponibilidad Académica</h4>
                                            <p>Irure enim occaecat labore sit qui aliquip reprehenderit amet velit...</p>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div> 
                    </div> 
                </div>
            </div> 
        </div> 


@endsection

@section('script')
<script>
$(document).ready(function () {





});
</script>
@endsection
