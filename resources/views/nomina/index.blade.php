@extends('layouts.app')

@section('title', 'Nóminas')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Nóminas Procesadas</h5>
        <a href="{{ route('nomina.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Procesar Nómina
        </a>
    </div>
    <div class="card-body">
        @if($nominas->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Período</th>
                        <th>Procesada</th>
                        <th>Usuario</th>
                        <th>Empleados</th>
                        <th>Monto Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($nominas as $nomina)
                    <tr>
                        <td><strong>{{ $nomina->periodo }}</strong></td>
                        <td>{{ $nomina->fecha_procesamiento ? date('d/m/Y H:i', strtotime($nomina->fecha_procesamiento)) : 'Pendiente' }}</td>
                        <td>{{ $nomina->usuario->name ?? 'Sistema' }}</td>
                        <td>
                            <span class="badge bg-info">{{ $nomina->empleados_procesados }}</span>
                        </td>
                        <td><strong>Bs. {{ number_format($nomina->monto_total, 2) }}</strong></td>
                        <td>
                            @if($nomina->estado === 'completado')
                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Completado</span>
                            @elseif($nomina->estado === 'error')
                                <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Error</span>
                            @else
                                <span class="badge bg-warning"><i class="bi bi-hourglass-split"></i> {{ ucfirst($nomina->estado) }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('nomina.show', $nomina) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i> Ver
                            </a>
                            @if($nomina->estado === 'completado')
                            <button class="btn btn-sm btn-success" onclick="descargarNominaPDF({{ $nomina->id }})">
                                <i class="bi bi-download"></i> Excel
                            </button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            {{ $nominas->links() }}
        </div>
        @else
        <div class="alert alert-info text-center" role="alert">
            <i class="bi bi-info-circle"></i> No hay nóminas procesadas. 
            <a href="{{ route('nomina.create') }}" class="alert-link">Procesar nómina ahora</a>
        </div>
        @endif
    </div>
</div>

<script>
function descargarNominaPDF(nominaId) {
    // Implementar descarga en futuro
    alert('Descarga de Excel próximamente');
}
</script>
@endsection
