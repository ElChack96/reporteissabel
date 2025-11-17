@extends('layouts.app')
@section('link')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.11.2/toastify.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.11.2/toastify.min.js"></script>
@endsection
@section('content')
<div class="modal fade" id="modal-agregarUsuario" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title" id="myModal">.: Editar Usuario </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="">
                    @csrf
                    <div class="form-row">
                        <input type="hidden" class="form-control" id="id">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nombres">Nombres:</label>
                                <input type="text" class="form-control" id="name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="lastname">Apellidos:</label>
                                <input type="text" class="form-control" id="lastname">
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="genero">Género:</label>
                                <select class="form-control" id="genero">
                                    <option value="" selected disabled>== SELECCIONAR ==</option>
                                    <option value="M">Masculino</option>
                                    <option value="F">Femenino</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="email">Email:</label>
                                <input type="text" class="form-control" id="email">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="grado">Grado:</label>
                                <input type="text" class="form-control" id="grado">
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="estado">Estado:</label>
                                <select class="form-control" id="estado">
                                    <option value="" selected disabled>== SELECCIONAR ==</option>
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="estado">Contraseña:</label>
                                <input type="password" class="form-control" id="password">
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="estado">Firma :</label>
                                <div id="divFirma" style="width: 200px"></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="estado">Firma:</label>
                                <input type="file" id="firma" name="firma" class="form-control">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info btnUpdate"> Guardar</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal"> Cancelar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-agregar" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title" id="myModal">.: Crear Usuario </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="">
                    @csrf
                    <div class="form-row">
                        <input type="hidden" class="form-control" id="idG">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nombres">Nombres:</label>
                                <input type="text" class="form-control" id="nameG">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="lastname">Apellidos:</label>
                                <input type="text" class="form-control" id="lastnameG">
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="genero">Género:</label>
                                <select class="form-control" id="generoG">
                                    <option value="" selected disabled>== SELECCIONAR ==</option>
                                    <option value="M">Masculino</option>
                                    <option value="F">Femenino</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="email">Email:</label>
                                <input type="text" class="form-control" id="emailG">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="grado">Grado:</label>
                                <input type="text" class="form-control" id="gradoG">
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="estado">Estado:</label>
                                <select class="form-control" id="estadoG">
                                    <option value="" selected disabled>== SELECCIONAR ==</option>
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="estado">Contraseña:</label>
                                <input type="password" class="form-control" id="passwordG">
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="estado">Firma :</label>
                                <div id="divFirmaG" style="width: 200px"></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="estado">Firma:</label>
                                <input type="file" id="firmaG" name="firmaG" class="form-control">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info btnUpdateG"> Guardar</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal"> Cancelar</button>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-12 col-sm-12">
        <div class="card">
            <div class="card-header d-block">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 class="card-title">Gestión de Usuarios</h4>
                        <p class="subtitle mb-0">Todos los campos son obligatorios</p>
                    </div>
                    <button type="button" class="btn btn-info btnAdd">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                        </svg>
                        &nbsp; Agregar usuario
                    </button>

                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table  class="table table-striped" style="width:100%" id="TablaUsuarios">
                    <thead>
                    <tr>
                        <th>Nombres</th>
                        <th>Genero </th>
                        <th>Email</th>
                        <th>Grado</th>
                        <th>Estado</th>
                        <th>Acción</th>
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
        let TablaUsuario = $('#TablaUsuarios').DataTable({
            "aProcessing": true,
            "aServerSide": true,
            "lengthMenu": [10, 35, 75, 100],
            "pageLength": 10,
            "language": {
                "url": "{{ asset('/vendor/datatables/js/Spanish.json') }}"
            },
            "ajax": "{{ route('admin.usuarios.service.lista-usuarios') }}",
            "columns": [
                { "data": "nombres" },
                { "data": "genero" },
                { "data": "email" },
                { "data": "grado" },
                { "data": "estado" },
                {
                    "data": null,
                    "render": function (data, type, row) {
                        return `
                            <button type="button" class="btn btn-primary btn-sm btnEdit" data-id="${row.id}">
                                Editar
                            </button>
                        `;
                    }
                }
            ],
            "responsive": true,
            "bDestroy": true,
            "iDisplayLength": 10,
            "order": [[0, "desc"]]
        });

        $('#TablaUsuarios').on('click', '.btnEdit', function () {
            let data = {
                id : $(this).data('id'),
            };
            GS.inicioSolicitud();
            $.ajax({
                url: `{{route('admin.usuarios.service.get-usuario')}}`,
                type: 'POST',
                data: data,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    GS.finSolicitud();
                    if (response.status === 200) {
                        let user = response.data;
                        $('#id').val(user.id);
                        $('#name').val(user.name);
                        $('#lastname').val(user.lastname);
                        $('#genero').val(user.genero).change();
                        $('#email').val(user.email);
                        $('#grado').val(user.grado);
                        $('#divFirma').html('<img src="' + user.firma + '" alt="Firma del usuario" style="width: 200px"/>');
                        $('#estado').val(user.status.toString()).change();
                        $('#modal-agregarUsuario').modal('show');

                    } else {
                        //TODO falta mejorar esto
                        GS.alertaInfo('Error',response.message);
                    }
                },
                error: function (error) {
                    GS.finSolicitud();
                    alert('Ocurrió un error');
                }
            });
        });

        $('.btnUpdate').click(function () {
            let formData = new FormData();

            formData.append('id', $('#id').val());
            formData.append('name', $('#name').val());
            formData.append('lastname', $('#lastname').val());
            formData.append('genero', $('#genero').val());
            formData.append('email', $('#email').val());
            formData.append('grado', $('#grado').val());
            formData.append('status', $('#estado').val());
            formData.append('password', $('#password').val());

            // Verifica si hay un archivo antes de agregarlo al FormData
            let firma = $('#firma')[0].files[0];
            if (firma) {
                formData.append('firma', firma);
            }
            GS.inicioSolicitud();
            $.ajax({
                url: `{{route('admin.usuarios.service.update-usuario')}}`,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    GS.finSolicitud();
                    if (response.status === 200) {
                        TablaUsuario.ajax.reload();
                        Toastify({
                            text: response.message,
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)"
                        }).showToast();
                        $('#modal-agregarUsuario').modal('hide');

                    } else {
                        Toastify({
                            text: response.message,
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #FF5F6D, #FFC371)"
                        }).showToast();

                    }
                },
                error: function (error) {
                    GS.finSolicitud();
                    Toastify({
                        text: "Error de conexión",
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "linear-gradient(to right, #FF5F6D, #FFC371)"
                    }).showToast();
                }
            });
        });

        $('.btnUpdateG').click(function () {
            let formData = new FormData();

            formData.append('id', $('#idG').val());
            formData.append('name', $('#nameG').val());
            formData.append('lastname', $('#lastnameG').val());
            formData.append('genero', $('#generoG').val());
            formData.append('email', $('#emailG').val());
            formData.append('grado', $('#gradoG').val());
            formData.append('status', $('#estadoG').val());
            formData.append('password', $('#passwordG').val());

            // Verifica si hay un archivo antes de agregarlo al FormData
            let firma = $('#firmaG')[0].files[0];
            if (firma) {
                formData.append('firma', firma);
            }
            GS.inicioSolicitud();
            $.ajax({
                url: `{{route('admin.usuarios.service.update-usuario')}}`,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    GS.finSolicitud();
                    if (response.status === 200) {
                        TablaUsuario.ajax.reload();
                        Toastify({
                            text: response.message,
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)"
                        }).showToast();
                        $('#modal-agregar').modal('hide');

                    } else {
                        Toastify({
                            text: response.message,
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #FF5F6D, #FFC371)"
                        }).showToast();

                    }
                },
                error: function (error) {
                    GS.finSolicitud();
                    Toastify({
                        text: "Error de conexión",
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "linear-gradient(to right, #FF5F6D, #FFC371)"
                    }).showToast();
                }
            });
        });


        $('.btnAdd').click(function () {
            $('#idG').val('');
            $('#nameG').val('');
            $('#lastnameG').val('');
            $('#generoG').val('');
            $('#emailG').val('');
            $('#gradoG').val('');
            $('#divFirmaG').html('');
            $('#estadoG').prop('');
            $('#modal-agregar').modal('show');
        });
    });
    </script>

@endsection

