@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📋 Logs del Sistema</h1>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Archivo de Logs</h5>
                </div>
                <div class="card-body">
                    <pre style="max-height: 600px; overflow-y: auto; background-color: #f5f5f5; padding: 15px; border-radius: 5px;">{{ $logs ?? 'Sin logs registrados' }}</pre>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
