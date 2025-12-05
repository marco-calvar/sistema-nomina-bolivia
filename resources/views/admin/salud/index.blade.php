@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">❤️ Salud del Sistema</h1>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <div class="row">
                @foreach($checks as $nombre => $check)
                    <div class="col-md-4 mb-3">
                        <div class="card {{ $check['estado'] === 'ok' ? 'border-success' : 'border-danger' }}">
                            <div class="card-body">
                                <h5 class="card-title">
                                    @if($check['estado'] === 'ok')
                                        <i class="fas fa-check-circle text-success"></i>
                                    @else
                                        <i class="fas fa-times-circle text-danger"></i>
                                    @endif
                                    {{ $nombre }}
                                </h5>
                                <p class="card-text">{{ $check['mensaje'] }}</p>
                                <span class="badge {{ $check['estado'] === 'ok' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($check['estado']) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
