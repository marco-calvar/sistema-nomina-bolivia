@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">🔐 Editar Permisos - {{ $role->nombre }}</h1>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Asignar Permisos al Rol: {{ $role->nombre }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.roles.guardar-permisos', $role) }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            @foreach($todosPermisos->chunk(3) as $chunk)
                                @foreach($chunk as $permiso)
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check">
                                            <input 
                                                class="form-check-input" 
                                                type="checkbox" 
                                                name="permisos[]" 
                                                value="{{ $permiso->id }}"
                                                id="permiso_{{ $permiso->id }}"
                                                {{ $permisos->contains('id', $permiso->id) ? 'checked' : '' }}
                                            >
                                            <label class="form-check-label" for="permiso_{{ $permiso->id }}">
                                                <strong>{{ $permiso->nombre }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $permiso->descripcion ?? '' }}</small>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>

                        <hr>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-save"></i> Guardar Permisos
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
