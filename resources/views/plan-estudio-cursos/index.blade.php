@extends('layouts.app')

@section('link')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.11.2/toastify.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.11.2/toastify.min.js"></script>
<style>
/* Switch Toggle Elegante */
.toggle-switch {
    position: relative;
    display: inline-block;
    width: 60px;
    height: 34px;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #dc3545;
    transition: .4s;
    border-radius: 34px;
}

.slider:before {
    position: absolute;
    content: "";
    height: 26px;
    width: 26px;
    left: 4px;
    bottom: 4px;
    background-color: white;
    transition: .4s;
    border-radius: 50%;
}

input:checked + .slider {
    background-color: #28a745;
}

input:checked + .slider:before {
    transform: translateX(26px);
}

.estado-text {
    font-size: 12px;
    font-weight: bold;
    margin-top: 5px;
    text-align: center;
}

.estado-activo {
    color: #28a745;
}

.estado-inactivo {
    color: #dc3545;
}
</style>
@endsection

@section('content')

        <div class="row">
            <div class="col-xl-12 col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h4 class="card-title"> Gestión de Cursos - Plan de Estudio</h4>
                            <p class="subtitle mb-0">Lista de cursos con activar/desactivar individual</p>
                        </div>

                    </div>
                    <div class="card-body">
                        @csrf
                            <div class="form-row align-items-end">                                                              
                                <div class="col-auto mb-2">
                                    <label for="selectFacultad">Facultad: </label>                                    
                                    <select class="form-control"  id="selectFacultad">
                                        <option value="" selected disabled>== SELECIONAR ==</option>                                        
                                    </select>
                                </div>  
                                <div class="col-auto mb-2">
                                    <label for="selectEspecialidad">Especialidad: </label>                                    
                                    <select class="form-control" id="selectEspecialidad">
                                        <option value="" selected disabled>== SELECIONAR ==</option>                                        
                                    </select>
                                </div>   
                                 <div class="col-auto mb-2">
                                    <label for="selectN_codplan ">Plan de Estudio : </label>                                    
                                    <select class="form-control" id="selectN_codplan">
                                        <option value="" selected disabled>== SELECIONAR ==</option>
                                    </select>
                                </div>                     
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-success mb-2 btn-block" id="btn-ver-cursos">
                                        <i class="fa-solid fa-file-export"></i> Ver Cursos
                                    </button>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" hidden id="divTablaCursos">
            <div class="col-xl-12 col-sm-12">
                <div class="card">
                    <div class="card-header">                
                        <p class="subtitle mb-0"> Cursos del Plan</p>               
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table  class="table table-striped" style="width:100%" id="TablaCursos">
                            <thead>
                            <tr>
                                <th>Id</th>
                                <th>Cod Curso</th>
                                <th>Nombre</th>
                                <th>Ciclo</th>
                                <th>Estado</th>
                            </tr>
                            </thead>
                            <tbody>

                            </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection

