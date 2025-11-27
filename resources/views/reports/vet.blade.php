@extends('layouts.sbadmin')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/reports/vet.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endpush

@section('content')

<div class="vet-header mb-5" role="banner">
    <div class="vet-header-bg" aria-hidden="true"></div>
    <div class="container">
        <div class="vet-header-top">
            <h1 class="vet-title">
                <i class="fas fa-user-md" aria-hidden="true"></i>
                Reporte de <span class="vet-bold">Veterinario</span>
            </h1>

            <!-- Toggle de tema -->
            <button type="button" class="btn btn-theme-toggle" id="themeToggle" aria-label="Cambiar tema">
                <i class="fas fa-moon"></i>
            </button>
        </div>

        <p class="vet-subtitle">
            Métricas de desempeño, productividad y detalle de tratamientos realizados
        </p>

        <!-- Chips de rango y conteos -->
        <div class="vet-chips" role="status" aria-live="polite">
            <span class="vet-chip">
                <i class="fas fa-calendar-alt"></i>
                Período: <strong class="vet-rango">{{ $fechaInicio }} — {{ $fechaFin }}</strong>
            </span>
            <span class="vet-chip">
                <i class="fas fa-paw"></i>
                Mascotas: <strong>{{ $mascotas }}</strong>
            </span>
            <span class="vet-chip">
                <i class="fas fa-syringe"></i>
                Tratamientos: <strong>{{ $tratamientos }}</strong>
            </span>
        </div>
    </div>
</div>

<div class="container vet-main">
    <!-- Filtros -->
    <form method="GET" class="vet-filtros mb-5" aria-label="Filtros del reporte">
        <div class="form-group">
            <label for="fInicio">Desde</label>
            <input id="fInicio" type="date" name="fecha_inicio" class="form-control" value="{{ $fechaInicio }}">
        </div>
        <div class="form-group">
            <label for="fFin">Hasta</label>
            <input id="fFin" type="date" name="fecha_fin" class="form-control" value="{{ $fechaFin }}">
        </div>
        <button type="submit" class="btn btn-vet">
            <i class="fas fa-filter"></i> Filtrar
        </button>

        <!-- Acciones opcionales -->
        <div class="vet-actions">
            <a class="btn btn-outline-secondary" href="?{{ http_build_query(request()->except('page')) }}">
                <i class="fas fa-rotate"></i> Reset
            </a>
            <!-- Si tienes rutas de exportación, colócalas aquí -->
            {{-- <a class="btn btn-outline-success" href="{{ route('report.vet.csv', request()->all()) }}"><i class="fas fa-file-csv"></i> CSV</a> --}}
            {{-- <a class="btn btn-outline-danger" href="{{ route('report.vet.pdf', request()->all()) }}"><i class="fas fa-file-pdf"></i> PDF</a> --}}
        </div>
    </form>

    <div class="row vet-metrics mb-4">
        <div class="col-md-6 mb-4">
            <div class="vet-card-metric gradient-blue" role="figure" aria-label="Mascotas atendidas">
                <div class="vet-metric-icon">
                    <i class="fas fa-dog" aria-hidden="true"></i>
                </div>
                <div>
                    <div class="vet-metric-label">Mascotas atendidas</div>
                    <div class="vet-metric-value">{{ $mascotas }}</div>
                    <div class="vet-metric-sub">Prom. diario:
                        <strong>
                            @php
                                $dias = max(1, \Carbon\Carbon::parse($fechaInicio)->diffInDays(\Carbon\Carbon::parse($fechaFin)) + 1);
                                $prom = $mascotas ? number_format($mascotas / $dias, 1) : 0;
                            @endphp
                            {{ $prom }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="vet-card-metric gradient-green" role="figure" aria-label="Tratamientos aplicados">
                <div class="vet-metric-icon">
                    <i class="fas fa-syringe" aria-hidden="true"></i>
                </div>
                <div>
                    <div class="vet-metric-label">Tratamientos aplicados</div>
                    <div class="vet-metric-value">{{ $tratamientos }}</div>
                    <div class="vet-metric-sub">Prom. diario:
                        <strong>
                            @php
                                $promT = $tratamientos ? number_format($tratamientos / $dias, 1) : 0;
                            @endphp
                            {{ $promT }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="vet-seccion-title">
        <i class="fas fa-file-medical" aria-hidden="true"></i> Detalle de tratamientos realizados
    </div>

    @if($tratamientosPeriodo->count())
        <div class="vet-scroller mb-4 vet-scrollshadow">
            <table class="table vet-table" role="table">
                <thead>
                    <tr>
                        <th scope="col">Fecha</th>
                        <th scope="col">Mascota</th>
                        <th scope="col">Tipo</th>
                        <th scope="col" class="text-left">Notas</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($tratamientosPeriodo as $tr)
                    @php
                        $tipo = strtolower($tr->tipo ?? '-');
                        $map = [
                            'vacunación' => 'vet-badge--vac',
                            'vacunacion' => 'vet-badge--vac',
                            'desparasitación' => 'vet-badge--desp',
                            'desparasitacion' => 'vet-badge--desp',
                            'control' => 'vet-badge--ctrl',
                            'cirugía' => 'vet-badge--cir',
                            'cirugia' => 'vet-badge--cir',
                            'tratamiento' => 'vet-badge--trt',
                            '-' => 'vet-badge--default'
                        ];
                        $typeClass = $map[$tipo] ?? 'vet-badge--default';
                    @endphp
                    <tr>
                        <td>{{ $tr->created_at->format('d/m/Y') }}</td>
                        <td>{{ $tr->pet->nombre ?? '—' }}</td>
                        <td>
                            <span class="badge vet-badge-type {{ $typeClass }}">{{ ucfirst($tr->tipo ?? '-') }}</span>
                        </td>
                        <td class="vet-notas" title="{{ $tr->notas ?? '-' }}">
                            <span class="vet-notas-clamp">{{ $tr->notas ?? '-' }}</span>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{-- Si usas paginación: --}}
        {{-- <div class="d-flex justify-content-center">{{ $tratamientosPeriodo->links() }}</div> --}}
    @else
        <div class="alert vet-alert-vacio text-center my-5" role="status">
            <i class="fas fa-paw"></i> No se aplicaron tratamientos en el período seleccionado.
        </div>
    @endif

</div>

@push('scripts')
<script>
    // Toggle dark/light
    (function () {
        const root = document.documentElement;
        const btn = document.getElementById('themeToggle');
        const saved = localStorage.getItem('vet-theme');
        if (saved) root.setAttribute('data-theme', saved);

        btn?.addEventListener('click', () => {
            const curr = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', curr);
            localStorage.setItem('vet-theme', curr);
            btn.innerHTML = curr === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
        });

        // Icono inicial
        btn && (btn.innerHTML = (root.getAttribute('data-theme') === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>'));
    })();
</script>
@endpush

@endsection
