@extends('layouts.app')

@section('title', 'Error - Acceso Denegado')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="alert alert-danger" role="alert">
                <h4 class="alert-heading"><i class="bi bi-exclamation-circle"></i> Error de Acceso</h4>
                <p>{{ $mensaje ?? 'No tienes permiso para acceder a esta sección.' }}</p>
                <hr>
                <p class="mb-0">Por favor, contacta al Administrador del Sistema.</p>
            </div>
            <a href="{{ route('home') }}" class="btn btn-primary">Volver al Inicio</a>
        </div>
    </div>
</div>
@endsection