@section('script')
<script>
$(document).ready(function () {

    GS.inicioSolicitud(); 
    $.ajax({
        type: 'GET',
        url: "{{ route('lista-facultades') }}",
        success: function (response) {
            GS.finSolicitud(); 
            if (response.status == 200) {
                var selectFacultad = $('#selectFacultad');
                $.each(response.data, function (index, facultad) {
                    selectFacultad.append('<option value="' + facultad.id + '">' + facultad.nombre + '</option>');
                });
                selectFacultad.selectpicker('refresh');
            } else {
                GS.modalAdvertencia('Error al obtener la facultad:', response.message);
            }
        },
        error: function (xhr, status, error) {
            GS.finSolicitud(); 
            GS.modalError('Error de servidor al obtener la facultad.');
        }
    });

    $('#selectFacultad').change(function () {
        var facultadId = $(this).val();
        if (facultadId) {
            GS.inicioSolicitud();
            $.ajax({
                type: 'GET',
                url: "{{ route('lista-especialidades') }}",
                data: { facultad_id: facultadId },
                success: function (response) {
                    GS.finSolicitud();
                    if (response.status == 200) {
                        var selectEspecialidad = $('#selectEspecialidad');
                        selectEspecialidad.empty();
                        $.each(response.data, function (index, especialidad) {
                            selectEspecialidad.append('<option value="' + especialidad.id + '">' + especialidad.nombre + '</option>');
                        });
                        selectEspecialidad.selectpicker('refresh');
                    } else {
                        GS.modalAdvertencia('Error al obtener la especialidad:', response.message);
                    }
                },
                error: function (xhr, status, error) {
                    GS.finSolicitud();
                    GS.modalError('Error de servidor al obtener la especialidad.');
                }
            });
        } else {
            $('#selectEspecialidad').empty().selectpicker('refresh');
        }
    });

    //OBTENER LOS n_codplan  SEGUN EL PLAN DE ESTUDIO, FACULTAD Y ESPECIALIDAD
    $('#selectEspecialidad').change(function () {
        var facultadId = $('#selectFacultad').val();
        var especialidadId = $(this).val();
        if (facultadId && especialidadId) {
            GS.inicioSolicitud();
            $.ajax({
                type: 'GET',
                url: "{{ route('lista-n_codplan') }}",
                data: { facultad_id: facultadId, especialidad_id: especialidadId },
                success: function (response) {
                    GS.finSolicitud();
                    if (response.status == 200) {
                        var selectN_codplan = $('#selectN_codplan');
                        selectN_codplan.empty();
                        $.each(response.data, function (index, plan) {
                            selectN_codplan.append('<option value="' + plan.n_codplan + '">' + plan.n_codplan + '</option>');
                        });
                        selectN_codplan.selectpicker('refresh');
                    } else {
                        GS.modalAdvertencia('Error al obtener los planes de estudio:', response.message);
                    }
                },
                error: function (xhr, status, error) {
                    GS.finSolicitud();
                    GS.modalError('Error de servidor al obtener los planes de estudio.');
                }
            });
        } else {
            $('#selectN_codplan').empty().selectpicker('refresh');
        }
    });

    //OBTENER LOS CURSOS SEGUN EL PLAN DE ESTUDIO, FACULTAD Y ESPECIALIDAD y mostrar la id="TablaCursos"
    $('#btn-ver-cursos').click(function () {
        var facultadId = $('#selectFacultad').val();
        var especialidadId = $('#selectEspecialidad').val();
        var n_codplan = $('#selectN_codplan').val();

        if (facultadId && especialidadId && n_codplan) {
            GS.inicioSolicitud();
            $.ajax({
                type: 'GET',
                url: "{{ route('lista-cursos') }}",
                data: { facultad_id: facultadId, especialidad_id: especialidadId, n_codplan: n_codplan },
                success: function (response) {
                    GS.finSolicitud();
                    if (response.status == 200) {
                        var tablaCursos = $('#TablaCursos tbody');
                        tablaCursos.empty();
                        $.each(response.data, function (index, curso) {
                            var estadoSwitch = `
                                <div class="text-center">
                                    <label class="toggle-switch">
                                        <input type="checkbox" class="estado-toggle" 
                                               data-curso-id="${curso.id}" 
                                               ${curso.estado == 1 ? 'checked' : ''}>
                                        <span class="slider"></span>
                                    </label>
                                    <div class="estado-text ${curso.estado == 1 ? 'estado-activo' : 'estado-inactivo'}" 
                                         id="estado-text-${curso.id}">
                                        ${curso.estado == 1 ? 'ACTIVO' : 'INACTIVO'}
                                    </div>
                                </div>
                            `;
                            
                            tablaCursos.append(
                                '<tr>' +
                                '<td>' + curso.id + '</td>' +
                                '<td>' + curso.c_codcur + '</td>' +
                                '<td>' + curso.c_nomcur + '</td>' +
                                '<td>' + curso.n_ciclo + '</td>' +
                                '<td>' + estadoSwitch + '</td>' +
                                '</tr>'
                            );
                        });
                        $('#divTablaCursos').removeAttr('hidden');
                    } else {
                        GS.modalAdvertencia('Error al obtener los cursos:', response.message);
                    }
                },
                error: function (xhr, status, error) {
                    GS.finSolicitud();
                    GS.modalError('Error de servidor al obtener los cursos.');
                }
            });
        } else {
            GS.modalAdvertencia('Por favor, seleccione todos los campos antes de ver los cursos.');
        }
    });

    // MANEJAR EL TOGGLE DE ESTADO DE LOS CURSOS
    $(document).on('change', '.estado-toggle', function() {
        var checkbox = $(this);
        var cursoId = checkbox.data('curso-id');
        var nuevoEstado = checkbox.is(':checked') ? 1 : 0;
        
        GS.inicioSolicitud();
        
        $.ajax({
            type: 'POST',
            url: "{{ route('toggle-estado-curso') }}",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                curso_id: cursoId
            },
            success: function(response) {
                GS.finSolicitud();
                
                if (response.status == 200) {
                    // Actualizar el texto del estado
                    var estadoText = $('#estado-text-' + cursoId);
                    if (response.data.estado == 1) {
                        estadoText.text('ACTIVO')
                                 .removeClass('estado-inactivo')
                                 .addClass('estado-activo');
                    } else {
                        estadoText.text('INACTIVO')
                                 .removeClass('estado-activo')
                                 .addClass('estado-inactivo');
                    }
                    
                    // Mostrar notificación de éxito
                    Toastify({
                        text: response.message,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)"
                    }).showToast();
                    
                } else {
                    // Revertir el checkbox si hay error
                    checkbox.prop('checked', !checkbox.is(':checked'));
                    
                    Toastify({
                        text: 'Error: ' + response.message,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "linear-gradient(to right, #FF5F6D, #FFC371)"
                    }).showToast();
                }
            },
            error: function(xhr, status, error) {
                GS.finSolicitud();
                
                // Revertir el checkbox si hay error
                checkbox.prop('checked', !checkbox.is(':checked'));
                
                Toastify({
                    text: 'Error del servidor al actualizar el estado',
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #FF5F6D, #FFC371)"
                }).showToast();
                
                console.error('Error:', error);
            }
        });
    });




});
</script>
@endsection
