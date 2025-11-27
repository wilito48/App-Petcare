@extends('layouts.sbadmin')
@section('title', 'Agenda de Citas | Petcare')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/appointments/calendar.css') }}">
@endpush

@section('content')

@if(session('success'))
    <x-alert type="success">{{ session('success') }}</x-alert>
@endif
@if(session('error'))
    <x-alert type="danger">{{ session('error') }}</x-alert>
@endif

<div class="container-fluid px-0">
    <div class="card shadow border-0 mt-4">
        <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between flex-wrap">
            <h4 class="mb-0">
                <i class="fas fa-calendar-alt mr-2"></i>
                Agenda de Citas
            </h4>
            <a href="{{ route('appointments.index') }}" class="btn btn-light">
                <i class="fas fa-list mr-2"></i> Ver listado
            </a>
        </div>

        <div class="card-body bg-light">
            <div
                id="calendar"
                data-endpoint="{{ route('appointments.calendar.events') }}"
                style="min-height:700px;"
            ></div>

            {{-- Leyenda de estados --}}
            <div class="mt-3 d-flex flex-wrap align-items-center">
                <span class="legend-pill"><span class="legend legend-confirmed"></span> Confirmada</span>
                <span class="legend-pill"><span class="legend legend-pending"></span> Pendiente</span>
                <span class="legend-pill"><span class="legend legend-in-consultation"></span> En consulta</span>
                <span class="legend-pill"><span class="legend legend-completed"></span> Completada</span>
                <span class="legend-pill"><span class="legend legend-cancelled"></span> Cancelada</span>
                <span class="legend-pill"><span class="legend legend-no-show"></span> No Show</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.js"></script>
<script src="{{ asset('js/appointments/calendar.js') }}" defer></script>
@endpush
