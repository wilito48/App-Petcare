@extends('layouts.sbadmin')
@section('page-title', 'Notificaciones')
@section('content')

<div class="container-fluid px-3">
    <div class="row mb-4">
        <div class="col">
            <h3 class="font-weight-bold text-primary">
                <i class="fas fa-bell"></i> Notificaciones
            </h3>
        </div>
    </div>

    {{-- Botón para marcar todas como leídas --}}
    @if($notifications->whereNull('read_at')->count() > 0)
        <form action="{{ route('notifications.read-all') }}" method="POST" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-success btn-sm">
                <i class="fas fa-check"></i> Marcar todas como leídas
            </button>
        </form>
    @endif

    @if($notifications->isEmpty())
        <div class="alert alert-info">No tienes notificaciones por el momento.</div>
    @else
        <div class="list-group mb-3">
            @foreach($notifications as $notification)
                <a href="{{ $notification->data['url'] ?? '#' }}"
                   class="list-group-item list-group-item-action {{ $notification->read_at ? 'text-muted' : '' }}"
                   style="background:{{ $notification->read_at ? '#f8f9fc' : '#eef7fe' }};">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas {{ $notification->data['icon'] ?? 'fa-info-circle' }} fa-lg mr-2 text-primary"></i>
                            <strong>{{ $notification->data['title'] ?? 'Notificación' }}</strong>
                        </div>
                        <small class="text-secondary">
                            {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                        </small>
                    </div>
                    <div class="ml-4">{!! $notification->data['body'] !!}</div>
                    {{-- Botón para marcar como leída si aún lo está --}}
                    @if(!$notification->read_at)
                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm text-success p-0 ml-3">
                                <i class="fas fa-eye"></i> Marcar como leída
                            </button>
                        </form>
                    @endif
                </a>
            @endforeach
        </div>
        <div>
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
