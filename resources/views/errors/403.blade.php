@extends('layouts.error')
@section('content')
    <div class="col-md-5">
        <div class="form-input-content text-center error-page">
            <h1 class="error-text  font-weight-bold">403</h1>
            <h4><i class="fa fa-times-circle text-danger"></i> ¡Acceso Denegado!</h4>
            <p>No tienes permiso para ver este recurso.</p>
            <div>
                <a class="btn btn-primary" href="{{route('home')}}">Volver al inicio</a>
            </div>
        </div>
    </div>
@endsection
