@extends('layouts.app')

@section('title', isset($empleado) ? 'Editar Empleado' : 'Nuevo Empleado')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    @if(isset($empleado))
                        <i class="bi bi-pencil"></i> Editar Empleado
                    @else
                        <i class="bi bi-person-plus"></i> Nuevo Empleado
                    @endif
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ isset($empleado) ? route('empleados.update', $empleado) : route('empleados.store') }}" method="POST">
                    @csrf
                    @if(isset($empleado))
                        @method('PUT')
                    @endif
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="cedula" class="form-label">Cédula <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('cedula') is-invalid @enderror" id="cedula" name="cedula" 
                                   value="{{ old('cedula', $empleado->cedula ?? '') }}" required>
                            @error('cedula')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="nombre" class="form-label">Nombre Completo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" 
                                   value="{{ old('nombre', $empleado->nombre ?? '') }}" required>
                            @error('nombre')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="cargo" class="form-label">Cargo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('cargo') is-invalid @enderror" id="cargo" name="cargo" 
                                   value="{{ old('cargo', $empleado->cargo ?? '') }}" required>
                            @error('cargo')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="escalafon_id" class="form-label">Escalafón <span class="text-danger">*</span></label>
                            <select class="form-select @error('escalafon_id') is-invalid @enderror" id="escalafon_id" name="escalafon_id" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach($escalafones as $escalafon)
                                    <option value="{{ $escalafon->id }}" 
                                            {{ old('escalafon_id', $empleado->escalafon_id ?? '') == $escalafon->id ? 'selected' : '' }}>
                                        {{ $escalafon->nombre }} (Bs. {{ number_format($escalafon->salario_base, 2) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('escalafon_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="salario_base" class="form-label">Salario Base <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Bs.</span>
                                <input type="number" step="0.01" class="form-control @error('salario_base') is-invalid @enderror" 
                                       id="salario_base" name="salario_base" value="{{ old('salario_base', $empleado->salario_base ?? '') }}" required>
                            </div>
                            @error('salario_base')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="fecha_ingreso" class="form-label">Fecha de Ingreso <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('fecha_ingreso') is-invalid @enderror" id="fecha_ingreso" name="fecha_ingreso" 
                                   value="{{ old('fecha_ingreso', $empleado->fecha_ingreso?->format('Y-m-d') ?? '') }}" required>
                            @error('fecha_ingreso')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="departamento" class="form-label">Departamento <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('departamento') is-invalid @enderror" id="departamento" name="departamento" 
                                   value="{{ old('departamento', $empleado->departamento ?? '') }}" required>
                            @error('departamento')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="zona" class="form-label">Zona <span class="text-danger">*</span></label>
                            <select class="form-select @error('zona') is-invalid @enderror" id="zona" name="zona" required>
                                <option value="">-- Seleccionar --</option>
                                <option value="Urbana" {{ old('zona', $empleado->zona ?? '') === 'Urbana' ? 'selected' : '' }}>Urbana</option>
                                <option value="Rural" {{ old('zona', $empleado->zona ?? '') === 'Rural' ? 'selected' : '' }}>Rural</option>
                            </select>
                            @error('zona')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    @if(isset($empleado))
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="estado" class="form-label">Estado</label>
                            <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado">
                                <option value="activo" {{ old('estado', $empleado->estado ?? '') === 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ old('estado', $empleado->estado ?? '') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                                <option value="licencia" {{ old('estado', $empleado->estado ?? '') === 'licencia' ? 'selected' : '' }}>Licencia</option>
                            </select>
                            @error('estado')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    @endif
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> {{ isset($empleado) ? 'Guardar Cambios' : 'Crear Empleado' }}
                        </button>
                        <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
