@extends('layouts.error')
@section('content')
    <div class="col-md-5">
        <div class="form-input-content text-center error-page">
            <h1 class="error-text font-weight-bold">404</h1>
            <h4><i class="fa fa-exclamation-triangle text-warning"></i> ¡La página que buscas no se encontró!</h4>
            <p>Puedes haber escrito mal la dirección o la página pudo haber sido movida.</p>
            <div>
                <a class="btn btn-primary" href="{{route('home')}}">Volver al inicio</a>
            </div>
        </div>
    </div>
@endsection
